<?php
declare(strict_types=1);

namespace App\Controller;

use App\Http\PaginatedResult;
use App\Repository\TestUserRepository;
use App\DTO\UserQuery;
use App\Transformer\UserTransformer;
use App\Service\UserQueryParser;
use App\Http\ApiResponseFactory;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Annotation\Route;

final class UserController
{
    public function __construct(
        private readonly TestUserRepository $repository,
        private readonly UserTransformer $transformer,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    #[Route(path: '/api/users', name: 'api_users_index', methods: ['GET'])]
    #[OA\Tag(name: 'Users')]
    #[OA\Parameter(name: 'is_active', in: 'query', required: false, schema: new OA\Schema(type: 'boolean'))]
    #[OA\Parameter(name: 'is_member', in: 'query', required: false, schema: new OA\Schema(type: 'boolean'))]
    #[OA\Parameter(name: 'user_type', in: 'query', required: false, schema: new OA\Schema(oneOf: [new OA\Schema(type: 'string', example: '1,2'), new OA\Schema(type: 'array', items: new OA\Items(type: 'integer'))]))]
    #[OA\Parameter(name: 'last_login_from', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date-time'))]
    #[OA\Parameter(name: 'last_login_to', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date-time'))]
    #[OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 1))]
    #[OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: UserQueryParser::DEFAULT_PER_PAGE, maximum: UserQueryParser::MAX_PER_PAGE))]
    #[OA\Response(response: 200, description: 'List users', content: new OA\JsonContent(properties: [
        new OA\Property(property: 'meta', properties: [
            new OA\Property(property: 'total', type: 'integer'),
            new OA\Property(property: 'page', type: 'integer'),
            new OA\Property(property: 'per_page', type: 'integer'),
        ], type: 'object'),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object')),
    ], type: 'object'))]
    #[OA\Response(response: 400, description: 'Invalid request', content: new OA\JsonContent(properties: [
        new OA\Property(property: 'error', type: 'string'),
        new OA\Property(property: 'details', type: 'string'),
    ], type: 'object'))]
    public function index(#[MapQueryString(resolver: 'user_query')] UserQuery $query, Request $request): JsonResponse
    {
        $filters = [
            'is_active' => $query->isActive,
            'is_member' => $query->isMember,
            'user_types' => $query->userTypes,
            'last_login_from' => $query->lastLoginFrom,
            'last_login_to' => $query->lastLoginTo,
        ];
        $result = $this->repository->findByFilters($filters, $query->page, $query->perPage, $query->cursor);
        $items = array_map(function ($row) {
            if (is_array($row)) {
                return $this->transformer->transformRow($row);
            }
            return $this->transformer->transform($row);
        }, $result->items);
        return $this->responseFactory->paginated(new PaginatedResult(
            $items,
            $result->total,
            $result->page,
            $result->perPage,
        ), 200, [], $request);
    }
}


