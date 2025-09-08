<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعادة تعيين كلمة المرور</title>
    <link rel="stylesheet" href="{{ asset('css/password-reset.css') }}">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 إعادة تعيين كلمة المرور</h1>
        </div>

        <div class="content">
            <div class="greeting">
                مرحباً {{ $user->name ?? $user->full_name ?? 'عزيزي المستخدم' }}،
            </div>

            <div class="message">
                تلقينا طلباً لإعادة تعيين كلمة المرور الخاصة بحسابك. إذا كنت قد طلبت ذلك، يرجى النقر على الزر أدناه لإعادة تعيين كلمة المرور.
            </div>

            <div class="button-container">
                <a href="{{ url('/reset-password/' . $token . '?email=' . urlencode($email)) }}" class="reset-button">
                    إعادة تعيين كلمة المرور
                </a>
            </div>

            <div class="expiry-info">
                <strong>ملاحظة مهمة:</strong> هذا الرابط صالح لمدة 24 ساعة فقط من وقت إرسال هذا البريد.
            </div>

            <div class="message">
                إذا لم تتمكن من النقر على الزر أعلاه، يمكنك نسخ الرابط التالي ولصقه في متصفحك:
            </div>

            <div class="alternative-link">
                {{ url('/reset-password/' . $token . '?email=' . urlencode($email)) }}
            </div>

            <div class="warning">
                <strong>تحذير أمني:</strong> إذا لم تطلب إعادة تعيين كلمة المرور، يرجى تجاهل هذا البريد الإلكتروني. لن يتم تغيير كلمة المرور الخاصة بك.
            </div>

            <div class="message">
                <strong>معلومات إضافية:</strong>
                <br>
                • نوع الحساب: {{ $user_type == 'user' ? 'مستخدم' : 'بائع' }}
                <br>
                • البريد الإلكتروني: {{ $email }}
                <br>
                • وقت الطلب: {{ now()->format('Y-m-d H:i:s') }}
            </div>
        </div>

        <div class="footer">
            <p>هذا البريد الإلكتروني تم إرساله تلقائياً، يرجى عدم الرد عليه.</p>
            <p>إذا كان لديك أي استفسارات، يرجى التواصل مع فريق الدعم.</p>
            <p>&copy; {{ date('Y') }} جميع الحقوق محفوظة</p>
        </div>
    </div>
</body>
</html>

