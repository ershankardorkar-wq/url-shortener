<?php
namespace App\Repositories;

use App\Models\Invitation;

class InvitationRepository implements InvitationRepositoryInterface
{
    public function create(array $data)
    {
              $Invitation=Invitation::create($data);
              return $Invitation;
    }
          public function accept(int $id)
    {
        return Invitation::where('id', $id)
            ->update(['accepted' => 1]);
    }
}