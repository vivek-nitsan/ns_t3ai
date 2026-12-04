<?php

declare(strict_types=1);

namespace NITSAN\NsT3Ai\Controller;

use NITSAN\NsT3Ai\Service\Upgrade\ExploreProCatalog;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

final class ExploreProController extends ActionController
{
    public function __construct(
        private readonly ModuleTemplateFactory $moduleTemplateFactory,
        private readonly ExploreProCatalog $catalog,
        private readonly ExtensionConfiguration $extensionConfiguration,
    ) {}

    public function indexAction(): ResponseInterface
    {
        $extConf = [];
        try {
            $extConf = $this->extensionConfiguration->get('ns_t3ai');
        } catch (\Throwable) {
            $extConf = [];
        }
        $url = trim((string) ($extConf['upgradeProductUrl'] ?? 'https://t3planet.com/t3ai-typo3-extension'));
        if ($url === '') {
            $url = 'https://t3planet.com/t3ai-typo3-extension';
        }

        $moduleTemplate = $this->moduleTemplateFactory->create($this->request);
        $moduleTemplate->assignMultiple([
            'cards' => $this->catalog->getCards(),
            'upgradeProductUrl' => $url,
        ]);
        return $moduleTemplate->renderResponse('ExplorePro/Index');
    }
}