<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Register - <?php echo e(config('app.name', 'Modern Portal')); ?></title>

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

        /* Animated Background Elements */
        .bg-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .bg-shapes::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(circle at 25% 25%, rgba(24, 99, 220, 0.03) 0%, transparent 25%),
                radial-gradient(circle at 75% 75%, rgba(247, 137, 48, 0.02) 0%, transparent 25%);
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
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

        /* Ultra-Modern Glassmorphism Card */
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
            max-width: 500px;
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

        /* Clean AAR Header */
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

        /* AAR Logo Design */
        .aar-logo {
            width: 100px;
            height: 100px;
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

        .aar-logo-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.1));
        }

        /* Clean Typography */
        .auth-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0 0 0.5rem;
            letter-spacing: 1px;
            color: var(--aar-white);
        }

        .auth-header p {
            font-size: 0.9rem;
            font-weight: 400;
            margin: 0;
            opacity: 0.9;
        }

        /* Streamlined Form Body */
        .auth-body {
            padding: 1.5rem 2rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .form-group {
            margin-bottom: 1rem;
            position: relative;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-label {
            font-weight: 700;
            color: var(--aar-dark-blue);
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-label i {
            color: var(--aar-primary-blue);
            font-size: 1rem;
        }

        /* Advanced Input Design */
        .form-control {
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            width: 100%;
            background: linear-gradient(145deg, #FFFFFF 0%, #F8FAFC 100%);
            color: var(--aar-dark-blue);
            font-family: 'Poppins', sans-serif;
            box-shadow:
                0 4px 20px rgba(0, 0, 0, 0.05),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            position: relative;
        }

        .form-control:focus {
            outline: none;
            transform: translateY(-2px);
            background: #FFFFFF;
            box-shadow:
                0 8px 30px rgba(24, 99, 220, 0.15),
                0 0 0 4px rgba(24, 99, 220, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 1);
            border-color: var(--aar-primary-blue);
        }

        .form-control:hover {
            transform: translateY(-1px);
            box-shadow:
                0 6px 25px rgba(0, 0, 0, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .form-control::placeholder {
            color: var(--aar-gray);
            font-weight: 400;
            font-style: italic;
        }

        /* Select Styling */
        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        /* Stunning CTA Button */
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

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--aar-orange) 0%, var(--aar-gold) 100%);
            opacity: 0;
            transition: opacity 0.4s;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow:
                0 15px 40px rgba(24, 99, 220, 0.4),
                0 5px 20px rgba(247, 137, 48, 0.3);
        }

        .btn-primary:hover::before {
            opacity: 1;
        }

        .btn-primary span {
            position: relative;
            z-index: 2;
        }

        .btn-primary:active {
            transform: translateY(-1px);
        }

        /* Premium Footer */
        .auth-footer {
            padding: 1.5rem 2rem;
            background: linear-gradient(145deg, rgba(248, 250, 252, 0.9) 0%, rgba(232, 244, 253, 0.8) 100%);
            backdrop-filter: blur(10px);
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            font-size: 0.9rem;
            color: var(--aar-gray);
        }

        .auth-footer a {
            color: var(--aar-primary-blue);
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
        }

        .auth-footer a:hover {
            color: var(--aar-orange);
        }

        /* Premium Alerts */
        .alert {
            border-radius: 16px;
            border: none;
            padding: 1rem 1.2rem;
            margin-bottom: 1.2rem;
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

        .alert ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .alert li {
            margin-bottom: 0.3rem;
        }

        .alert li:last-child {
            margin-bottom: 0;
        }

        /* Advanced Password Toggle */
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--aar-gray);
            cursor: pointer;
            padding: 0.5rem;
            font-size: 1.1rem;
            transition: all 0.3s;
            border-radius: 8px;
        }

        .password-toggle:hover {
            color: var(--aar-primary-blue);
            background: rgba(24, 99, 220, 0.1);
        }

        .input-group {
            position: relative;
        }

        /* Advanced Loading Animation */
        .loading-spinner {
            display: none;
            width: 1.2rem;
            height: 1.2rem;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--aar-white);
            animation: spin 1s linear infinite;
            margin-left: 0.7rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-primary.loading {
            pointer-events: none;
            opacity: 0.8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary.loading .loading-spinner {
            display: inline-block;
        }

        /* Trust Badge Enhancement */
        .aar-trust-badge {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 250, 252, 0.8) 100%);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            padding: 0.8rem;
            font-size: 0.8rem;
            color: var(--aar-gray);
            text-align: center;
            margin-top: 1rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .aar-trust-badge i {
            color: var(--aar-primary-blue);
            margin-right: 0.4rem;
            font-size: 1rem;
        }

        /* Responsive Excellence */
        @media (max-width: 480px) {
            .auth-container {
                padding: 1rem;
            }

            .auth-card {
                border-radius: 20px;
                max-width: 100%;
            }

            .auth-header {
                padding: 1.2rem 1.5rem 1rem;
            }

            .auth-body {
                padding: 1.2rem 1.5rem;
            }

            .auth-header h1 {
                font-size: 1.4rem;
            }

            .aar-logo {
                width: 85px;
                height: 85px;
            }

            .aar-logo-img {
                width: 65px;
                height: 65px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0.8rem;
            }
        }

        /* Advanced Focus Management */
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        a:focus-visible {
            outline: 3px solid var(--aar-orange);
            outline-offset: 3px;
            border-radius: 8px;
        }

        /* Premium Hover Effects */
        .auth-card:hover {
            box-shadow:
                0 35px 60px -12px var(--aar-shadow),
                0 0 0 1px rgba(255, 255, 255, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Premium Animated Background -->
    <div class="bg-shapes"></div>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="aar-logo">
                    <img src="https://aar-insurance.com/media/2023/08/AAR-Website-Logo-200x200px-e1728368870111.png"
                         alt="AAR Insurance"
                         class="aar-logo-img">
                </div>
                <h1>JOIN AAR PORTAL</h1>
                <p>Create your provider account to get started</p>
            </div>

            <div class="auth-body">
                <!-- Session Status -->
                <?php if(session('status')): ?>
                    <div class="alert alert-success">
                        <?php echo e(session('status')); ?>

                    </div>
                <?php endif; ?>

                <!-- Validation Errors -->
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><i class="fas fa-exclamation-circle me-2"></i><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('register')); ?>" id="registerForm">
                    <?php echo csrf_field(); ?>

                    <!-- Provider Name -->
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fas fa-building"></i>Provider Name
                        </label>
                        <input id="name"
                               class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               type="text"
                               name="name"
                               value="<?php echo e(old('name')); ?>"
                               required
                               autofocus
                               autocomplete="organization"
                               placeholder="Enter provider organization name">
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Provider Details Row -->
                    <div class="form-row">
                        <!-- Provider Code -->
                        <div class="form-group">
                            <label for="pcode" class="form-label">
                                <i class="fas fa-code"></i>Provider Code
                            </label>
                            <input id="pcode"
                                   class="form-control <?php $__errorArgs = ['pcode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   type="text"
                                   name="pcode"
                                   value="<?php echo e(old('pcode')); ?>"
                                   required
                                   placeholder="Provider code">
                            <?php $__errorArgs = ['pcode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Provider Type -->
                        <div class="form-group">
                            <label for="ptype" class="form-label">
                                <i class="fas fa-tag"></i>Provider Type
                            </label>
                            <select id="ptype"
                                    class="form-control <?php $__errorArgs = ['ptype'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    name="ptype"
                                    required>
                                <option value="">Select Type</option>
                                <option value="Insurance" <?php echo e(old('ptype') == 'Insurance' ? 'selected' : ''); ?>>Insurance</option>
                                <option value="Healthcare" <?php echo e(old('ptype') == 'Healthcare' ? 'selected' : ''); ?>>Healthcare</option>
                                <option value="Medical" <?php echo e(old('ptype') == 'Medical' ? 'selected' : ''); ?>>Medical</option>
                                <option value="Hospital" <?php echo e(old('ptype') == 'Hospital' ? 'selected' : ''); ?>>Hospital</option>
                                <option value="Pharmacy" <?php echo e(old('ptype') == 'Pharmacy' ? 'selected' : ''); ?>>Pharmacy</option>
                                <option value="Laboratory" <?php echo e(old('ptype') == 'Laboratory' ? 'selected' : ''); ?>>Laboratory</option>
                                <option value="Other" <?php echo e(old('ptype') == 'Other' ? 'selected' : ''); ?>>Other</option>
                            </select>
                            <?php $__errorArgs = ['ptype'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i>Email Address
                        </label>
                        <input id="email"
                               class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               type="email"
                               name="email"
                               value="<?php echo e(old('email')); ?>"
                               required
                               autocomplete="username"
                               placeholder="Enter your email address">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Password Row -->
                    <div class="form-row">
                        <!-- Password -->
                        <div class="form-group">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock"></i>Password
                            </label>
                            <div class="input-group">
                                <input id="password"
                                       class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       type="password"
                                       name="password"
                                       required
                                       autocomplete="new-password"
                                       placeholder="Create password">
                                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                    <i class="fas fa-eye" id="passwordIcon"></i>
                                </button>
                            </div>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">
                                <i class="fas fa-lock"></i>Confirm
                            </label>
                            <div class="input-group">
                                <input id="password_confirmation"
                                       class="form-control"
                                       type="password"
                                       name="password_confirmation"
                                       required
                                       autocomplete="new-password"
                                       placeholder="Confirm password">
                                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                                    <i class="fas fa-eye" id="passwordConfirmationIcon"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group mb-0" style="margin-top: 1.5rem;">
                        <button type="submit" class="btn-primary" id="registerButton">
                            <span id="registerText">
                                <i class="fas fa-user-plus"></i> Create Account
                            </span>
                            <span class="loading-spinner" id="registerSpinner"></span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="auth-footer">
                <p class="mb-0">
                    Already have an account?
                    <a href="<?php echo e(route('login')); ?>">
                        Sign in here
                    </a>
                </p>

                <div class="aar-trust-badge">
                    <i class="fas fa-shield-alt"></i> Secured by AAR Insurance
                    <i class="fas fa-lock ms-2"></i> SSL Protected
                    <i class="fas fa-check-circle ms-2"></i> Trusted Platform
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Password toggle functionality
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const passwordIcon = document.getElementById(fieldId + 'Icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                passwordIcon.className = 'fas fa-eye';
            }
        }

        // Form submission with loading state
        document.getElementById('registerForm').addEventListener('submit', function() {
            const button = document.getElementById('registerButton');
            const text = document.getElementById('registerText');
            const spinner = document.getElementById('registerSpinner');

            button.disabled = true;
            text.style.display = 'none';
            spinner.style.display = 'inline-block';
        });

        // Auto-focus name input if it's empty
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('name');
            if (nameInput && !nameInput.value) {
                nameInput.focus();
            }
        });

        // Add loading animation on page links
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                if (this.href && !this.href.includes('#')) {
                    document.body.style.cursor = 'wait';
                }
            });
        });

        // Form validation enhancement
        const inputs = document.querySelectorAll('input[required], select[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });

            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) {
                    this.classList.remove('is-invalid');
                }
            });
        });

        // Email validation
        document.getElementById('email').addEventListener('blur', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value && !emailRegex.test(this.value)) {
                this.classList.add('is-invalid');
            }
        });

        // Password matching validation
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmation = this.value;

            if (confirmation && password !== confirmation) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    </script>
</body>
</html><?php /**PATH C:\MODERNIZED_PROJECT\resources\views/auth/register.blade.php ENDPATH**/ ?>