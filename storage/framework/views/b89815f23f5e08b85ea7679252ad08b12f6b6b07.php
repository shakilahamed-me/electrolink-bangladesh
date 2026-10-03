<?php $__env->startSection('description', 'Tools Bangladesh'); ?>
<?php $__env->startSection('title', 'Tools Bangladesh'); ?>
<?php $__env->startSection('content'); ?>

    <style>
        .custom-login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 70vh;
            /* background-color: #f9f9f9; */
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

        .form-group label {
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
            color: #333;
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

        .form-group .fa-eye {
            position: absolute;
            right: 14px;
            top: 46px;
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

            text-decoration: none;
            color: #F15929
        }

        .custom-login-footer p {
            color: #444;
            font-size: 14px;
        }


        .custom-login-footer a:hover {
            text-decoration: underline;
            color: #474747;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 46px;
            cursor: pointer;
            color: #999;
        }

        .form-group .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
        }

        .form-group .text-end a {
            font-size: 13px;
            color: #F15929;
            transition: color 0.3s ease;
            text-decoration: none;
        }

        .form-group .text-end a:hover {
            color: #666;
        }
    </style>

    <section class="custom-login-wrapper">
        <div class="custom-login-box">
            <h2>Login to Your Account</h2>
            <p>Welcome back! Please login to continue.</p>

            <form action="<?php echo e(route('customer.loginAction')); ?>" method="post" id="ajax_form">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="userName">Email Address <span class="text-danger">*</span></label>
                    <input type="text" name="userName" placeholder="example@mail.com" required>

                </div>
                <div class="form-group position-relative">
                    <label for="password">Password <span class="text-danger">*</span></label>

                    <div class="d-flex align-items-center justify-content-between position-relative">
                        <input type="password" name="password" id="password" placeholder="Enter your password" required
                            class="w-100">
                        <i class="fa fa-eye toggle-password" id="togglePassword" onclick="togglePassword()"></i>
                    </div>

                    <div class="text-end mt-1">
                        <a href="<?php echo e(route('customer.forgetForm')); ?>" class="small text-decoration-none">Forgot Password?</a>
                    </div>
                </div>
                <button type="submit" id="submit-btn">Login</button>
            </form>


            <div class="custom-login-footer justify-content-center">
                <p class="mb-0">
                    Don't have an account?
                    <a href="<?php echo e(route('customer.registerPage')); ?>" class="ms-1">Create Account</a>
                </p>
            </div>

        </div>
    </section>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePassword');

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            toggleIcon.classList.toggle('fa-eye');
            toggleIcon.classList.toggle('fa-eye-slash');
        }
    </script>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/customers/login.blade.php ENDPATH**/ ?>