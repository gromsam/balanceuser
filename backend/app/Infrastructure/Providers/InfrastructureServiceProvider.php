<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use App\Domain\Balance\BalanceRepositoryInterface;
use App\Domain\Operation\OperationRepositoryInterface;
use App\Domain\User\UserRepositoryInterface;
use App\Infrastructure\Persistence\EloquentBalanceRepository;
use App\Infrastructure\Persistence\EloquentOperationRepository;
use App\Infrastructure\Persistence\EloquentUserRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Binds Domain repository interfaces to Infrastructure (Eloquent) implementations.
 */
final class InfrastructureServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(BalanceRepositoryInterface::class, EloquentBalanceRepository::class);
        $this->app->bind(OperationRepositoryInterface::class, EloquentOperationRepository::class);
    }
}
