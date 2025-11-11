<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Verify Email - <?php echo e(config('app.name', 'Modern Portal')); ?></title>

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
            --aar-warning: #F59E0B;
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
                        radial-gradient(circle at 80% 20%, rgba(247, 137, 48, 0.1) 0%, transparent 50%),
                        linear-gradient(135deg, #f8fafc 0%, #e8f4fd 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Premium Background Shapes */
        .bg-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }

        .bg-shapes::before,
        .bg-shapes::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: float 20s ease-in-out infinite;
        }

        .bg-shapes::before {
            width: 600px;
            height: 600px;
            background: linear-gradient(135deg, var(--aar-primary-blue), var(--aar-electric-blue));
            top: -200px;
            left: -200px;
        }

        .bg-shapes::after {
            width: 500px;
            height: 500px;
            background: linear-gradient(135deg, var(--aar-orange), var(--aar-gold));
            bottom: -150px;
            right: -150px;
            animation-delay: -10s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(50px, -50px) rotate(120deg); }
            66% { transform: translate(-50px, 50px) rotate(240deg); }
        }

        /* Main Container */
        .auth-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 500px;
            padding: 2rem;
        }

        /* Premium Card Design */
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
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0 0 0.5rem;
            letter-spacing: 1px;
            color: var(--aar-white);
        }

        .auth-header p {
            font-size: 1rem;
            font-weight: 400;
            margin: 0;
            opacity: 0.9;
        }

        /* Streamlined Form Body */
        .auth-body {
            padding: 2rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        /* Verification Icon */
        .verification-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--aar-warning) 0%, var(--aar-gold) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
            animation: pulse 2s ease-in-out infinite;
        }

        .verification-icon i {
            font-size: 2.5rem;
            color: var(--aar-white);
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 12px 35px rgba(245, 158, 11, 0.4);
            }
        }

        /* Message Text */
        .verification-message {
            text-align: center;
            color: var(--aar-dark-blue);
            margin-bottom: 1.5rem;
        }

        .verification-message h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 0.75rem;
            color: var(--aar-dark-blue);
        }

        .verification-message p {
            font-size: 1rem;
            line-height: 1.6;
            margin: 0;
            color: var(--aar-gray);
        }

        /* Premium Button */
        .btn-primary {
            width: 100%;
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, var(--aar-primary-blue) 0%, var(--aar-electric-blue) 100%);
            color: var(--aar-white);
            border: none;
            border-radius: 16px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow:
                0 8px 20px rgba(24, 99, 220, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow:
                0 12px 30px rgba(24, 99, 220, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* Premium Alerts */
        .alert {
            border-radius: 16px;
            border: none;
            padding: 1.2rem 1.5rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
            color: var(--aar-success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        /* Footer */
        .auth-footer {
            padding: 1.5rem 2rem;
            background: rgba(248, 250, 252, 0.9);
            backdrop-filter: blur(10px);
            text-align: center;
            border-top: 1px solid var(--aar-border);
        }

        .auth-footer p {
            margin: 0 0 1rem;
            color: var(--aar-gray);
            font-size: 0.95rem;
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

        .aar-trust-badge {
            font-size: 0.85rem;
            color: var(--aar-gray);
            padding: 0.75rem 1rem;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 12px;
            display: inline-block;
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
            }

            .auth-header {
                padding: 1.2rem 1.5rem 1rem;
            }

            .auth-body {
                padding: 1.5rem;
            }

            .auth-header h1 {
                font-size: 1.5rem;
            }

            .verification-message h2 {
                font-size: 1.25rem;
            }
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
                <h1>AAR PORTAL</h1>
                <p>Email Verification Required</p>
            </div>

            <div class="auth-body">
                <!-- Verification Icon -->
                <div class="verification-icon">
                    <i class="fas fa-envelope-open-text"></i>
                </div>

                <!-- Verification Message -->
                <div class="verification-message">
                    <h2>Verify Your Email Address</h2>
                    <p>
                        Before proceeding, please check your email for a verification link.
                        If you did not receive the email, click the button below to request another.
                    </p>
                </div>

                <!-- Success Message -->
                <?php if(session('resent')): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        A fresh verification link has been sent to your email address.
                    </div>
                <?php endif; ?>

                <!-- Resend Verification Form -->
                <form method="POST" action="<?php echo e(route('verification.resend')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Resend Verification Email
                    </button>
                </form>
            </div>

            <div class="auth-footer">
                <p>
                    <a href="<?php echo e(route('logout')); ?>"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-1"></i> Sign Out
                    </a>
                </p>

                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                    <?php echo csrf_field(); ?>
                </form>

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
</body>
</html>
<?php /**PATH C:\MODERNIZED_PROJECT\resources\views/auth/verify.blade.php ENDPATH**/ ?>