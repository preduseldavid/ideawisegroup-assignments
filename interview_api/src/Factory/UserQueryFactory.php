<?php
declare(strict_types=1);

namespace App\Factory;

use App\DTO\UserQuery;
use App\Service\UserQueryParser;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class UserQueryFactory
{
    public function __construct(
        private readonly UserQueryParser $parser,
        private readonly ValidatorInterface $validator,
    ) {}

    public function fromRequest(Request $request): UserQuery
    {
        $parsed = $this->parser->parse($request);
        $dto = new UserQuery(
            $parsed['filters']['is_active'] ?? null,
            $parsed['filters']['is_member'] ?? null,
            $parsed['filters']['user_types'] ?? [],
            $parsed['filters']['last_login_from'] ?? null,
            $parsed['filters']['last_login_to'] ?? null,
            $parsed['page'],
            $parsed['per_page'],
            $parsed['cursor'] ?? null,
        );

        $violations = $this->validator->validate($dto);
        if (count($violations) > 0) {
            $messages = [];
            /** @var ConstraintViolationInterface $v */
            foreach ($violations as $v) {
                $messages[] = sprintf('%s: %s', $v->getPropertyPath(), (string) $v->getMessage());
            }
            throw new \InvalidArgumentException(implode('; ', $messages));
        }

        return $dto;
    }
}


