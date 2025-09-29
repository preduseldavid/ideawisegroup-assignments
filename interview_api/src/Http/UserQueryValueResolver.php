<?php
declare(strict_types=1);

namespace App\Http;

use App\DTO\UserQuery;
use App\Factory\UserQueryFactory;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\AsTargetedValueResolver;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

#[AsTargetedValueResolver('user_query')]
final class UserQueryValueResolver implements ValueResolverInterface
{
    public function __construct(private readonly UserQueryFactory $factory) {}

    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if (UserQuery::class !== $argument->getType()) {
            return [];
        }
        try {
            yield $this->factory->fromRequest($request);
        } catch (\InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage(), $e);
        }
    }
}


