<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_user', 'username', 'password', 'role', 'kabupaten', 'x509_cert'
    ];

    protected $hidden = [
        'password',
    ];

    public function huluPanen()
    {
        return $this->hasMany(HuluPanen::class, 'id_user', 'id_user');
    }
}
