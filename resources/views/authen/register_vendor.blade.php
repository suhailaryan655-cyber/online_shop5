<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link rel="stylesheet" href="{{ asset('css/register_user.css') }}">

</head>
<body>
    <header class="header_margin">
        <nav class="container">
            <ul class="nav">
                <li>
                    <a href="{{ url('/login_reg') }}">Login</a>
                </li>
                <li>
                    <a href="{{ url('/reg_vendor') }}">Register</a>
                </li>
            </ul>
        </nav>
    </header>

        <div class="form-group">
            <button class="menu-toggle">☰ Account Type</button>
            <nav class="nav2">
                <ul class="nav-list">
                    <li><a href="{{ url('/reg_vendor') }}">بائع</a></li>
                    <li><a href="{{ url('/reg_user') }}">مستخدم</a></li>
                </ul>
            </nav>

        </div>

        <div class="container_user_form">
        @if(session('error'))
            <div class="alert alert-danger" style="color: red">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="alert alert-success" style="color: red">
                {{ session('success') }}
            </div>
        @endif
            <form action="{{ route('vendor_reg') }}" method="post">
                @csrf

                <div>
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" required>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email"  required>
                </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password:</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required>
                    </div>
                <div>
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" required>
                </div>
                <div>
                    <label for="birth_date">Birth Date</label>
                    <input type="date" name="birth_date" id="birth_date" required>
                </div>
                <div>
                    <label for="gender">Gender</label>
                    <select name="gender" id="gender" required>
                        <option value="">Select Gender</option>
                        <option value="m">Male</option>
                        <option value="f">Female</option>
                    </select>
                </div>
                <div>
                    <label for="grocery_name">Grocery Name</label>
                    <input type="text" name="grocery_name" id="grocery_name" value="{{ old('grocery_name') }}" required>
                </div>
                <div>
                    <label for="grocery_location">Grocery Location</label>
                    <input type="text" name="grocery_location" id="grocery_location" value="{{ old('grocery_location') }}"
                        required>
                </div>

                <div>
                    <label for="retrieve_email">Retrieve Email</label>
                    <input type="email" name="retrieve_email" id="retrieve_email" value="{{ old('retrieve_email') }}">
                </div>

                <div>

                    <label for="accept_conditions">Accept Conditions</label>
                    <input type="hidden" name="accept_conditions" value="0">
                    <label for="accept_conditions">I accept the conditions</label>
                    <input type="checkbox" name="accept_conditions" id="accept_conditions" value="1" required>

                </div>
            <input type="number" id="role_id" name="role_id" value="2" hidden> <!-- Default role ID for user -->

                <button type="submit">Register</button>
            </form>

            <a href="{{ route('login') }}">Already have an account? Login</a>
        </div>
    <script src="{{ asset('js/login_auth.js') }}"></script>
    <script src="{{ asset('js/register_vendor_script.js') }}"></script>

</body>
</html>
