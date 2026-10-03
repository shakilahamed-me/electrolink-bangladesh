<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
    @include('admins.partials.auth_style')
</head>
<body>
    <div class="auth-card">
        <h2>Reset Password</h2>
        <p>Choose a new password (minimum 8 characters).</p>

        @if ($errors->any())
            <div class="msg err">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif

        <form method="POST" action="{{ route('admin.password.reset.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" minlength="8" required autofocus>
            <label for="password_confirmation">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required>
            <button type="submit">Reset Password</button>
        </form>
        <a class="back" href="{{ route('admin.login') }}">&larr; Back to Sign In</a>
    </div>
</body>
</html>
