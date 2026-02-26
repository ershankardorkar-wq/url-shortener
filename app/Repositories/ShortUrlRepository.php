<?php

namespace App\Repositories;

use App\Models\ShortUrl;
use App\Models\User;
use App\Repositories\ShortUrlRepositoryInterface;

class ShortUrlRepository implements ShortUrlRepositoryInterface
{
    public function create(array $data)
    {
        return ShortUrl::create($data);
    }

    public function getVisibleUrls(User $user)
    {
        
        if ($user->role === 'admin') {
    return ShortUrl::where('company_id', $user->company_id)->paginate(5);
}

if ($user->role === 'member') {
    return ShortUrl::where('user_id', $user->id)->paginate(5);
}

if ($user->role === 'super_admin') {
    return ShortUrl::paginate(5);
}
        return collect();   
        
    }
}