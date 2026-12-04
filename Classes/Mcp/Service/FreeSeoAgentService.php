<?php

declare(strict_types=1);

namespace NITSAN\NsT3Ai\Mcp\Service;

use NITSAN\NsT3AF\Mcp\Dto\PreviewResult;
use NITSAN\NsT3Ai\Service\Ai\T3AiCompletionGateway;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Type\Bitmask\Permission;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Free-scoped SEO for Ask AI Agent: metaTitle, metaDescription, keywords only.
 */
final class FreeSeoAgentService
{
    public const FREE_FIELD_KEYS = ['metaTitle', 'metaDescription', 'keywords'];

    private const FIELD_TO_COLUMN = [
        'metaTitle' => 'seo_title',
        'metaDescription' => 'description',
        'keywords' => 'keywords',
    ];

    private const FEATURE_MAP = [
        'metaTitle' => ['seo.page_title', 'SEO page title'],
        'metaDescription' => ['seo.meta_description', 'SEO meta description'],
        'keywords' => ['seo.keywords', 'SEO keywords'],
    ];

    public function __construct(
        private readonly T3AiCompletionGateway $completionGateway,
    ) {}

    /**
     * @param list<string>|array<int, string> $fieldKeys
     * @return array<string, mixed>
     */
    public function generateAndApply(int $pageId, array $fieldKeys = []): array
    {
        if ($pageId <= 0) {
            throw new \InvalidArgumentException('pageId must be a positive page uid.');
        }

        $keys = $this->normalizeFieldKeys($fieldKeys);
        $page = $this->requirePage($pageId);
        $source = $this->pageSourceText($page);
        $generated = $this->generateFields($source, $keys);
        $this->persist($pageId, $generated);

        return [
            'pageId' => $pageId,
            'fields' => $generated,
            'edition' => 'free',
            'note' => 'Free SEO fields only (metaTitle, metaDescription, keywords). OG/schema/batch need T3AI Premium.',
        ];
    }

    /**
     * @param array<string, mixed> $arguments
     */
    public function preview(array $arguments, int $variants = 1): PreviewResult
    {
        $pageId = (int) ($arguments['pageId'] ?? 0);
        if ($pageId <= 0) {
            throw new \InvalidArgumentException('pageId must be a positive page uid.');
        }

        $keys = $this->normalizeFieldKeys(
            is_array($arguments['fieldKeys'] ?? null) ? $arguments['fieldKeys'] : []
        );
        $page = $this->requirePage($pageId);
        $source = $this->pageSourceText($page);
        $variantCount = max(1, min(3, $variants));
        $variantRows = [];
        for ($i = 0; $i < $variantCount; $i++) {
            $generated = $this->generateFields($source, $keys);
            $variantRows[] = [
                'label' => sprintf('Variant %d', $i + 1),
                'angle' => 'Free SEO',
                'values' => $generated,
            ];
        }

        $fields = [];
        foreach ($keys as $key) {
            $column = self::FIELD_TO_COLUMN[$key];
            $fields[] = [
                'key' => $key,
                'label' => $key,
                'current' => trim((string) ($page[$column] ?? '')),
                'column' => $column,
            ];
        }

        return new PreviewResult(
            tool: 't3ai_generate_all_seo',
            target: [
                'table' => 'pages',
                'uid' => $pageId,
                'languageId' => (int) ($page['sys_language_uid'] ?? 0),
            ],
            fields: $fields,
            variants: $variantRows,
            llmSummary: sprintf(
                'Generated %d Free SEO suggestion set(s) for page %d (%s). Nothing was saved yet.',
                $variantCount,
                $pageId,
                implode(', ', $keys),
            ),
            callCount: $variantCount,
            generationPath: PreviewResult::PATH_FALLBACK_SINGLES,
        );
    }

    /**
     * @param list<string>|array<int, mixed> $fieldKeys
     * @return list<string>
     */
    private function normalizeFieldKeys(array $fieldKeys): array
    {
        $requested = [];
        foreach ($fieldKeys as $key) {
            $key = trim((string) $key);
            if (in_array($key, self::FREE_FIELD_KEYS, true)) {
                $requested[] = $key;
            }
        }
        $requested = array_values(array_unique($requested));

        return $requested !== [] ? $requested : self::FREE_FIELD_KEYS;
    }

    /**
     * @return array<string, mixed>
     */
    private function requirePage(int $pageId): array
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('pages');
        $row = $queryBuilder
            ->select('*')
            ->from('pages')
            ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($pageId)))
            ->executeQuery()
            ->fetchAssociative();

        if (!is_array($row)) {
            throw new \RuntimeException(sprintf('Page %d was not found.', $pageId));
        }

        return $row;
    }

    /**
     * @param array<string, mixed> $page
     */
    private function pageSourceText(array $page): string
    {
        $parts = [
            trim((string) ($page['title'] ?? '')),
            trim((string) ($page['seo_title'] ?? '')),
            trim((string) ($page['description'] ?? '')),
            trim((string) ($page['keywords'] ?? '')),
            trim(strip_tags((string) ($page['abstract'] ?? ''))),
        ];

        $text = trim(implode("\n", array_filter($parts, static fn(string $v): bool => $v !== '')));
        if ($text === '') {
            throw new \RuntimeException('Page has no title/description content for Free SEO generation.');
        }

        return $text;
    }

    /**
     * @param list<string> $keys
     * @return array<string, string>
     */
    private function generateFields(string $source, array $keys): array
    {
        $out = [];
        foreach ($keys as $key) {
            [$featureKey, $featureLabel] = self::FEATURE_MAP[$key];
            $prompt = match ($key) {
                'metaTitle' => 'Act as an SEO expert and write one optimized title tag (max 60 characters) for: ' . $source,
                'metaDescription' => 'Act as an SEO expert and write one meta description (max 160 characters) for: ' . $source,
                'keywords' => 'Act as an SEO expert and write a comma-separated keyword set for: ' . $source,
                default => $source,
            };
            $out[$key] = trim($this->completionGateway->completeUserPrompt(
                $prompt,
                $featureKey,
                'mcp',
                $featureLabel,
            ));
        }

        return $out;
    }

    /**
     * @param array<string, string> $generated
     */
    private function persist(int $pageId, array $generated): void
    {
        $fields = [];
        foreach ($generated as $key => $value) {
            $column = self::FIELD_TO_COLUMN[$key] ?? null;
            if ($column === null) {
                continue;
            }
            $fields[$column] = $value;
        }
        if ($fields === []) {
            return;
        }

        $this->assertCanEditPage($pageId);

        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable('pages');
        $connection->update('pages', $fields, ['uid' => $pageId]);
    }

    private function assertCanEditPage(int $pageId): void
    {
        if ($pageId <= 0) {
            throw new \InvalidArgumentException('pageId must be a positive page uid.');
        }
        $backendUser = $GLOBALS['BE_USER'] ?? null;
        if (!$backendUser instanceof BackendUserAuthentication) {
            // MCP may authenticate outside a classic BE session; AF token auth still applies.
            return;
        }
        if ($backendUser->isAdmin()) {
            return;
        }
        $page = BackendUtility::getRecord('pages', $pageId);
        if (!is_array($page)) {
            throw new \RuntimeException(sprintf('Page %d was not found.', $pageId));
        }
        if (!$backendUser->isInWebMount($pageId) || !$backendUser->doesUserHaveAccess($page, Permission::PAGE_EDIT)) {
            throw new \RuntimeException('Missing page edit permission for Free SEO.');
        }
    }
}
