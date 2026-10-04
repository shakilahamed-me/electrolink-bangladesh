@extends('website.layouts.master')
@section('description', 'Unique Prime Engineering Solutions')
@section('title', 'Tools')
@section('content')

<style>
    .custom-login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 70vh;
    }

    .custom-login-box {
        background: #fff;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        width: 100%;
        max-width: 420px;
    }

    .custom-login-box h2 {
        font-weight: 700;
        margin-bottom: 10px;
        color: #222;
    }

    .custom-login-box p {
        margin-bottom: 25px;
        color: #666;
        font-size: 14px;
    }

    .form-group {
        position: relative;
        margin-bottom: 20px;
    }

    .form-group input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #ddd;
        border-radius: 6px;
        outline: none;
        font-size: 14px;
        transition: 0.3s;
        background-color: #fafafa;
        color: #333;
    }

    .form-group input:focus {
        border-color: #474747;
        background-color: #fff;
    }

    .form-group .toggle-password {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        cursor: pointer;
    }

    .custom-login-box button {
        background-color: #474747;
        color: #fff;
        padding: 12px;
        width: 100%;
        border: none;
        border-radius: 30px;
        font-weight: 600;
        transition: background 0.3s ease;
    }

    .custom-login-box button:hover {
        background-color: #333;
    }

    .custom-login-footer {
        margin-top: 10px;
        display: flex;
        justify-content: space-between;
        font-size: 14px;
    }

    .custom-login-footer a {
        color: #474747;
        text-decoration: none;
    }

    .custom-login-footer a:hover {
        text-decoration: underline;
        color: #F15929;
    }
</style>

<section class="custom-login-wrapper">
    <div class="custom-login-box">
        <h2>Set New Password</h2>
        <p>Secure your account by setting a new password.</p>

        @if ($errors->has('email'))
            <div class="alert alert-danger" role="alert">
                {{ $errors->first('email') }}
            </div>
        @endif

        <form action="{{ route('customer.reset.password.post') }}" method="post" id="ajax_formDS">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <input type="email" name="email" placeholder="Enter your verification email" required>
            </div>

            <div class="form-group">
                <input type="password" id="password" name="password" placeholder="Enter your new password" required>
                <i class="fa fa-eye toggle-password" toggle="#password"></i>
                @if ($errors->has('password'))
                    <small class="text-danger">{{ $errors->first('password') }}</small>
                @endif
            </div>

            <div class="form-group">
                <input type="password" id="password-confirm" name="password_confirmation" placeholder="Confirm your new password" required>
                <i class="fa fa-eye toggle-password" toggle="#password-confirm"></i>
                @if ($errors->has('password_confirmation'))
                    <small class="text-danger">{{ $errors->first('password_confirmation') }}</small>
                @endif
            </div>

            <button type="submit" id="submit-btn">Set Password</button>
        </form>

        <div class="custom-login-footer mt-3">
            <a href="{{ route('customer.loginPage') }}">Back to Login</a>
            <a href="{{ route('customer.registerPage') }}">Create Account</a>
        </div>
    </div>
</section>

@push('js')
<script>
    document.querySelectorAll('.toggle-password').forEach(function (el) {
        el.addEventListener('click', function () {
            const input = document.querySelector(this.getAttribute('toggle'));
            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    });
</script>
@endpush

@endsection
