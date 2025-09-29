<?php

namespace App\Tests\Service;

use App\Service\UserQueryParser;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

class UserQueryParserTest extends TestCase
{
    public function testParseBasic(): void
    {
        $parser = new UserQueryParser();
        $request = new Request([
            'is_active' => '1',
            'is_member' => 'false',
            'user_type' => '1,2,3',
            'last_login_from' => '2020-01-01T00:00:00Z',
            'last_login_to' => '2020-12-31T23:59:59Z',
            'page' => '2',
            'per_page' => '50',
        ]);

        $parsed = $parser->parse($request);

        self::assertSame(2, $parsed['page']);
        self::assertSame(50, $parsed['per_page']);
        self::assertTrue($parsed['filters']['is_active']);
        self::assertFalse($parsed['filters']['is_member']);
        self::assertSame([1,2,3], $parsed['filters']['user_types']);
        self::assertNotNull($parsed['filters']['last_login_from']);
        self::assertNotNull($parsed['filters']['last_login_to']);
    }

    public function testDateRangeSwap(): void
    {
        $parser = new UserQueryParser();
        $request = new Request([
            'last_login_from' => '2020-12-31T23:59:59Z',
            'last_login_to' => '2020-01-01T00:00:00Z',
        ]);

        $parsed = $parser->parse($request);

        $this->assertLessThanOrEqual(
            $parsed['filters']['last_login_to'],
            $parsed['filters']['last_login_from']
        );
    }
}


