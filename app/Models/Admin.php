<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    //
    protected $table      = 'admins';
    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'username',
        'password',
        'email',
    ];

    protected $hidden = ['password'];

    public function cushions()
    {
        return $this->hasMany(Cushion::class, 'id_admin','id_admin');
    }
}
