<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo e(env('APP_NAME', 'Admin')); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        /* Base Light Mode Variables */
        :root {
            --primary-color: #4F46E5;
            /* Indigo 600 */
            --primary-dark-color: #4338CA;
            /* Indigo 700 */
            --text-color: #333;
            --text-light-color: #666;
            --bg-color: #f8f9fa;
            /* Light Gray */
            --card-bg-color: #ffffff;
            --border-color: #e0e0e0;
            --input-bg-color: #ffffff;
            --focus-border-color: #A78BFA;
            /* Indigo 300 */
            --error-color: #EF4444;
            /* Red 500 */
            --shadow-color: rgba(0, 0, 0, 0.05);
            --shadow-hover-color: rgba(0, 0, 0, 0.1);
            --alert-bg-color: #FEE2E2;
            /* Red 100 */
            --alert-text-color: #B91C1C;
            /* Red 700 */
            --alert-border-color: #FCA5A5;
            /* Red 300 */
        }



        body {
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
           background: linear-gradient(135deg, #C7DB52 0%, #6FAF3A 100%);
            color: var(--text-color);
            transition: background-color 0.3s, color 0.3s;
        }

        .login-container {
            background-color: var(--card-bg-color);
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 10px 25px var(--shadow-color);
            width: 100%;
            max-width: 400px;
            text-align: center;
            transition: box-shadow 0.3s, background-color 0.3s;
        }

        .login-container:hover {
            box-shadow: 0 12px 30px var(--shadow-hover-color);
        }

        .logo {
            margin-bottom: 1.5rem;
        }

        .logo img {
            height: 60px;
            /* Adjust as needed */
            width: auto;
        }

        h2 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            color: var(--text-color);
            font-weight: 600;
        }

        p {
            color: var(--text-light-color);
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-color);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 88%;
            padding: 0.75rem 1rem;
            padding-left: 2.5rem;
            /* Space for icon */
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1rem;
            color: var(--text-color);
            background-color: var(--input-bg-color);
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.3s, color 0.3s;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--focus-border-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
            /* Primary color with transparency */
        }
        .input-wrapper .icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light-color);
            font-size: 1.1rem;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-light-color);
            font-size: 1.1rem;
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            cursor: pointer;
            color: var(--text-color);
            /* Ensure label color changes with mode */
        }

        .checkbox-container input[type="checkbox"] {
            margin-right: 0.5rem;
            cursor: pointer;
        }

        .forgot-password {
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot-password:hover {
            color: var(--primary-dark-color);
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, #4F46E5, #22C55E);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
            display: flex;
            justify-content: center;
            align-items: center;
        }
 

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 25px rgba(79,70,229,0.4);
        }

        .btn-submit:hover {
            background-color: var(--primary-dark-color);
            transform: translateY(-1px);
        }

        .btn-submit:disabled {
            background-color: #a0a0a0;
            cursor: not-allowed;
            transform: none;
        }

        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid #fff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            margin-left: 0.5rem;
            display: none;
            /* Hidden by default */
        }

        .btn-submit.loading .spinner {
            display: inline-block;
        }

        .btn-submit.loading .btn-text {
            visibility: hidden;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .error-message {
            color: var(--error-color);
            font-size: 0.85rem;
            margin-top: 0.5rem;
            text-align: left;
        }

        .alert {
            background-color: var(--alert-bg-color);
            color: var(--alert-text-color);
            border-radius: 6px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            text-align: left;
            border: 1px solid var(--alert-border-color);
            transition: background-color 0.3s, color 0.3s, border-color 0.3s;
        }

        .alert ul {
            margin: 0;
            padding: 0;
            list-style-type: none;
        }

        .alert li {
            margin-bottom: 0.25rem;
        }

        .alert li:last-child {
            margin-bottom: 0;
        }

              /* Utility class to hide elements */
        .d-none {
            display: none !important;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="logo">
            <img src="<?php echo e(asset($siteInfo->logo)); ?>" alt="Login Logo">
        </div>
        <h2>Welcome to <?php echo e(env('APP_NAME', 'Admin')); ?>!</h2>
        <p>Please sign-in to your account and start the adventure</p>

        <?php if($errors->any()): ?>
            <div class="alert">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.loginAction')); ?>" id="ajax_form" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="login-email">Email/Username</label>
                <div class="input-wrapper">
                    <span class="icon" data-feather="user"></span>
                    <input type="text" id="login-email" name="userName" placeholder="Username or email"
                        value="<?php echo e(old('userName', request()->userName)); ?>" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <div class="options-row" style="margin-bottom: 0.5rem;">
                    <label for="login-password">Password</label>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>
                <div class="input-wrapper">
                    <span class="icon" data-feather="lock"></span>
                    <input type="password" id="login-password" name="password" placeholder="Password" required>
                    <span class="password-toggle" data-target="login-password">
                        <i data-feather="eye"></i>
                    </span>
                </div>
            </div>
            <div class="options-row">
                <div class="checkbox-container">
                    <input type="checkbox" id="remember-me" name="remember">
                    <label for="remember-me">Remember me</label>
                </div>
            </div>
            <button type="submit" class="btn-submit">
                <span class="btn-text">Sign In</span>
                <span class="spinner"></span>
            </button>
        </form>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Feather Icons
            feather.replace();

            // Dark/Light mode toggle
            $('#darkModeToggle').on('click', function() {
                const isDark = $('body').hasClass('dark-mode');
                $('body').toggleClass('dark-mode', !isDark);

                // Toggle icons based on new state
                $('.dark-mode-icon').toggleClass('d-none', !isDark);
                $('.light-mode-icon').toggleClass('d-none', isDark);

                // Store preference in localStorage
                localStorage.setItem('darkMode', !isDark);
                feather
            .replace(); // Re-render icons if needed, though not strictly necessary for display:none
            });

            // Check for saved dark mode preference on load
            if (localStorage.getItem('darkMode') === 'true') {
                $('body').addClass('dark-mode');
                $('.dark-mode-icon').addClass('d-none');
                $('.light-mode-icon').removeClass('d-none');
            } else {
                $('body').removeClass('dark-mode'); // Ensure light mode is default if no preference
                $('.dark-mode-icon').removeClass('d-none');
                $('.light-mode-icon').addClass('d-none');
            }
            feather.replace(); // Ensure icons are rendered on initial load


            // Password visibility toggle
            $(document).on('click', '.password-toggle', function() {
                const input = $(this).closest('.input-wrapper').find('input');
                const iconContainer = $(this);
                const icon = iconContainer.find('i'); // Get the actual icon element

                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.replaceWith('<i data-feather="eye-off"></i>');
                } else {
                    input.attr('type', 'password');
                    icon.replaceWith('<i data-feather="eye"></i>');
                }
                feather.replace(); // Re-render the new icon
            });

            // Form submission handler
            $(document).on('submit', 'form#ajax_form', function(e) {
                e.preventDefault();
                var form = $(this);
                var btn = form.find('.btn-submit');

                // Show loading state
                btn.prop('disabled', true).addClass('loading');

                // Clear previous errors
                $('.error-message').remove();
                $('input').removeClass('is-invalid');

                var url = form.attr('action');
                var method = form.attr('method');
                var formData = new FormData(form[0]);

                $.ajax({
                    type: method,
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status) {
                            alert(response
                            .message); // Replace with a more sophisticated toast/notification
                            if (response.redirectUrl) {
                                setTimeout(function() {
                                    window.location.href = response.redirectUrl;
                                }, 1500);
                            } else {
                                setTimeout(function() {
                                    window.location.reload();
                                }, 1500);
                            }

                        } else {
                            if (response.errorMessage) {
                                alert(response.errorMessage);
                            } else if (response.warningMessage) {
                                alert(response.warningMessage);
                            } else {
                                alert(
                                'Login failed. Please check your credentials.'); // Generic error
                            }
                            if (response.redirectUrl) {
                                setTimeout(function() {
                                    window.location.href = response.redirectUrl;
                                }, 1500);
                            }
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                var input = form.find('[name="' + field + '"]');
                                // Special handling for "userName" as it's not a direct input name in many setups
                                if (field === 'userName') {
                                    input = form.find('#login-email');
                                }
                                input.addClass('is-invalid');
                                input.after('<div class="error-message">' + messages
                                    .join('<br>') + '</div>');
                            });
                            alert('Please correct the errors and try again.');
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            alert('Error: ' + xhr.responseJSON.message);
                        } else {
                            alert('An unexpected error occurred. Please try again.');
                        }
                    },
                    complete: function() {
                        // Reset button state
                        btn.prop('disabled', false).removeClass('loading');
                    }
                });
            });
        });
    </script>
</body>

</html>
<?php /**PATH /home/uniqtahg/public_html/resources/views/admins/login.blade.php ENDPATH**/ ?>