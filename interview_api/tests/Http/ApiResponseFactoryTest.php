<?php
declare(strict_types=1);

namespace App\Tests\Http;

use App\Http\ApiResponseFactory;
use App\Http\PaginatedResult;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

class ApiResponseFactoryTest extends TestCase
{
    public function testPaginatedSetsMetaAndHeaders(): void
    {
        $items = [
            ['id' => 1],
            ['id' => 2],
        ];
        $result = new PaginatedResult($items, 200, 1, 2);
        $factory = new ApiResponseFactory();

        $request = Request::create('/api/users');
        $response = $factory->paginated($result, 200, [], $request);

        self::assertSame(200, $response->getStatusCode());
        self::assertTrue($response->headers->has('ETag'));
        self::assertStringContainsString('public', $response->headers->get('Cache-Control') ?? '');
        self::assertStringContainsString('max-age=30', $response->headers->get('Cache-Control') ?? '');

        $payload = json_decode($response->getContent() ?: 'null', true);
        self::assertSame(200, $payload['meta']['total']);
        self::assertSame(1, $payload['meta']['page']);
        self::assertSame(2, $payload['meta']['per_page']);
        self::assertSame(2, $payload['meta']['next_cursor']);
        self::assertCount(2, $payload['data']);
    }
}


