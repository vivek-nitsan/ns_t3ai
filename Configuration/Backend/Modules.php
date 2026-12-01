<?php

use NITSAN\NsT3AF\Utility\AiUniverseUtilityHelper;
use NITSAN\NsT3Ai\Controller\FreeBackendController;

/**
 * Free AI Assistant under AI Universe — same parent/shell pattern as Pro,
 * Free tabs only (SEO | Content). No Explore Pro tab.
 */
return [
    'nitsan_nst3ai_free' => [
        'parent' => 't3af',
        'position' => ['after' => 't3af_dashboard'],
        'access' => 'user',
        'workspaces' => 'live',
        'path' => '/module/nst3ai/free',
        'iconIdentifier' => 't3ai-module',
        'labels' => [
            'title' => 'LLL:EXT:ns_t3ai/Resources/Private/Language/locallang_free_module.xlf:module.pageAi',
        ],
        'navigationComponent' => AiUniverseUtilityHelper::getPageTreeNavigationComponent(),
        'extensionName' => 'NsT3Ai',
        'controllerActions' => [
            FreeBackendController::class => [
                'seo',
                'content',
            ],
        ],
    ],
];