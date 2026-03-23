<?php

declare(strict_types=1);

namespace App\Application\UseCase;

use App\Application\Dto\CreateUserDto;
use App\Domain\Balance\BalanceRepositoryInterface;
use App\Domain\Exception\DomainException;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

final readonly class CreateUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $users,
        private BalanceRepositoryInterface $balances,
    ) {}

    public function execute(CreateUserDto $dto): User
    {
        $login = trim($dto->login);
        if ($login === '' || $dto->plainPassword === '') {
            throw new DomainException('Login and password are required.');
        }

        if ($this->users->findByLogin($login) !== null) {
            throw new DomainException('User with this login already exists.');
        }

        return DB::transaction(function () use ($login, $dto): User {
            $user = $this->users->create($login, Hash::make($dto->plainPassword));
            $this->balances->createEmptyForUser($user->id);

            return $user;
        });
    }
}
