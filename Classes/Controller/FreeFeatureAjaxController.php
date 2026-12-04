<?php

declare(strict_types=1);

namespace NITSAN\NsT3Ai\Controller;

use NITSAN\NsT3Ai\Mcp\Service\FreePixabayService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Http\JsonResponse;

/**
 * Backend AJAX for the Pixabay search and save used by Premium Pixabay.
 */
final class FreeFeatureAjaxController
{
    public function __construct(
        private readonly FreePixabayService $pixabayService,
    ) {}

    public function searchPixabayAction(ServerRequestInterface $request): ResponseInterface
    {
        $body = $request->getParsedBody();
        if (!is_array($body)) {
            $body = [];
        }
        try {
            return new JsonResponse($this->pixabayService->search(
                (string) ($body['query'] ?? ''),
                (int) ($body['page'] ?? 1),
            ));
        } catch (\InvalidArgumentException $throwable) {
            return new JsonResponse(['error' => $throwable->getMessage()], 400);
        } catch (\Throwable $throwable) {
            return new JsonResponse(['error' => 'Pixabay search failed. Check the API key under AI Universe → AI Features → Media (images) → Pixabay.'], 400);
        }
    }

    public function savePixabayAction(ServerRequestInterface $request): ResponseInterface
    {
        $body = $request->getParsedBody();
        if (!is_array($body)) {
            $body = [];
        }
        try {
            return new JsonResponse($this->pixabayService->save(
                (string) ($body['imageUrl'] ?? ''),
                (string) ($body['query'] ?? ''),
                (string) ($body['tags'] ?? ''),
                (string) ($body['fallbackUrl'] ?? ''),
            ));
        } catch (\InvalidArgumentException|\RuntimeException $throwable) {
            return new JsonResponse(['error' => $throwable->getMessage()], 400);
        } catch (\Throwable) {
            return new JsonResponse(['error' => 'The Pixabay photo could not be saved. Try again in a moment.'], 400);
        }
    }
}