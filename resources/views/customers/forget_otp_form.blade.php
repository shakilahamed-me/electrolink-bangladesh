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
        <h2>OTP Verification</h2>
        <p>Please enter the OTP sent to your email to verify your identity.</p>

        @if ($errors->has('otp'))
            <div class="alert alert-danger" role="alert">
                {{ $errors->first('otp') }}
            </div>
        @endif

        <form action="{{ route('customer.reset.password.otp') }}" method="post" id="ajax_formDS">
            @csrf

            <div class="form-group">
                <input type="text" name="otp" placeholder="Enter your OTP" required>
            </div>

            <button type="submit" id="submit-btn">Submit</button>
        </form>

        <div class="custom-login-footer mt-3">
            <a href="{{ route('customer.loginPage') }}">Back to Login</a>
            <a href="{{ route('customer.registerPage') }}">Create Account</a>
        </div>
    </div>
</section>

@endsection
