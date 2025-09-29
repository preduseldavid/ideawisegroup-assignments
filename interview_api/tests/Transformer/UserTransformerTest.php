<?php
declare(strict_types=1);

namespace App\Tests\Transformer;

use App\Transformer\UserTransformer;
use PHPUnit\Framework\TestCase;

class UserTransformerTest extends TestCase
{
    public function testTransformRowCastsAndFormats(): void
    {
        $row = [
            'id' => '280',
            'username' => 'test_280_user',
            'email' => 'test_280@tnc.com',
            'is_member' => 1,
            'is_active' => null,
            'user_type' => '1',
            'last_login_at' => new \DateTimeImmutable('2020-10-19T11:54:32Z'),
            'created_at' => new \DateTimeImmutable('2009-02-05T12:03:29Z'),
            'updated_at' => new \DateTimeImmutable('2022-06-24T11:58:13Z'),
        ];

        $t = new UserTransformer();
        $out = $t->transformRow($row);

        self::assertSame(280, $out['id']);
        self::assertSame('test_280_user', $out['username']);
        self::assertSame('test_280@tnc.com', $out['email']);
        self::assertTrue($out['is_member']);
        self::assertNull($out['is_active']);
        self::assertSame(1, $out['user_type']);
        self::assertSame('2020-10-19T11:54:32+00:00', $out['last_login_at']);
        self::assertSame('2009-02-05T12:03:29+00:00', $out['created_at']);
        self::assertSame('2022-06-24T11:58:13+00:00', $out['updated_at']);
    }
}


