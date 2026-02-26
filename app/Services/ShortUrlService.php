<?php

namespace App\Services;

use App\Repositories\ShortUrlRepositoryInterface;
use Illuminate\Support\Str;

class ShortUrlService
{
    protected ShortUrlRepositoryInterface $repository;

    public function __construct(ShortUrlRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function create($user, string $url)
    {
        if (!in_array($user->role, ['admin', 'member'])) {
            abort(403, 'You are not allowed to create short URLs.');
        }

        return $this->repository->create([
            'user_id'     => $user->id,
            'company_id'  => $user->company_id,
            'original_url'=> $url,
            'short_code'  => Str::random(9),
        ]);
    }

    public function list($user)
    {
        return $this->repository->getVisibleUrls($user);
    }
}