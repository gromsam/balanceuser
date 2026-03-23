<?php

declare(strict_types=1);

namespace App\Domain\User;

interface UserRepositoryInterface
{
    public function findByLogin(string $login): ?User;

    /**
     * @return User with non-null id
     */
    public function create(string $login, string $hashedPassword): User;
}
