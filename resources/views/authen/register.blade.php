<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link rel="stylesheet" href="{{ asset('css/register_vendor.css') }}">

</head>
<body>
    <header class="header_margin">
        <nav class="container">
            <ul class="nav">
                <li>
                    <a href="{{ url('/login_reg') }}">Login</a>
                </li>
                <li>
                    <a href="{{ url('/register') }}">Register</a>
                </li>
            </ul>
        </nav>
    </header>



    @if(session('error'))
        <div class="bg-red-500 text-white p-2 rounded mb-4">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="bg-green-500 text-white p-2 rounded mb-4">{{ session('success') }}</div>
    @endif
    <div class="container_body">
        <h1>Register</h1>
        <div class="form-group">
            <button class="menu-toggle">☰ Account Type</button>
            <nav class="nav2">
                <ul class="nav-list">
                    <li><a href="{{ url('/reg_vendor') }}">بائع</a></li>
                    <li><a href="{{ url('/reg_user') }}">مستخدم</a></li>
                </ul>
            </nav>

        </div>


        <a href="{{ route('login') }}>Already have an account? Login</a>
        </div>
    <script src="{{ asset('js/register_vendor_script.js') }}"></script>

</body>
</html>
