<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // Change this line
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
// use App\Models\VendorSession; // Import the VendorSession model

class Vendor extends Authenticatable  // Extend Authenticatable
{
    use HasFactory, Notifiable;


    protected $table = 'vendors';
    protected $primaryKey = 'vendor_id'; // Assuming 'ID' is the primary key, adjust if necessary
    protected $guard = 'vendor'; // Good practice to specify the guard
    public $timestamps = true; // This will manage CREATED_AT and UPDATED_AT automatically

    // Disable the updated_at columns
    // const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'birth_date',
        'gender',
        'grocery_name',
        'grocery_location',
        'retrieve_email',
        'accept_conditions',
        'role_id',
    ];

    // Implement the getAuthPassword() method for authentication
    public function getAuthPassword()
    {
        return $this->password; // Ensure this returns the correct hashed password
    }
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Define the relationship with sessions
    public function sessions(): HasMany
    {
        return $this->hasMany(VendorSession::class);
    }
}
