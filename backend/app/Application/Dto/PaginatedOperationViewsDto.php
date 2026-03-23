<?php

declare(strict_types=1);

namespace App\Application\Dto;

final readonly class PaginatedOperationViewsDto
{
    /**
     * @param  list<OperationViewDto>  $items
     */
    public function __construct(
        public array $items,
        public int $total,
    ) {}
}
