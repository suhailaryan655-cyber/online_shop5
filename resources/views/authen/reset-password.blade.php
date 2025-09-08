<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعادة تعيين كلمة المرور</title>
    <link rel="stylesheet" href="{{ asset('css/reset-password.css') }}">
</head>
<body>
    <div class="container">
        <div class="logo"></div>
        <h1>إعادة تعيين كلمة المرور</h1>
        <p class="subtitle">
            أدخل كلمة المرور الجديدة لحسابك
        </p>

        {{-- عرض رسائل الخطأ --}}
        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ $email ?? old('email') }}"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="password-requirements">
                <strong>متطلبات كلمة المرور:</strong>
                <ul>
                    <li>يجب أن تكون 8 أحرف على الأقل</li>
                    <li>يُفضل استخدام مزيج من الأحرف والأرقام</li>
                    <li>تجنب استخدام معلومات شخصية</li>
                </ul>
            </div>

            <div class="form-group">
                <label for="password">كلمة المرور الجديدة</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    minlength="8"
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">تأكيد كلمة المرور</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    minlength="8"
                >
            </div>

            <button type="submit" class="submit-btn">
                إعادة تعيين كلمة المرور
            </button>
        </form>

        <div class="back-link">
            <a href="{{ route('login') }}">
                ← العودة إلى تسجيل الدخول
            </a>
        </div>
    </div>

    <script>
        // التحقق من تطابق كلمات المرور
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmation = this.value;

            if (password !== confirmation && confirmation.length > 0) {
                this.style.borderColor = '#e74c3c';
            } else {
                this.style.borderColor = '#e1e8ed';
            }
        });
    </script>
</body>
</html>

