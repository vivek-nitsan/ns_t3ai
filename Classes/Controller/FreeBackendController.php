<?php

declare(strict_types=1);

namespace NITSAN\NsT3Ai\Controller;

use NITSAN\NsT3Ai\Service\Upgrade\ExploreProCatalog;
use NITSAN\NsT3Ai\Service\Upgrade\FreeProductUrl;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

/**
 * Free AI Assistant module (AI Universe) — Pro-style primary tabs, Free scope only.
 * Tabs: SEO & AI answers | Explore T3AI Premium.
 */
final class FreeBackendController extends ActionController
{
    public function __construct(
        private readonly ModuleTemplateFactory $moduleTemplateFactory,
        private readonly ExploreProCatalog $exploreProCatalog,
    ) {}

    public function seoAction(): ResponseInterface
    {
        return $this->renderTab('SEO', 'FreeBackend/Seo');
    }

    public function premiumAction(): ResponseInterface
    {
        return $this->renderTab('Premium', 'FreeBackend/Premium', [
            'cards' => $this->exploreProCatalog->getCards(),
        ]);
    }

    /**
     * @param array<string, mixed> $extra
     */
    private function renderTab(string $activeTab, string $template, array $extra = []): ResponseInterface
    {
        $pageId = (int)($this->request->getQueryParams()['id'] ?? 0);
        $pageRenderer = GeneralUtility::makeInstance(PageRenderer::class);
        $pageRenderer->addCssFile('EXT:ns_t3af/Resources/Public/Css/module/base.css');
        $pageRenderer->loadJavaScriptModule('@nitsan/nst3ai/free-content.js');
        $pageModulePath = (new Typo3Version())->getMajorVersion() >= 14 ? 'Content → Layout' : 'Web → Page';

        $moduleTemplate = $this->moduleTemplateFactory->create($this->request);
        $moduleTemplate->assignMultiple([
            'activeTab' => $activeTab,
            'pageId' => $pageId,
            'pageModulePath' => $pageModulePath,
            'upgradeProductUrl' => FreeProductUrl::URL,
            'tabs' => [
                ['key' => 'SEO', 'action' => 'seo', 'label' => 'SEO & AI answers'],
                ['key' => 'Premium', 'action' => 'premium', 'label' => 'Explore T3AI Premium'],
            ],
        ] + $extra);
        return $moduleTemplate->renderResponse($template);
    }
}