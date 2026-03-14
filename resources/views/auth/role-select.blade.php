<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consolidataa - Welcome</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    @include('auth.partials.no-cache-guard')
</head>

<body>

    <div class="overlay"></div>

    <div class="content">
        <h1>ConsoliData</h1>
        <p>A Purchase Management System for the Property Management and Supply Office</p>

        <div class="roles">

            <a href="/unit/login" class="role-card">
                <div class="role-title">Unit / College</div>
            </a>

            <a href="/bac/login" class="role-card">
                <div class="role-title">BAC</div>
            </a>

            <a href="/admin/login" class="role-card">
    <div class="role-title">Property Management Office</div>
</a>

        </div>
    </div>

</body>

</html>