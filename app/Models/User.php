<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    protected $table = 'users';
    protected $primaryKey = 'id'; // Assuming 'ID' is the primary key, adjust if necessary

    public $timestamps = true; // This will manage CREATED_AT and UPDATED_AT automatically

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'password',
        'email',
        'full_name',
        'phone',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    // public function role()
    // {
    //     return $this->belongsTo(Role::class, 'role_id');
    // }

    public function role()
{
    return $this->belongsTo(Role::class, 'role_id', 'role_id');
    // 'role_id' الأول: العمود في جدول users (foreign key)
    // 'role_id' الثاني: العمود الأساسي في جدول user_roles (primary key)
}


    public function getAuthPassword()
    {
        return $this->password; // This should be hashed
    }

}
