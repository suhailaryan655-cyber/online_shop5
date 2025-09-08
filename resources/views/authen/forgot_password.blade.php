<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نسيت كلمة السر</title>
    <link rel="stylesheet" href="{{ asset('css/forgot-password.css') }}">

</head>
<body>
    <div class="container">
        <div class="logo"></div>
        <h1>نسيت كلمة السر؟</h1>
        <p class="subtitle">
             ! أدخل عنوان بريدك الإلكتروني وسنرسل لك رابط إعادة تعيين كلمة السر
        </p>

        {{-- عرض رسائل النجاح --}}
        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        {{-- عرض رسائل الخطأ --}}
        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" id="resetForm">
            @csrf
            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="example@domain.com"
                    required
                    autocomplete="email"
                >
            </div>
                <div id="suggestions"></div>


            <button type="submit" class="submit-btn" id="submitBtn">
                <span id="btnText">إرسال رابط إعادة التعيين</span>
                <div class="loading" id="loading"></div>
            </button>
        </form>

        <div class="back-link">
            <a href="{{ route('login') }}">
                ← العودة إلى تسجيل الدخول
            </a>
        </div>
    </div>

    <script>
        document.getElementById('resetForm').addEventListener('submit', function() {
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const loading = document.getElementById('loading');

            // تعطيل الزر وإظهار التحميل
            submitBtn.disabled = true;
            btnText.textContent = 'جاري الإرسال...';
            loading.style.display = 'inline-block';
        });
    </script>
    <script src="{{ asset('js/suggest_email.js') }}"></script>
</body>
</html>

