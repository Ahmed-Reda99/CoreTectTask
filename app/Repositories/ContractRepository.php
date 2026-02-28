<?php

namespace App\Repositories;

use App\Models\Contract;

class ContractRepository implements ContractRepositoryInterface
{
    public function __construct(
        protected Contract $contract
    )
    {}

    public function findById($id)
    {
        return $this->contract->findOrFail($id);
    }
}
