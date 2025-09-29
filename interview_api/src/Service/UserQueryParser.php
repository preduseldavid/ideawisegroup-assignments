<?php
declare(strict_types=1);

namespace App\Service;

use Symfony\Component\HttpFoundation\Request;

class UserQueryParser
{
    public const DEFAULT_PER_PAGE = 20;
    public const MAX_PER_PAGE = 100;

    /**
     * @return array{'filters': array{'is_active'?: bool|null, 'is_member'?: bool|null, 'last_login_from'?: \DateTimeInterface|null, 'last_login_to'?: \DateTimeInterface|null, 'user_types'?: int[]}, 'page': int, 'per_page': int, 'cursor': ?int}
     */
    public function parse(Request $request): array
    {
        $filters = [];

        $isActive = $this->parseNullableBool($request->query->get('is_active'));
        if ($isActive !== null) {
            $filters['is_active'] = $isActive;
        }

        $isMember = $this->parseNullableBool($request->query->get('is_member'));
        if ($isMember !== null) {
            $filters['is_member'] = $isMember;
        }

        $userTypesParam = $request->query->get('user_type');
        $userTypesRaw = [];
        if (is_array($userTypesParam)) {
            $userTypesRaw = $userTypesParam;
        } elseif (is_string($userTypesParam) && trim($userTypesParam) !== '') {
            $userTypesRaw = array_map('trim', explode(',', $userTypesParam));
        }
        if (!empty($userTypesRaw)) {
            $filters['user_types'] = array_values(array_unique(array_map(static function ($v): int {
                return (int) $v;
            }, array_filter($userTypesRaw, static function ($v): bool {
                if ($v === null || $v === '') {
                    return false;
                }
                return is_numeric($v);
            }))));
        }

        $lastFrom = $this->parseDate($request->query->get('last_login_from'));
        $lastTo = $this->parseDate($request->query->get('last_login_to'));
        if ($lastFrom && $lastTo && $lastFrom > $lastTo) {
            $tmp = $lastFrom;
            $lastFrom = $lastTo;
            $lastTo = $tmp;
        }
        if ($lastFrom) {
            $filters['last_login_from'] = $lastFrom;
        }
        if ($lastTo) {
            $filters['last_login_to'] = $lastTo;
        }

        $pageRaw = $request->query->get('page', 1);
        $page = (int) $pageRaw;
        $perPageRaw = $request->query->get('per_page', self::DEFAULT_PER_PAGE);
        $perPage = (int) $perPageRaw;

        $cursorParam = $request->query->get('cursor');
        $cursor = is_numeric($cursorParam) ? (int) $cursorParam : null;

        return [
            'filters' => $filters,
            'page' => $page,
            'per_page' => $perPage,
            'cursor' => $cursor,
        ];
    }

    private function parseNullableBool(null|string $value): ?bool
    {
        if ($value === null || $value === '') {
            return null;
        }
        $normalized = strtolower((string) $value);
        if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
            return true;
        }
        if (in_array($normalized, ['0', 'false', 'no', 'off'], true)) {
            return false;
        }
        return null;
    }

    private function parseDate(null|string $value): ?\DateTimeInterface
    {
        if ($value === null || trim($value) === '') {
            return null;
        }
        try {
            return new \DateTimeImmutable($value);
        } catch (\Throwable) {
            return null;
        }
    }
}


