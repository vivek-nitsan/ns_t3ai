<?php

declare(strict_types=1);

namespace NITSAN\NsT3Ai\Mcp\Tool\Seo;

use Mcp\Capability\Attribute\McpTool;
use NITSAN\NsT3AF\Mcp\Attribute\McpDualModeTool;
use NITSAN\NsT3AF\Mcp\Attribute\McpToolIntent;
use NITSAN\NsT3AF\Mcp\Attribute\McpToolSeverity;
use NITSAN\NsT3AF\Mcp\Contract\McpPreviewableToolInterface;
use NITSAN\NsT3AF\Mcp\Dto\PreviewResult;
use NITSAN\NsT3AF\Mcp\Enum\ToolSeverity;
use NITSAN\NsT3Ai\Mcp\Service\FreeSeoAgentService;
use NITSAN\NsT3Ai\Mcp\Support\McpToolResponse;

#[McpDualModeTool(
    contextDescription: 'Apply Free SEO metadata (metaTitle, metaDescription, keywords) to a TYPO3 page.',
    nativeDescription: 'Generate and apply Free SEO metadata fields (title, description, keywords) for a TYPO3 page.',
)]
#[McpToolIntent(
    verbs: ['generate', 'create', 'optimize', 'optimise'],
    nouns: ['seo', 'metadata', 'meta title', 'meta description', 'keywords'],
    modules: ['web_layout', 'records'],
    summary: 'Generate or apply Free SEO metadata (meta title, meta description, keywords).',
    examples: [
        'Optimize the SEO of this page',
        'Write a meta title and meta description for page 35',
        'Generate SEO keywords for the current page',
    ],
    category: 'seo',
)]
#[McpToolSeverity(ToolSeverity::Write)]
final readonly class GenerateAllSeoTool implements McpPreviewableToolInterface
{
    public function __construct(
        private FreeSeoAgentService $seoService,
    ) {}

    /**
     * @param list<string>|array<int, string> $fieldKeys
     */
    #[McpTool(
        name: 't3ai_generate_all_seo',
        description: 'Generate or apply Free SEO fields (metaTitle, metaDescription, keywords) for a TYPO3 page. OG/schema/batch require T3AI Premium.',
    )]
    public function execute(int $pageId, array $fieldKeys = []): string
    {
        try {
            return McpToolResponse::success($this->seoService->generateAndApply($pageId, $fieldKeys));
        } catch (\Throwable $throwable) {
            return McpToolResponse::fromThrowable($throwable);
        }
    }

    public function preview(array $arguments, int $variants = 1): PreviewResult
    {
        return $this->seoService->preview($arguments, $variants);
    }
}