<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

// class Role extends Model
// {
//     /** @use HasFactory<\Database\Factories\UserFactory> */
//     use HasFactory, Notifiable;

//     protected $table = 'user_roles';
//     // protected $primaryKey = 'role_id';

//     /**
//      * The attributes that are mass assignable.
//      *
//      * @var list<string>
//      */
//     protected $fillable = [
//         'role_id',
//         'role_name',
//     ];

// }
class Role extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'user_roles';
    protected $primaryKey = 'role_id'; // تحديد العمود الأساسي

    protected $fillable = [
        'role_id',
        'role_name',
    ];
}
