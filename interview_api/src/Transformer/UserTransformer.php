<?php
declare(strict_types=1);

namespace App\Transformer;

use App\Entity\TestUser;

final class UserTransformer
{
    public function transform(TestUser $u): array
    {
        return [
            'id' => $u->getId(),
            'username' => $u->getUsername(),
            'email' => $u->getEmail(),
            'is_member' => $u->isMember(),
            'is_active' => $u->isActive(),
            'user_type' => $u->getUserType(),
            'last_login_at' => $u->getLastLoginAt()?->format(DATE_ATOM),
            'created_at' => $u->getCreatedAt()->format(DATE_ATOM),
            'updated_at' => $u->getUpdatedAt()->format(DATE_ATOM),
        ];
    }

    /**
     * @param array{'id': int, 'username': string, 'email': string, 'is_member': bool, 'is_active': bool|null, 'user_type': int, 'last_login_at': \DateTimeInterface|string|null, 'created_at': \DateTimeInterface|string, 'updated_at': \DateTimeInterface|string} $row
     */
    public function transformRow(array $row): array
    {
        $lastLogin = $row['last_login_at'];
        if ($lastLogin instanceof \DateTimeInterface) {
            $lastLogin = $lastLogin->format(DATE_ATOM);
        }

        return [
            'id' => (int) $row['id'],
            'username' => (string) $row['username'],
            'email' => (string) $row['email'],
            'is_member' => (bool) $row['is_member'],
            'is_active' => $row['is_active'] === null ? null : (bool) $row['is_active'],
            'user_type' => (int) $row['user_type'],
            'last_login_at' => $lastLogin,
            'created_at' => $row['created_at'] instanceof \DateTimeInterface ? $row['created_at']->format(DATE_ATOM) : (string) $row['created_at'],
            'updated_at' => $row['updated_at'] instanceof \DateTimeInterface ? $row['updated_at']->format(DATE_ATOM) : (string) $row['updated_at'],
        ];
    }
}


