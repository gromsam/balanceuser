<?php

declare(strict_types=1);

namespace App\Application\Dto;

final readonly class DashboardViewDto
{
    /**
     * @param  list<OperationViewDto>  $operations
     */
    public function __construct(
        public string $balanceAmount,
        public array $operations,
    ) {}
}
