<?php

namespace App\Repositories;

use App\Models\Company;

interface CompanyRepositoryInterface
{
    public function create(array $data): Company;

    public function find(int $id): ?Company;
}