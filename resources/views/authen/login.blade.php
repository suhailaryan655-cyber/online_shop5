<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                {{-- <h2><i class="fas fa-store"></i> منصة   ***الالكترونية للمبيعات</h2> --}}
                <p>مرحباً بك! يرجى تسجيل الدخول للمتابعة</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="login-body">
                {{-- @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ session('error') }}
                    </div>
                @endif --}}

        <form action="{{ route('my_login') }}" method="POST">
            @csrf

                    <div class="form-group">
                        <label for="email">البريد الالكتروني:</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                            placeholder="أدخل بريدك الإلكتروني">
                    </div>
                    <div class="form-group">
                        <label for="password">كلمة المرور:</label>
                        <input type="password" id="password" name="password" required placeholder="أدخل كلمة المرور">
                    </div>

                    <div class="form-group">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">تذكرني</label>
                    </div>

                    <button type="submit" class="btn-primary">تسجيل الدخول</button>

                </form>
                <div class="forgot-password">
                    <a href="{{ url('/forgot-password') }}">نسيت كلمة المرور؟</a>
                    {{-- هنا يجب تحديد المسار الذي يذهب اليه عند نسيان كلمة المرور --}}
                </div>

                <div class="register-links">
                    <p>ليس لديك حساب؟</p>
                    <a href="{{ route('register_user') }}">إنشاء حساب مستخدم</a> |
                    <a href="{{ route('register_vendor') }}">إنشاء حساب بائع</a>
                </div>


            </div>
        </div>
    </div>

    <script src="{{ asset('js/suggest_email.js') }}"></script>
</body>
</html>
