<?php

namespace App\Services;

use App\Repositories\CompanyRepositoryInterface;
use App\Models\Company;

class CompanyService
{
    public function __construct(protected CompanyRepositoryInterface $repository) {}

    public function create(array $data): Company
    {
        return $this->repository->create($data);
    }

    public function find(int $id): ?Company
    {
        return $this->repository->find($id);
    }
}