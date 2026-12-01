<?php

declare(strict_types=1);

namespace NITSAN\NsT3Ai\Mcp\Support;

/**
 * Shared Free → Premium upgrade copy for Ask AI Agent / MCP stubs.
 */
final class FreePremiumUpgrade
{
    public const MESSAGE = 'Please upgrade to T3AI Premium to use this feature. '
        . 'Free covers SEO title, meta description, keywords, and RTE writing. '
        . 'Learn more: https://t3planet.com/t3ai-typo3-extension';

    public static function toolResponse(): string
    {
        return McpToolResponse::error(self::MESSAGE);
    }
}