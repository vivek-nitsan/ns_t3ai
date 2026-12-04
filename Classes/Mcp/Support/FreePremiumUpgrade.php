<?php

declare(strict_types=1);

namespace NITSAN\NsT3Ai\Mcp\Support;

/**
 * Shared Free → Premium upgrade copy for Ask AI Agent / MCP stubs.
 */
final class FreePremiumUpgrade
{
    public const MESSAGE = 'You are using T3AI Free. Please upgrade to T3AI Premium to use this feature. '
        . 'Learn more: https://t3planet.de/en/t3ai-typo3-extension';

    public static function toolResponse(): string
    {
        return McpToolResponse::error(self::MESSAGE);
    }
}