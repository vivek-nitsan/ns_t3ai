<?php

use NITSAN\NsT3Ai\Controller\ExploreProController;

return [
    'nitsan_nst3ai_explore_pro' => [
        'parent' => 'web',
        'position' => ['after' => 'web_info'],
        'access' => 'user',
        'workspaces' => 'live',
        'path' => '/module/web/nst3ai-explore-pro',
        'labels' => 'LLL:EXT:ns_t3ai/Resources/Private/Language/locallang_explore_pro.xlf',
        'extensionName' => 'NsT3Ai',
        'controllerActions' => [
            ExploreProController::class => ['index'],
        ],
    ],
];