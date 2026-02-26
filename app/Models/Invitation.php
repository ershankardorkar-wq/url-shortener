<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
      protected $fillable = [
        'company_id',
        'inviter_id',
        'email',
        'role',
        'token',
        'accepted'
    ];


public function company() {
    return $this->belongsTo(Company::class);
}
public function user() {
    return $this->belongsTo(User::class);
}

}
