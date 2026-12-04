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
                'description' => 'Ask AI Agent for new pages, translation, blogs, news, AI images and queues.',
                'benefit' => 'Use the agent for page creation, translation, articles, image generation and queues.',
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
                'description' => 'Translate pages, content elements and records, including bulk jobs and glossaries.',
                'benefit' => 'Translate pages, content and records across the site.',
                'icon' => 'actions-localize',
            ],
            [
                'key' => 'pages',
                'title' => 'Pages, blogs and news',
                'description' => 'Create short pages, longer pages, blogs, news and page trees.',
                'benefit' => 'Build a new page or a set of articles from a prompt.',
                'icon' => 'actions-page-new',
            ],
            [
                'key' => 'images',
                'title' => 'AI images and more stock',
                'description' => 'Generate images, and search Unsplash and the other stock libraries.',
                'benefit' => 'Create original images and use more photo sources.',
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