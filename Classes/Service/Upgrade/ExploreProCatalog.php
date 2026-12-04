<?php

declare(strict_types=1);

namespace NITSAN\NsT3Ai\Service\Upgrade;

final class ExploreProCatalog
{
    /**
     * @return list<array{key: string, title: string, description: string, benefit: string, icon: string}>
     */
    public function getCards(): array
    {
        return [
            [
                'key' => 'agent',
                'title' => 'AI Agent Premium',
                'description' => 'Unlock translation, page wizards, images and queues inside Ask AI Agent.',
                'benefit' => 'Free already includes Ask AI Agent for SEO title, description and keywords.',
                'icon' => 'actions-rocket',
            ],
            [
                'key' => 'seo_advanced',
                'title' => 'Advanced SEO',
                'description' => 'Page scores, mass optimize, schema, social meta and SERP previews.',
                'benefit' => 'Scale SEO beyond title, description and keywords.',
                'icon' => 'actions-search',
            ],
            [
                'key' => 'translation',
                'title' => 'Translation',
                'description' => 'Coverage reports, bulk translate and glossary-aware workflows.',
                'benefit' => 'Localize whole sites, not one page at a time.',
                'icon' => 'actions-localize',
            ],
            [
                'key' => 'pages',
                'title' => 'AI page creation',
                'description' => 'Create pages, blogs and news from prompts with preview and approve.',
                'benefit' => 'Ship new structures faster with editorial control.',
                'icon' => 'actions-page-new',
            ],
            [
                'key' => 'images',
                'title' => 'Images & media',
                'description' => 'Generate images or find stock photos for content elements.',
                'benefit' => 'Visual AI without leaving the backend.',
                'icon' => 'actions-image',
            ],
            [
                'key' => 'crawlers',
                'title' => 'AI Crawlers',
                'description' => 'llms.txt, Markdown publish and crawler controls for AI bots.',
                'benefit' => 'Make your site ready for AI answer engines.',
                'icon' => 'actions-system-extension-configure',
            ],
        ];
    }
}