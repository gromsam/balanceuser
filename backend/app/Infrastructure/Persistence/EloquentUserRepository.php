<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use App\Models\User as UserModel;

final class EloquentUserRepository implements UserRepositoryInterface
{
    public function findByLogin(string $login): ?User
    {
        $model = UserModel::query()->where('login', $login)->first();

        return $model === null ? null : $this->toDomain($model);
    }

    public function create(string $login, string $hashedPassword): User
    {
        $model = UserModel::query()->create([
            'login' => $login,
            'password' => $hashedPassword,
        ]);

        return $this->toDomain($model);
    }

    private function toDomain(UserModel $model): User
    {
        return new User(
            id: (int) $model->id,
            login: (string) $model->login,
        );
    }
}
