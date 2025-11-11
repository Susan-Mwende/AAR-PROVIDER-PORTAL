<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AAR Insurance - Security Verification</title>
    <style>
        /* AAR Insurance Email Template - Modern & Professional */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 16px;
            overflow: hidden;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        /* Header with AAR Branding */
        .email-header {
            background: linear-gradient(135deg, #1863DC 0%, #2575FC 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        .email-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #F78930 0%, #FFB547 100%);
        }

        .logo-container {
            margin-bottom: 20px;
        }

        .logo {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            width: 80px;
            height: 80px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .logo-text {
            font-size: 24px;
            font-weight: bold;
            color: #1863DC;
        }

        .header-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .header-subtitle {
            font-size: 16px;
            opacity: 0.9;
            font-weight: 400;
        }

        /* Main Content */
        .email-body {
            padding: 40px 30px;
            background: #ffffff;
        }

        .greeting {
            font-size: 24px;
            font-weight: 600;
            color: #1863DC;
            margin-bottom: 20px;
        }

        .message-text {
            font-size: 16px;
            color: #555555;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        /* Verification Code Section */
        .code-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px solid #1863DC;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
            position: relative;
        }

        .code-section::before {
            content: '🔐';
            font-size: 24px;
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 0 10px;
        }

        .code-label {
            font-size: 14px;
            font-weight: 600;
            color: #666666;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .verification-code {
            font-size: 36px;
            font-weight: 800;
            color: #1863DC;
            letter-spacing: 4px;
            margin: 15px 0;
            padding: 15px 25px;
            background: white;
            border-radius: 12px;
            border: 2px solid #1863DC;
            display: inline-block;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .code-expiry {
            font-size: 14px;
            color: #F78930;
            font-weight: 600;
            margin-top: 15px;
        }

        /* Action Button */
        .button-container {
            text-align: center;
            margin: 40px 0;
        }

        .verify-button {
            display: inline-block;
            background: linear-gradient(135deg, #1863DC 0%, #2575FC 100%);
            color: white;
            text-decoration: none;
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 8px 25px rgba(24, 99, 220, 0.3);
            transition: all 0.3s ease;
            border: none;
        }

        .verify-button:hover {
            background: linear-gradient(135deg, #0d4bb8 0%, #1863DC 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(24, 99, 220, 0.4);
        }

        /* Security Notice */
        .security-notice {
            background: linear-gradient(135deg, rgba(247, 137, 48, 0.1) 0%, rgba(255, 181, 71, 0.1) 100%);
            border-left: 4px solid #F78930;
            padding: 20px;
            margin: 30px 0;
            border-radius: 8px;
        }

        .security-notice-title {
            font-weight: 600;
            color: #F78930;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .security-notice-text {
            font-size: 14px;
            color: #666666;
            line-height: 1.6;
        }

        /* Footer */
        .email-footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }

        .footer-links {
            margin-bottom: 20px;
        }

        .footer-link {
            color: #1863DC;
            text-decoration: none;
            margin: 0 15px;
            font-size: 14px;
            font-weight: 500;
        }

        .footer-link:hover {
            text-decoration: underline;
        }

        .company-info {
            font-size: 12px;
            color: #999999;
            line-height: 1.5;
        }

        .copyright {
            margin-top: 15px;
            font-size: 11px;
            color: #aaaaaa;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .email-container {
                margin: 10px;
                border-radius: 12px;
            }

            .email-header,
            .email-body,
            .email-footer {
                padding: 25px 20px;
            }

            .header-title {
                font-size: 24px;
            }

            .verification-code {
                font-size: 28px;
                letter-spacing: 2px;
                padding: 12px 20px;
            }

            .verify-button {
                padding: 15px 30px;
                font-size: 14px;
            }
        }

        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            .email-container {
                background-color: #1a1a1a;
            }

            .email-body {
                background: #1a1a1a;
                color: #ffffff;
            }

            .message-text {
                color: #cccccc;
            }

            .code-section {
                background: linear-gradient(135deg, #2a2a2a 0%, #3a3a3a 100%);
                border-color: #1863DC;
            }

            .verification-code {
                background: #2a2a2a;
                color: #1863DC;
            }

            .email-footer {
                background: #2a2a2a;
                border-top-color: #444444;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <div class="logo-container">
                <div class="logo">
                    <span class="logo-text">AAR</span>
                </div>
            </div>
            <h1 class="header-title">Security Verification</h1>
            <p class="header-subtitle">Your account security is our priority</p>
        </div>

        <!-- Main Content -->
        <div class="email-body">
            <h2 class="greeting">Hello <?php echo e($user->name ?? 'Valued Customer'); ?>!</h2>

            <p class="message-text">
                We received a login attempt for your AAR Insurance Portal account. To complete the sign-in process, please use the verification code below.
            </p>

            <!-- Verification Code Section -->
            <div class="code-section">
                <div class="code-label">Your Verification Code</div>
                <div class="verification-code"><?php echo e($code); ?></div>
                <div class="code-expiry">⏰ This code expires in 10 minutes</div>
            </div>

            <!-- Action Button -->
            <div class="button-container">
                <a href="<?php echo e($url); ?>" class="verify-button">
                    🔓 Verify & Continue
                </a>
            </div>

            <!-- Security Notice -->
            <div class="security-notice">
                <div class="security-notice-title">🛡️ Security Notice</div>
                <div class="security-notice-text">
                    If you did not attempt to log in to your account, please ignore this email and consider changing your password. This verification code will expire automatically.
                </div>
            </div>

            <p class="message-text">
                For your security, never share this code with anyone. AAR Insurance staff will never ask for your verification codes.
            </p>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <div class="footer-links">
                <a href="#" class="footer-link">Help Center</a>
                <a href="#" class="footer-link">Contact Support</a>
                <a href="#" class="footer-link">Privacy Policy</a>
            </div>

            <div class="company-info">
                <strong>AAR Insurance</strong><br>
                Protecting what matters most to you<br>
                Email: support@aar-insurance.com | Phone: +254 700 000 000
            </div>

            <div class="copyright">
                © <?php echo e(date('Y')); ?> AAR Insurance. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\MODERNIZED_PROJECT\resources\views/emails/two-factor-code.blade.php ENDPATH**/ ?>