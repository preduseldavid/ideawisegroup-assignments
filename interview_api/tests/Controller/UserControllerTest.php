<?php
declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class UserControllerTest extends WebTestCase
{
    public function testListUsersOk(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/users', [
            'is_active' => 1,
            'user_type' => '1,2',
            'per_page' => 2,
        ]);
        self::assertResponseIsSuccessful();
        $json = json_decode($client->getResponse()->getContent() ?: 'null', true);
        self::assertIsArray($json);
        self::assertArrayHasKey('meta', $json);
        self::assertArrayHasKey('data', $json);
        self::assertLessThanOrEqual(2, count($json['data']));
    }

    public function testValidationError(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/users', [
            'per_page' => 5000, // beyond max should trigger 400 via resolver/validator
        ]);
        self::assertResponseStatusCodeSame(400);
    }
}


