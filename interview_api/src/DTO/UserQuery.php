<?php
declare(strict_types=1);

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class UserQuery
{
    /**
     * @param int[] $userTypes
     */
    public function __construct(
        #[Assert\Type('bool')]
        public readonly ?bool $isActive,

        #[Assert\Type('bool')]
        public readonly ?bool $isMember,

        #[Assert\All([
            new Assert\Type('integer'),
        ])]
        public readonly array $userTypes,

        #[Assert\Type('DateTimeInterface')]
        public readonly ?\DateTimeInterface $lastLoginFrom,

        #[Assert\Type('DateTimeInterface')]
        public readonly ?\DateTimeInterface $lastLoginTo,

        #[Assert\Positive]
        public readonly int $page,

        #[Assert\Range(min: 1, max: 100)]
        public readonly int $perPage,

            #[Assert\Positive]
            public readonly ?int $cursor = null,
    ) {}
}


