@extends('website.layouts.master')
@section('description', 'Tools Banbladesh')
@section('title', 'Tools Banbladesh')
@section('content')

<style>
.custom-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px 30px;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.form-header h3 {
    font-weight: 700;
    color: #000;
}

.form-header p {
    color: #666;
    margin-top: 5px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: #333;
}

.form-group input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    background: #f9f9f9;
    font-size: 14px;
    outline: none;
    transition: all 0.3s ease-in-out;
}

.form-group input:focus {
    border-color: #000;
    background: #fff;
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 70%;
    transform: translateY(-50%);
    color: #999;
    cursor: pointer;
}

.form-check-group {
    display: flex;
    align-items: center;
    font-size: 14px;
    margin-bottom: 20px;
}

.form-check-group input[type="checkbox"] {
    margin-right: 8px;
    transform: scale(1.2);
}

.form-check-group a {
    color: #000;
    text-decoration: underline;
}

.form-btn button {
    width: 100%;
    padding: 12px 0;
    background-color: #000;
    color: #fff;
    font-weight: bold;
    border: none;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.form-btn button:hover {
    background-color: #222;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}
</style>

<section class="customer_registration py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="custom-card">
                    <div class="form-header text-center mb-4">
                        <h3>Welcome to Unique Prime Engineering Solutions</h3>
                        <p>Customer Registration</p>
                    </div>

                    <form action="{{ route('customer.registered') }}" method="POST" id="ajax_form">
                        @csrf

                        <div class="form-group">
                            <label>Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" placeholder="Enter full name" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label>Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" placeholder="Enter email address" required>
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label>Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" placeholder="Enter phone number" required>
                            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group position-relative">
                            <label>Password <span class="text-danger">*</span></label>
                            <input type="password" id="password" name="password" placeholder="Enter password" required>
                            <i class="fa fa-eye toggle-password" onclick="togglePassword(this, 'password')"></i>
                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group position-relative">
                            <label>Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm password" required>
                            <i class="fa fa-eye toggle-password" onclick="togglePassword(this, 'password_confirmation')"></i>
                            @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-check-group">
                            <input type="checkbox" id="terms" required>
                            <label for="terms">I agree with the <a href="{{route('terms-conditions')}}">terms & conditions</a></label>
                        </div>

                        <div class="form-btn">
                            <button type="submit" id="submit-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="text-center">
    <p class="mb-0">Already have an account? <a href="{{ route('customer.loginPage') }}"
            class="text-decoration-underline" style="color: #ff6b00">Login</a></p>
</div>
@endsection


@push('js')
<script>
    function togglePassword(el, targetId) {
        const input = document.getElementById(targetId);
        if (input.type === "password") {
            input.type = "text";
            el.classList.remove("fa-eye");
            el.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            el.classList.remove("fa-eye-slash");
            el.classList.add("fa-eye");
        }
    }
</script>
@endpush

