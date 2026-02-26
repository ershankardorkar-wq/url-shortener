<?php

namespace App\Repositories;

use App\Models\User;

interface ShortUrlRepositoryInterface
{
    public function create(array $data);

    public function getVisibleUrls(User $user);
}