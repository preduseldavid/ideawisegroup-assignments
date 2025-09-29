<?php
declare(strict_types=1);

namespace App\Http;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

final class ApiResponseFactory
{
    /**
     * @param array<string,mixed> $extraMeta
     */
    public function paginated(PaginatedResult $result, int $status = 200, array $extraMeta = [], ?Request $request = null): JsonResponse
    {
        $payload = [
            'meta' => [
                'total' => $result->total,
                'page' => $result->page,
                'per_page' => $result->perPage,
                'next_cursor' => $this->computeNextCursor($result),
            ] + $extraMeta,
            'data' => $result->items,
        ];
        $response = new JsonResponse($payload, $status);
        $response->setPublic();
        $response->setMaxAge(30);
        $response->setEtag(sha1($response->getContent() ?: ''));
        if ($request) {
            $response->isNotModified($request);
        }
        return $response;
    }

    public function error(string $message, string $details = '', int $status = 400): JsonResponse
    {
        return new JsonResponse([
            'error' => $message,
            'details' => $details,
        ], $status);
    }

    private function computeNextCursor(PaginatedResult $result): ?int
    {
        if (empty($result->items)) {
            return null;
        }
        $last = $result->items[count($result->items) - 1];
        if (is_array($last) && array_key_exists('id', $last)) {
            return (int) $last['id'];
        }
        if (is_object($last) && method_exists($last, 'getId')) {
            /** @var object{getId: callable(): int} $last */
            return (int) $last->getId();
        }
        return null;
    }
}


