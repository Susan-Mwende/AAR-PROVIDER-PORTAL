<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Two-Factor Verification - <?php echo e(config('app.name', 'AAR PORTAL')); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>

    <style>
        /* Ultra-Modern AAR Insurance Design System */
        :root {
            --aar-primary-blue: #1863DC;
            --aar-deep-blue: #0D4BB8;
            --aar-electric-blue: #2575FC;
            --aar-orange: #F78930;
            --aar-gold: #FFB547;
            --aar-white: #FFFFFF;
            --aar-black: #000000;
            --aar-dark-blue: #0A1628;
            --aar-light-blue: #E8F4FD;
            --aar-gray: #6C757D;
            --aar-light-gray: #F8FAFC;
            --aar-border: #E2E8F0;
            --aar-success: #10B981;
            --aar-danger: #EF4444;
            --aar-shadow: rgba(24, 99, 220, 0.15);
            --aar-glow: rgba(247, 137, 48, 0.4);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background: radial-gradient(circle at 20% 80%, rgba(24, 99, 220, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(247, 137, 48, 0.08) 0%, transparent 50%),
                        linear-gradient(135deg, #F8FAFC 0%, #E8F4FD 100%);
            min-height: 100vh;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
            z-index: 1;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            box-shadow:
                0 25px 50px -12px var(--aar-shadow),
                0 0 0 1px rgba(255, 255, 255, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
            position: relative;
            animation: cardAppear 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes cardAppear {
            0% {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .auth-header {
            background: linear-gradient(135deg, var(--aar-primary-blue) 0%, var(--aar-electric-blue) 100%);
            padding: 1.5rem 2rem 1.2rem;
            text-align: center;
            color: var(--aar-white);
            position: relative;
        }

        .auth-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--aar-orange) 0%, var(--aar-gold) 100%);
        }

        .aar-logo {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            position: relative;
            backdrop-filter: blur(10px);
            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .aar-logo i {
            font-size: 2.5rem;
            color: var(--aar-primary-blue);
        }

        .auth-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0 0 0.5rem;
            letter-spacing: 1px;
            color: var(--aar-white);
        }

        .auth-header p {
            font-size: 0.95rem;
            font-weight: 400;
            margin: 0;
            opacity: 0.9;
        }

        .auth-body {
            padding: 1.5rem 2rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .form-group {
            margin-bottom: 1.2rem;
            position: relative;
        }

        .form-label {
            font-weight: 700;
            color: var(--aar-dark-blue);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-label i {
            color: var(--aar-primary-blue);
            font-size: 1.1rem;
        }

        .form-control {
            border: 2px solid #ced4da;
            border-radius: 8px;
            padding: 0.8rem 1rem;
            font-size: 1.2rem;
            font-weight: 500;
            width: 100%;
            background: #FFFFFF;
            color: #333;
            font-family: 'Poppins', sans-serif;
            text-align: center;
            letter-spacing: 2px;
            outline: none;
            box-sizing: border-box;
            user-select: text;
            pointer-events: auto;
        }

        .form-control:focus {
            outline: none;
            background: #FFFFFF;
            border-color: #1863DC;
            box-shadow: 0 0 5px rgba(24, 99, 220, 0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--aar-primary-blue) 0%, var(--aar-electric-blue) 100%);
            border: none;
            border-radius: 12px;
            padding: 0.9rem 2rem;
            font-weight: 700;
            font-size: 1rem;
            width: 100%;
            color: var(--aar-white);
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Poppins', sans-serif;
            position: relative;
            overflow: hidden;
            box-shadow:
                0 8px 30px rgba(24, 99, 220, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow:
                0 15px 40px rgba(24, 99, 220, 0.4),
                0 5px 20px rgba(247, 137, 48, 0.3);
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--aar-gray);
            border-radius: 12px;
            padding: 0.8rem 2rem;
            font-weight: 600;
            font-size: 0.9rem;
            width: 100%;
            color: var(--aar-gray);
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
        }

        .btn-secondary:hover {
            border-color: var(--aar-primary-blue);
            color: var(--aar-primary-blue);
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 16px;
            border: none;
            padding: 1.2rem 1.5rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
            color: var(--aar-danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
            color: var(--aar-success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .verification-info {
            background: linear-gradient(135deg, rgba(24, 99, 220, 0.1) 0%, rgba(24, 99, 220, 0.05) 100%);
            border: 1px solid rgba(24, 99, 220, 0.2);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            color: var(--aar-primary-blue);
            font-size: 0.9rem;
            text-align: center;
        }

        .verification-info i {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            display: block;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="aar-logo">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h1>Two-Factor Verification</h1>
                <p>Enter the verification code sent to your email</p>
            </div>

            <div class="auth-body">
                <!-- Session Status -->
                <?php if(session('message')): ?>
                    <div class="alert alert-success">
                        <?php echo e(session('message')); ?>

                    </div>
                <?php endif; ?>

                <!-- Validation Errors -->
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($error); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                <div class="verification-info">
                    <i class="fas fa-envelope"></i>
                    We've sent a 6-digit verification code to your registered email address.
                    Please check your inbox and enter the code below.
                </div>

                <form method="POST" action="<?php echo e(route('verify.store')); ?>">
                    <?php echo csrf_field(); ?>

                    <!-- Verification Code -->
                    <div class="form-group">
                        <label for="two_factor_code" class="form-label">
                            <i class="fas fa-key"></i>Verification Code
                        </label>
                        <input id="two_factor_code"
                               class="form-control"
                               type="text"
                               name="two_factor_code"
                               required
                               autofocus
                               placeholder="000000"
                               maxlength="6"
                               pattern="[0-9]{6}">
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group mb-0">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-check"></i> Verify Code
                        </button>
                    </div>
                </form>

                <!-- Resend Code -->
                <form method="POST" action="<?php echo e(route('verify.resend')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn-secondary">
                        <i class="fas fa-redo"></i> Resend Code
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Auto-focus verification code input
        document.addEventListener('DOMContentLoaded', function() {
            const codeInput = document.getElementById('two_factor_code');
            if (codeInput) {
                codeInput.focus();
            }
        });

        // Only allow numbers in the verification code input
        const codeField = document.getElementById('two_factor_code');
        if (codeField) {
            codeField.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            // Add click event to ensure focus
            codeField.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.focus();
                this.select();
            });

            // Debug: log when input receives focus
            codeField.addEventListener('focus', function() {
                console.log('Input field focused');
            });

            // Debug: log keypress events
            codeField.addEventListener('keypress', function(e) {
                console.log('Key pressed:', e.key);
            });
        }
    </script>
</body>
</html><?php /**PATH C:\MODERNIZED_PROJECT\resources\views/auth/twoFactor.blade.php ENDPATH**/ ?>