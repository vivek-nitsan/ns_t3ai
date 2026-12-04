<?php

use NITSAN\NsT3Ai\Controller\T3AiController;

return [
    'seo_title_generation' => [
        'path' => '/generate/page-title',
        'target' => T3AiController::class . '::generatePageTitleAction',
    ],
    'description_generation' => [
        'path' => '/generate/page-description',
        'target' => T3AiController::class . '::generateDescriptionAction',
    ],
    'keywords_generation' => [
        'path' => '/generate/page-keywords',
        'target' => T3AiController::class . '::generateKeywordsAction',
    ],
    'save_request' => [
        'path' => '/generate/save',
        'target' => T3AiController::class . '::saveAction',
    ],
    'rte_content_generation' => [
        'path' => '/backend/rte-content-generation',
        'target' => T3AiController::class . '::generateRteContentAction',
    ],
    'rte_template' => [
        'path' => '/render/rte-template',
        'target' => T3AiController::class . '::renderRteTemplate',
    ],
    'rte_command_template' => [
        'path' => '/render/rte-command-template',
        'target' => T3AiController::class . '::renderRteCommandTemplate',
    ],
    'rte_assistance_template' => [
        'path' => '/render/rte-assistance-template',
        'target' => T3AiController::class . '::renderRteAssistanceTemplate',
    ],
    'tca_field_suggestion' => [
        'path' => '/generate/tca-field-suggestion',
        'target' => T3AiController::class . '::generateTcaFieldSuggestionAction',
    ],
    'free_pixabay_search' => [
        'path' => '/free/pixabay-search',
        'target' => \NITSAN\NsT3Ai\Controller\FreeFeatureAjaxController::class . '::searchPixabayAction',
    ],
    'free_pixabay_save' => [
        'path' => '/free/pixabay-save',
        'target' => \NITSAN\NsT3Ai\Controller\FreeFeatureAjaxController::class . '::savePixabayAction',
    ],
];