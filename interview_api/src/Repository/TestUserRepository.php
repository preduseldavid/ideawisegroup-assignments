<?php
declare(strict_types=1);

namespace App\Repository;

use App\Entity\TestUser;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use App\Http\PaginatedResult;
use Doctrine\Persistence\ManagerRegistry;

final class TestUserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TestUser::class);
    }

    /**
     * @param array{'is_active'?: bool|null, 'is_member'?: bool|null, 'last_login_from'?: \DateTimeInterface|null, 'last_login_to'?: \DateTimeInterface|null, 'user_types'?: int[]} $filters
     */
    public function findByFilters(array $filters, int $page, int $perPage, ?int $cursor = null): PaginatedResult
    {
        $qb = $this->createQueryBuilder('u');

        if (array_key_exists('is_active', $filters) && $filters['is_active'] !== null) {
            $qb->andWhere('u.isActive = :isActive')
               ->setParameter('isActive', (bool) $filters['is_active']);
        }

        if (array_key_exists('is_member', $filters) && $filters['is_member'] !== null) {
            $qb->andWhere('u.isMember = :isMember')
               ->setParameter('isMember', (bool) $filters['is_member']);
        }

        if (!empty($filters['user_types'])) {
            $qb->andWhere('u.userType IN (:userTypes)')
               ->setParameter('userTypes', $filters['user_types']);
        }

        if (!empty($filters['last_login_from'])) {
            $qb->andWhere('u.lastLoginAt >= :lastFrom')
               ->setParameter('lastFrom', $filters['last_login_from']);
        }

        if (!empty($filters['last_login_to'])) {
            $qb->andWhere('u.lastLoginAt <= :lastTo')
               ->setParameter('lastTo', $filters['last_login_to']);
        }

        $countQb = clone $qb;
        $total = (int) $countQb->select('COUNT(u.id)')->resetDQLPart('orderBy')->getQuery()->getSingleScalarResult();

        // Keyset pagination when the cursor is provided; otherwise fall back to offset
        if ($cursor !== null) {
            $qb->andWhere('u.id > :cursor')->setParameter('cursor', $cursor);
        }

        // Select only the fields we return and hydrate as arrays to reduce memory/CPU
        $qb->select(
            'u.id AS id',
            'u.username AS username',
            'u.email AS email',
            'u.isMember AS is_member',
            'u.isActive AS is_active',
            'u.userType AS user_type',
            'u.lastLoginAt AS last_login_at',
            'u.createdAt AS created_at',
            'u.updatedAt AS updated_at'
        )
           ->orderBy('u.id', 'ASC')
           ->setMaxResults($perPage);

        if ($cursor === null) {
            $qb->setFirstResult(($page - 1) * $perPage);
        }

        $query = $qb->getQuery();
        $query->setHydrationMode(\Doctrine\ORM\AbstractQuery::HYDRATE_ARRAY);
        /** @var list<array{id:int,username:string,email:string,is_member:bool,is_active $items :?bool,user_type:int,last_login_at:?\DateTimeInterface,created_at:\DateTimeInterface,updated_at:\DateTimeInterface}> $items */
        $items = $query->getResult();

        return new PaginatedResult($items, $total, $page, $perPage);
    }
}


