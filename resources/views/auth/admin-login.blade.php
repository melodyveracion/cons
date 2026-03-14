<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ConsoliData</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @include('auth.partials.no-cache-guard')
</head>
<body>

<div class="container">
    <div class="left">
        <h1>ConsoliData</h1>
        <p>Property Management and Supply Office Administrative Access</p>
    </div>

    <div class="login-box">
        <h2>Admin Login</h2>
        <p>Access validation, reporting, and user management tools from one secure workspace.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        @if (session('info'))
            <div class="info-note">
                {{ session('info') }}
            </div>
        @endif

        <form method="POST" action="/admin/login" novalidate>
            @csrf

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}">

            <label>Password</label>
            <input type="password" name="password">

            <button type="submit">Login</button>
        </form>

        <div class="signup-link">
            Don’t have an account?
            <a href="/admin/register">Create Account</a>
        </div>

        <div class="signup-link">
            <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>
    </div>
</div>

</body>
</html>
