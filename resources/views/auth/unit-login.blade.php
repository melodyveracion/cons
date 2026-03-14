<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unit Login - ConsoliData</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @include('auth.partials.no-cache-guard')
</head>
<body>

<div class="overlay"></div>

<div class="container">
    <div class="left">
        <h1>ConsoliData</h1>
        <p>Purchase Management System for Units and Colleges of the Property Management and Supply Office</p>
    </div>

    <div class="login-box">
        <h2>Unit / College Login</h2>
        <p>Sign in with your email, assigned fund source, and password.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        @if (session('info'))
            <div class="info-note">
                {{ session('info') }}
            </div>
        @endif

        <form method="POST" action="{{ route('unit.login') }}" novalidate>
            @csrf

            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}">

            <label>Assigned Fund Source</label>
            <select name="fund_source_id">
                <option value="">Select your fund source</option>
                @foreach ($fundSourceGroups as $departmentName => $fundSources)
                    <optgroup label="{{ $departmentName }}">
                        @foreach ($fundSources as $fundSource)
                            <option value="{{ $fundSource->id }}" @selected((string) old('fund_source_id') === (string) $fundSource->id)>
                                {{ $fundSource->name }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            <div style="margin-top: 6px; font-size: 12px; color: rgba(255,255,255,0.85);">
                Choose the fund source assigned to your unit account.
            </div>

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
