<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class ForgotPasswordController extends Controller
{
    /**
     * عرض صفحة نسيت كلمة المرور
     */
    public function showLinkRequestForm()
    {
        return view('authen.forgot_password');
    }

    /**
     * إرسال رابط إعادة تعيين كلمة المرور
     */
    public function sendResetLinkEmail(Request $request)
    {
        // التحقق من صحة البيانات المدخلة
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = $request->email;

        $user_or_vendor = User::where('email', $email)->first();


        if($user_or_vendor) {
            // البحث في جدول المستخدمين أولاً
            $userType = 'user';

            // إنشاء رمز إعادة التعيين
            $token = Str::random(64);

            // حذف أي رموز سابقة لنفس البريد الإلكتروني
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            // إدراج الرمز الجديد
            DB::table('password_reset_tokens')->insert([
                'email' => $email,
                'token' => Hash::make($token),
                'created_at' => now()
            ]);

        } elseif(!$user_or_vendor) {
            // إذا لم يوجد في جدول المستخدمين، البحث في جدول البائعين
            $user_or_vendor = Vendor::where('email', $email)->first();
            $userType = 'vendor';

            // إنشاء رمز إعادة التعيين
            $token = Str::random(64);

            // حذف أي رموز سابقة لنفس البريد الإلكتروني
            DB::table('password_reset_tokens_vendors')->where('email', $email)->delete();

            // إدراج الرمز الجديد
            DB::table('password_reset_tokens_vendors')->insert([
                'email' => $email,
                'token' => Hash::make($token),
                'created_at' => now()
            ]);

        }

        // إذا لم يوجد المستخدم في أي من الجدولين
        else {
            return back()->withErrors([
                'email' => 'لا يوجد حساب مرتبط بهذا البريد الإلكتروني'
            ])->withInput();
        }

        // إرسال البريد الإلكتروني
        try {
            Mail::send('authen.password-reset', [
                'token' => $token,
                'email' => $email,
                'user_type' => $userType,
                'user' => $user_or_vendor
            ], function ($message) use ($email) {
                $message->to($email);
                $message->subject('إعادة تعيين كلمة المرور');
            });

            return back()->with('status', 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني');

        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => 'حدث خطأ أثناء إرسال البريد الإلكتروني. يرجى المحاولة مرة أخرى'
            ])->withInput();
        }
    }

    /**
     * عرض صفحة إعادة تعيين كلمة المرور
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('authen.reset-password')->with([
            'token' => $token,
            'email' => $request->email
        ]);
    }

    /**
     * إعادة تعيين كلمة المرور
     */
    public function reset(Request $request)
    {
        // التحقق من صحة البيانات
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'token.required' => 'رمز التحقق مطلوب',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // التحقق من صحة الرمز
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();
        $user_type='user';
        //     للمستخدمين  token إذا لم يوجد في جدول ال
        if(!$passwordReset) {
            $passwordReset = DB::table('password_reset_tokens_vendors')
                ->where('email', $request->email)
                ->first();
            $user_type='vendor';
        }

        if (!$passwordReset || !Hash::check($request->token, $passwordReset->token)) {
            return back()->withErrors(['email' => 'رمز إعادة التعيين غير صحيح أو منتهي الصلاحية']);
        }

        // التحقق من انتهاء صلاحية الرمز (24 ساعة)
        if (now()->diffInHours($passwordReset->created_at) > 24) {
            return back()->withErrors(['email' => 'رمز إعادة التعيين منتهي الصلاحية']);
        }

        //  البحث وتحديث كلمة المرور
        if($user_type === 'user') {
            // البحث عن المستخدم وتحديث كلمة المرور
            $user = User::where('email', $request->email)->first();

            if ($user) {
                $user->update(['password' => Hash::make($request->password)]);
                // حذف رمز إعادة التعيين
                DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            } else {
                return back()->withErrors(['email' => 'المستخدم غير موجود']);
            }
        } elseif($user_type === 'vendor') {
            // البحث عن البائع وتحديث كلمة المرور
            $vendor = Vendor::where('email', $request->email)->first();
            // حذف رمز إعادة التعيين
            DB::table('password_reset_tokens_vendors')->where('email', $request->email)->delete();
            if (!$vendor) {
                return back()->withErrors(['email' => 'البائع غير موجود']);
            }
        }else {
            return back()->withErrors(['email' => 'نوع المستخدم غير معروف']);
        }

        // إعادة توجيه المستخدم إلى صفحة تسجيل الدخول مع رسالة نجاح لتحديث كلمة المرور
        return redirect()->route('login')->with('status', 'تم تغيير كلمة المرور بنجاح');
    }


}

