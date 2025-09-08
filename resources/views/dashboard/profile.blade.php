@extends('layouts.master')
@section('content')
<div class="container mt-4 mb-4 p-3 d-flex justify-content-center">
    <div class="card p-4 text-center" style="width: 400px;">
        <div class="image d-flex flex-column justify-content-center align-items-center">
            <button class="btn btn-secondary">
                <img src="" height="100" width="100" />
            </button>


<h2>صفحة البروفايل</h2>
<p>الاسم: {{ $user->full_name }}</p>
<p>البريد: {{ $user->email }}</p>
<p>نوع الحساب:
    @switch($user->role?->role_name)
        @case('Admin')
            Admin
            @break
        @case('Vendor')
            Vendor
            @break
        @default
            User
    @endswitch
</p>





            <!-- أيقونات التواصل -->
            <div class="gap-3 mt-3 icons d-flex flex-row justify-content-center align-items-center">
                <span><i class="fa fa-twitter"></i></span>
                <span><i class="fa fa-facebook-f"></i></span>
                <span><i class="fa fa-instagram"></i></span>
                <span><i class="fa fa-linkedin"></i></span>
            </div>

              <!-- الأزرار -->
        <div class=" d-flex justify-content-center mt-3 gap-3">
            <!-- زر  تعديل -->
            <a href="{{ route('profile.edit', Auth::user()->id) }}" class="btn btn-primary px-4">
                تعديل الملف
            </a>

            <!-- زر تسجيل الخروج -->
            <a href="{{ route('logout') }}" class="btn btn-danger px-4"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                تسجيل خروج
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form> <br>

            <div class="text mt-3">
                <span>هذا هو ملفك الشخصي يحتوي على معلوماتك الأساسية ويمكنك تعديله في أي وقت.</span>
            </div>


        </div>
    </div>
</div>
@endsection
