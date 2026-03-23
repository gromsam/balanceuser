<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Application\Dto\CreateUserDto;
use App\Application\Dto\CreditBalanceDto;
use App\Application\Dto\DebitBalanceDto;
use App\Application\UseCase\CreateUserUseCase;
use App\Application\UseCase\CreditBalanceUseCase;
use App\Application\UseCase\DebitBalanceUseCase;
use App\Domain\Balance\BalanceRepositoryInterface;
use App\Domain\Operation\OperationRepositoryInterface;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use App\Support\Money;
use Illuminate\Database\Seeder;

/**
 * Seeds data through Application use cases → Domain → Infrastructure (Eloquent).
 */
final class LayeredDemoSeeder extends Seeder
{
    private const string ADMIN_LOGIN = 'admin@app.com';

    private const string ADMIN_PASSWORD = 'admin';

    public function run(): void
    {
        $users = app(UserRepositoryInterface::class);
        $balances = app(BalanceRepositoryInterface::class);
        $operations = app(OperationRepositoryInterface::class);
        $createUser = app(CreateUserUseCase::class);
        $credit = app(CreditBalanceUseCase::class);
        $debit = app(DebitBalanceUseCase::class);

        $user = $users->findByLogin(self::ADMIN_LOGIN);
        if ($user === null) {
            $user = $createUser->execute(new CreateUserDto(self::ADMIN_LOGIN, self::ADMIN_PASSWORD));
        }

        $userId = $this->requireUserId($user);

        if ($balances->findByUserId($userId) === null) {
            $balances->createEmptyForUser($userId);
        }

        if ($operations->countByUserId($userId) > 0) {
            $this->command?->info('LayeredDemoSeeder: operations already present, skipping financial seed.');

            return;
        }

        /** @var list<array{type: 'credit'|'debit', amount: string, description: string}> $txs */
        $txs = [
            ['type' => 'credit', 'amount' => '10000.00', 'description' => 'Сидер: начальный депозит'],
            ['type' => 'credit', 'amount' => '2500.00', 'description' => 'Сидер: зачисление зарплаты'],
            ['type' => 'debit', 'amount' => '1200.00', 'description' => 'Сидер: аренда жилья'],
            ['type' => 'credit', 'amount' => '500.00', 'description' => 'Сидер: кэшбэк банка'],
            ['type' => 'debit', 'amount' => '89.90', 'description' => 'Сидер: подписка сервиса'],
            ['type' => 'debit', 'amount' => '450.75', 'description' => 'Сидер: продукты в супермаркете'],
            ['type' => 'credit', 'amount' => '200.00', 'description' => 'Сидер: входящий перевод'],
            ['type' => 'debit', 'amount' => '33.50', 'description' => 'Сидер: кофе'],
            ['type' => 'debit', 'amount' => '1200.00', 'description' => 'Сидер: коммунальные платежи'],
            ['type' => 'credit', 'amount' => '800.00', 'description' => 'Сидер: возврат за покупку'],
            ['type' => 'debit', 'amount' => '599.00', 'description' => 'Сидер: техника'],
            ['type' => 'credit', 'amount' => '150.00', 'description' => 'Сидер: бонус программы лояльности'],
            ['type' => 'debit', 'amount' => '45.00', 'description' => 'Сидер: такси'],
            ['type' => 'debit', 'amount' => '12.40', 'description' => 'Сидер: парковка'],
            ['type' => 'credit', 'amount' => '3000.00', 'description' => 'Сидер: премия'],
            ['type' => 'debit', 'amount' => '890.00', 'description' => 'Сидер: ремонт'],
            ['type' => 'debit', 'amount' => '76.20', 'description' => 'Сидер: аптека'],
            ['type' => 'credit', 'amount' => '50.00', 'description' => 'Сидер: компенсация'],
            ['type' => 'debit', 'amount' => '2500.00', 'description' => 'Сидер: крупная покупка'],
            ['type' => 'debit', 'amount' => '100.00', 'description' => 'Сидер: прочий расход'],
        ];

        foreach ($txs as $tx) {
            if ($tx['type'] === 'credit') {
                $credit->execute(new CreditBalanceDto($userId, $tx['amount'], $tx['description']));
            } else {
                $debit->execute(new DebitBalanceDto($userId, $tx['amount'], $tx['description']));
            }
        }

        $finalBalance = $balances->findByUserId($userId);
        $minor = $finalBalance === null ? 0 : $finalBalance->amountMinor;

        $this->command?->info(sprintf(
            'LayeredDemoSeeder: %s — %d операций через use case, баланс %s.',
            self::ADMIN_LOGIN,
            count($txs),
            Money::minorToDisplay($minor),
        ));
    }

    private function requireUserId(User $user): int
    {
        if ($user->id === null) {
            throw new \RuntimeException('User id is required after persistence.');
        }

        return $user->id;
    }
}
