<?php
namespace App\Services;

use App\Repositories\InvitationRepositoryInterface;
use App\Repositories\CompanyRepositoryInterface;
use App\Enums\Role;
use App\Mail\InvitationMail;
use Illuminate\Support\Facades\Mail;
class InvitationService
{
    public function __construct(
                                protected InvitationRepositoryInterface $repository,
                                protected CompanyRepositoryInterface $crepository 
                                ) 
                                {

                                }

    public function invite($inviter, array $data)
    {

// echo $inviter->role;     print_r($data); die();

    if($inviter->role === Role::SUPER_ADMIN->value)
    {

      $company=$this->crepository->create(['name' => $data['cname']]);
      $company_id=$company->id;

      

$invite=$this->repository->create([
            'company_id' => $company_id,
            'inviter_id' => $inviter->id,
            'email'      => $data['email'],
            'role'       => $data['role'],
            'token'      => \Str::random(32)
        ]);
      Mail::to($invite->email)->send(new InvitationMail($invite));

      
        return $invite;
    }




        if ($inviter->role === Role::ADMIN->value) {


        //  die("sdf");

        $invite= $this->repository->create([
            'company_id' => $inviter->company_id ,
            'inviter_id' => $inviter->id,
            'email'      => $data['email'],
            'role'       => $data['role'],
            'token'      => \Str::random(32)
        ]);

      Mail::to($invite->email)->send(new InvitationMail($invite));

      
        return $invite;
        }

    }
}