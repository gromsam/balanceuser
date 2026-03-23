<?php

declare(strict_types=1);

namespace App\Domain\Operation;

final readonly class OperationListResult
{
    /**
     * @param  list<Operation>  $items
     */
    public function __construct(
        public array $items,
        public int $total,
    ) {}
}
