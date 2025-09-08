<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
            //   $user = Auth::user();
            //   return view('dashboard.profile' ,compact('user'));
            //********************************** */
    if (Auth::guard('web')->check()) {
            // المستخدم العادي مسجل
            $user = Auth::guard('web')->user();
            $type = 'user';
        } elseif (Auth::guard('vendor')->check()) {
            // البائع مسجل
            $user = Auth::guard('vendor')->user();
            $type = 'vendor';
        } else {
            // لا أحد مسجل
            return redirect()->route('login')->withErrors('لم يتم تسجيل الدخول');
        }

        return view('dashboard.profile', compact('user', 'type'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
   public function show($id)
{
    $user = Auth::user(); // المستخدم الحالي
    return view('dashboard.profile', compact('user'));
}

    /**
     * Show the form for editing the specified resource.
     */


public function edit($id)
{
    $user = User::findOrFail($id);
    return view('dashboard.EditeProfile', compact('user'));
}



    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, $id)
{
    $user = User::findOrFail($id);
    $user->update($request->all());

   return redirect()->route('profile.edit', $user->id)
                 ->with('success', 'تم تحديث البروفايل بنجاح');

}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
