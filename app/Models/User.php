<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    protected $rememberTokenName = false;
    protected $fillable = [
        'document_type',
        'document_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'password_hash',
        'birth_date',
        'gender',
        'status',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Indicar a Laravel que la contraseña está en la columna password_hash
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
