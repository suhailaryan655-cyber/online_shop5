<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;


use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User; // Import the User model
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;

use App\Models\Role; // Import the Role model


class AuthController extends Controller
{

    public function showLoginForm()
    {
        return view('authen.login');
    }

    public function showRegisterUserForm()
    {
        return view('authen.register_user');
    }

    public function showRegisterVendorForm()
    {
        return view('authen.register_vendor');
    }

    public function showRegisterForm()
    {
        return view('authen.register');
    }

    public function showMainPageUser(){
            return view('user.mainPageUser'); // Return the dashboard view for authenticated users

    }

    public function showMainPageGuest(){
        if (Auth::guard('web')->check()) {
            $user = Auth::user();
            $role_name = Role::where('role_id', $user->role_id)->first()->ROLE_NAME;
            if ($role_name == 'user') {
                return redirect()->intended('/mainPageUser');
            } elseif ($role_name == 'admin') {
                return redirect()->intended('/mainPageAdmin');
            }
        }

        if (Auth::guard('vendor')->check()) {
            return redirect()->intended('/home');
        }
        return view('guest.mainPageGuest');
    }

//


    public function showMainPageAdmin(){
        return view('admin.mainPageAdmin');
    }
    public function showMainPageVendor()
    {
        return view('vendor.home-page');
    }

    public function register(Request $request)
    {
        $role_id = $request->input('role_id'); // Default to role_id if not

        if ($role_id == 3) {
            // Validate the incoming request data with custom messages
            $validatedData = $request->validate([
                'username' => 'required|string|max:255|unique:users,USERNAME',
                'email' => 'required|email|max:255|unique:users,EMAIL',
                'password' => 'required|string|min:8|confirmed',
                'full_name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:15',
                'role_id' => 'required|integer'
            ], [
                'username.required' => 'Username is required.',
                'username.unique' => 'This username is already taken.',
                'email.required' => 'Email is required.',
                'email.email' => 'Please provide a valid email address.',
                'email.unique' => 'This email is already registered.',
                'password.required' => 'Password is required.',
                'password.min' => 'Password must be at least 8 characters.',
                'password.confirmed' => 'Passwords do not match.',
                'full_name.required' => 'Full name is required.',
                'phone.max' => 'Phone number cannot exceed 15 characters.',
                'role_id.required' => 'Role ID is required.',
                'role_id.integer' => 'Role ID must be an integer.'
            ]);

            // Check if the email or username or phone already exists
            $existUser = User::where('email', $validatedData['email'])
                ->orWhere('username', $validatedData['username'])
                ->orWhere('phone', $validatedData['phone'])
                ->first();

            $existVendor = Vendor::where('email', $validatedData['email'])
                ->orWhere('phone', $validatedData['phone'])
                ->first();

            if ($existUser or $existVendor) {
                return redirect('/reg_user')->with('error', 'Email, username, or phone number already exists!');
            }


            // Create user Account
            User::create([
                'username' => $validatedData['username'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'full_name' => $validatedData['full_name'],
                'phone' => $validatedData['phone'],
                'role_id' => $validatedData['role_id'],
            ]);

            return redirect('/login_reg')->with('success', 'User added successfully!');
        } elseif ($role_id == 2) {
            // Validate the incoming request data with custom messages
            $validatedData = $request->validate([
                'name' => 'required|string|max:60',
                'email' => 'required|string|email|max:50|unique:vendors,email',
                'password' => 'required|string|min:8|confirmed',
                'phone' => 'required|string|max:15',
                'birth_date' => 'nullable|date',
                'gender' => 'required|in:m,f',
                'grocery_name' => 'required|string|max:60',
                'grocery_location' => 'nullable|string|max:60',
                'retrieve_email' => 'nullable|string|max:50',
                'accept_conditions' => 'required|in:0,1',
                'role_id' => 'required|integer'
            ], [
                'name.required' => 'Name is required.',
                'email.required' => 'Email is required.',
                'email.email' => 'Please provide a valid email address.',
                'email.unique' => 'This email is already registered.',
                'password.required' => 'Password is required.',
                'password.min' => 'Password must be at least 8 characters.',
                'password.confirmed' => 'Passwords do not match.',
                'phone.required' => 'Phone number is required.',
                'grocery_name.required' => 'Grocery name is required.',
                'gender.required' => 'Gender selection is required.',
                'accept_conditions.required' => 'You must accept the conditions.',
                'role_id.required' => 'Role ID is required.',
                'role_id.integer' => 'Role ID must be an integer.'
            ]);

            // Check if the email or phone already exists

            $existUser = User::where('email', $validatedData['email'])
                ->orWhere('phone', $validatedData['phone'])
                ->first();

            $existVendor = Vendor::where('email', $validatedData['email'])
                ->orWhere('phone', $validatedData['phone'])
                ->first();

            if ($existUser or $existVendor) {
                return redirect('/reg_vendor')->with('error', 'Email or phone number already exists!');
            }

            // Create vendor Account
            Vendor::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'phone' => $validatedData['phone'],
                'birth_date' => $validatedData['birth_date'],
                'gender' => $validatedData['gender'],
                'grocery_name' => $validatedData['grocery_name'],
                'grocery_location' => $validatedData['grocery_location'],
                'retrieve_email' => $validatedData['retrieve_email'],
                'accept_conditions' => $validatedData['accept_conditions'] ? (int) 1 : (int) 0,
                'role_id' => $validatedData['role_id'],
            ]);

            return redirect('/login_reg')->with('success', 'Vendor added successfully!');
        }
    }

    // Handle the login request
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to log in as a regular User
        if (Auth::guard('web')->attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            //Auth::user()->full_name
            $user=Auth::user();
            $role_name=Role::where('role_id', $user->role_id)->first()->ROLE_NAME;
            if($role_name=='user')
            {
                return redirect()->intended('/mainPageUser');
            }elseif($role_name=='admin')
            {
                return redirect()->intended('/mainPageAdmin');
            }

        }

        // Attempt to log in as a Vendor
        if (Auth::guard('vendor')->attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/home');
        }


        return back()->withErrors([
            'email' => 'The provided credentials do not match any of our records.',
        ])->onlyInput('email');
    }



    // Handle logout
    public function logout(Request $request)
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        } elseif (Auth::guard('vendor')->check()) {
            Auth::guard('vendor')->logout();
        }
        // elseif (Auth::guard('admin')->check()) {
        //     Auth::guard('admin')->logout();
        // }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login_reg');
    }




}
