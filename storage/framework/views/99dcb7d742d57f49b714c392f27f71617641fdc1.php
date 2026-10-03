<?php $__env->startSection('description', 'Tools Bangladesh'); ?>
<?php $__env->startSection('title', 'Tools'); ?>
<?php $__env->startSection('content'); ?>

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
        <h2>Forgot Password?</h2>
        <p>Enter your email address to receive a password reset link.</p>

        <?php if($errors->has('email')): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo e($errors->first('email')); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('customer.forget')); ?>" method="post" id="ajax_formDS">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label for="email">Email Address <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" placeholder="Enter your verification email" required>
            </div>

            <button type="submit" id="submit-btn">Send Reset Link</button>
        </form>

        <div class="custom-login-footer mt-3">
            <a href="<?php echo e(route('customer.loginPage')); ?>">Back to Login</a>
            <a href="<?php echo e(route('customer.registerPage')); ?>">Create Account</a>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/customers/forget_form.blade.php ENDPATH**/ ?>