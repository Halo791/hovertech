<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Login CMS - Hovertech</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/hovertech-laravel.css') }}" rel="stylesheet">
</head>

<body class="ht-admin">
    <main class="container d-flex align-items-center justify-content-center min-vh-100">
        <form class="ht-admin-panel" style="max-width: 440px; width: 100%;" method="post" action="{{ route('admin.authenticate') }}">
            @csrf
            <div class="ht-logo mb-4">
                <span class="ht-logo-mark">H</span>
                <span class="ht-logo-text" style="color: #071013;">Hovertech CMS</span>
            </div>
            <h1 class="h3 mb-3">Login Admin</h1>
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <div class="ht-admin-field">
                <label>Email</label>
                <input name="email" type="email" value="{{ old('email') }}" required>
            </div>
            <div class="ht-admin-field">
                <label>Password</label>
                <input name="password" type="password" required>
            </div>
            <button class="ht-button w-100" type="submit">Masuk CMS</button>
            <a class="d-block mt-3" href="{{ route('home') }}">Kembali ke website</a>
        </form>
    </main>
</body>

</html>
