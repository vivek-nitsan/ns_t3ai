<?php

declare(strict_types=1);

namespace NITSAN\NsT3Ai\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

/**
 * Free AI Assistant module (AI Universe) — Pro-style primary tabs, Free scope only.
 * Tabs: SEO | Content (same shell idea as Pro SEO | Translation | Pages | Crawlers).
 */
final class FreeBackendController extends ActionController
{
    public function __construct(
        private readonly ModuleTemplateFactory $moduleTemplateFactory,
        private readonly ExtensionConfiguration $extensionConfiguration,
    ) {}

    public function seoAction(): ResponseInterface
    {
        return $this->renderTab('SEO', 'FreeBackend/Seo');
    }

    public function contentAction(): ResponseInterface
    {
        return $this->renderTab('Content', 'FreeBackend/Content');
    }

    private function renderTab(string $activeTab, string $template): ResponseInterface
    {
        $pageId = (int)($this->request->getQueryParams()['id'] ?? 0);
        $moduleTemplate = $this->moduleTemplateFactory->create($this->request);
        $moduleTemplate->assignMultiple([
            'activeTab' => $activeTab,
            'pageId' => $pageId,
            'upgradeProductUrl' => $this->upgradeUrl(),
            'tabs' => [
                ['key' => 'SEO', 'action' => 'seo', 'label' => 'SEO'],
                ['key' => 'Content', 'action' => 'content', 'label' => 'Content'],
            ],
        ]);
        return $moduleTemplate->renderResponse($template);
    }

    private function upgradeUrl(): string
    {
        try {
            $extConf = $this->extensionConfiguration->get('ns_t3ai');
        } catch (\Throwable) {
            $extConf = [];
        }
        $url = trim((string) (is_array($extConf) ? ($extConf['upgradeProductUrl'] ?? '') : ''));
        return $url !== '' ? $url : 'https://t3planet.com/t3ai-typo3-extension';
    }
}