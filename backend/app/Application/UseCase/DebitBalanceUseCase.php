<?php

declare(strict_types=1);

namespace App\Application\UseCase;

use App\Application\Dto\DebitBalanceDto;
use App\Domain\Balance\Balance;
use App\Domain\Balance\BalanceRepositoryInterface;
use App\Domain\Exception\DomainException;
use App\Domain\Exception\InsufficientBalanceException;
use App\Domain\Operation\Operation;
use App\Domain\Operation\OperationRepositoryInterface;
use App\Domain\Operation\OperationType;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

final readonly class DebitBalanceUseCase
{
    public function __construct(
        private BalanceRepositoryInterface $balances,
        private OperationRepositoryInterface $operations,
    ) {}

    public function execute(DebitBalanceDto $dto): void
    {
        try {
            $delta = Money::decimalInputToMinor($dto->amount);
        } catch (\InvalidArgumentException) {
            throw new DomainException('Invalid debit amount.');
        }

        if ($delta < 1) {
            throw new DomainException('Debit amount must be positive.');
        }

        DB::transaction(function () use ($dto, $delta): void {
            $balance = $this->balances->findByUserIdForUpdate($dto->userId);
            if ($balance === null) {
                throw new DomainException('Balance not found for user.');
            }

            if ($balance->amountMinor < $delta) {
                throw new InsufficientBalanceException('Insufficient balance.');
            }

            $newMinor = $balance->amountMinor - $delta;

            $operation = new Operation(
                id: null,
                userId: $dto->userId,
                type: OperationType::Debit,
                amountMinor: $delta,
                description: $dto->description,
                createdAt: new \DateTimeImmutable,
            );

            $this->operations->save($operation);
            $this->balances->save(new Balance($dto->userId, $newMinor));
        });
    }
}
