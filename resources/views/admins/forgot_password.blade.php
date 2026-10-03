<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
    @include('admins.partials.auth_style')
</head>
<body>
    <div class="auth-card">
        <h2>Forgot Password?</h2>
        <p>Enter your admin email and we will send you a reset link.</p>

        @if (session('status'))
            <div class="msg ok">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="msg err">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif

        <form method="POST" action="{{ route('admin.password.forgot.send') }}">
            @csrf
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            <button type="submit">Send Reset Link</button>
        </form>
        <a class="back" href="{{ route('admin.login') }}">&larr; Back to Sign In</a>
    </div>
</body>
</html>
