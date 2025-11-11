<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page Not Found - <?php echo e(config('app.name', 'AAR Portal')); ?></title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--aar-light-blue) 0%, var(--aar-light-gray) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-container {
            text-align: center;
            padding: 2rem;
            max-width: 600px;
        }

        .error-code {
            font-size: 6rem;
            font-weight: bold;
            color: var(--aar-primary-blue);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .error-title {
            font-size: 2rem;
            color: var(--aar-dark-blue);
            margin-bottom: 1rem;
        }

        .error-message {
            font-size: 1.2rem;
            color: var(--aar-gray);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .error-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--aar-primary-blue) 0%, var(--aar-electric-blue) 100%);
            color: var(--aar-white);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(24, 99, 220, 0.3);
        }

        .btn-secondary {
            background: var(--aar-white);
            color: var(--aar-primary-blue);
            border: 2px solid var(--aar-primary-blue);
        }

        .btn-secondary:hover {
            background: var(--aar-primary-blue);
            color: var(--aar-white);
        }

        .error-icon {
            font-size: 4rem;
            color: var(--aar-orange);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>

        <div class="error-code">404</div>

        <h1 class="error-title">Page Not Found</h1>

        <p class="error-message">
            Sorry, the page you are looking for doesn't exist or has been moved.
            Please check the URL or navigate back to the main areas of the portal.
        </p>

        <div class="error-actions">
            <a href="<?php echo e(url('/')); ?>" class="btn btn-primary">
                <i class="fas fa-home"></i>
                Go Home
            </a>

            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Go Back
            </a>
        </div>
    </div>
</body>
</html><?php /**PATH /media/chris/New Volume1/New folder (2)/MODERNIZED_PROJECT/resources/views/errors/404.blade.php ENDPATH**/ ?>