<?php
namespace App\Repositories;

use App\Models\Invitation;

interface InvitationRepositoryInterface
{
    public function create(array $data);
}
