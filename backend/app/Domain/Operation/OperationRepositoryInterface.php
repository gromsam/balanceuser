<?php

declare(strict_types=1);

namespace App\Domain\Operation;

interface OperationRepositoryInterface
{
    /**
     * @return Operation with non-null id
     */
    public function save(Operation $operation): Operation;

    public function countByUserId(int $userId): int;

    /**
     * @return list<Operation>
     */
    public function findRecentByUserId(int $userId, int $limit): array;

    /**
     * @param  'asc'|'desc'  $sortDirection
     * @param  positive-int  $page
     * @param  positive-int  $perPage
     */
    public function findForUserFilteredPaginated(
        int $userId,
        ?string $description,
        string $sortDirection,
        int $page,
        int $perPage,
    ): OperationListResult;
}
