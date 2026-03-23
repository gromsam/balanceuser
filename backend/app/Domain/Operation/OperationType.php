<?php

declare(strict_types=1);

namespace App\Domain\Operation;

enum OperationType: string
{
    case Credit = 'credit';
    case Debit = 'debit';
}
