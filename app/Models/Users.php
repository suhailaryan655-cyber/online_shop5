<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Users extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'USERS';

    // Specify the primary key
    protected $primaryKey = 'ID'; // Assuming 'ID' is the primary key, adjust if necessary

    // protected $guard = 'web'; // Good practice to specify the guard
    public $timestamps = true; // This will manage CREATED_AT and UPDATED_AT automatically

    protected $fillable = [
        'username',
        'password',
        'email',
        'full_name',
        'phone',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function getAuthPassword()
    {
        return $this->password; // This should be hashed
    }
}
