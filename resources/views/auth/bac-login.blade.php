<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BAC Login - ConsoliData</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @include('auth.partials.no-cache-guard')
</head>
<body>

<div class="container">
    <div class="left">
        <h1>ConsoliData</h1>
        <p>A Purchase Management System for the Property Management and Supply Office of the University of Northern Philippines</p>
    </div>

    <div class="login-box">
        <h2>BAC Login</h2>
        <p>Review confirmed requests, manage procurement actions, and upload BAC notices.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        @if (session('info'))
            <div class="info-note">
                {{ session('info') }}
            </div>
        @endif

        <form method="POST" action="/bac/login" novalidate>
            @csrf

            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}">

            <label>Password</label>
            <input type="password" name="password">

            <button type="submit">Continue</button>
        </form>

        <div class="signup-link">
            <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>
    </div>
</div>

</body>
</html>
