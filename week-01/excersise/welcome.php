<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 01 - Practical Exercise 2: Welcome Page (Challenge)
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506
 */

// Set timezone to Vietnam (UTC+7)
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Current date & time values
$hour            = (int) date('G'); // 0 - 23
$currentTime     = date('H:i:s');
$currentDate     = date('d F Y');
$dayOfWeek       = date('l');       // Full English day name (e.g., Sunday)
$currentMonth    = date('F Y');
$currentDay      = (int) date('j'); // Day of month without leading zeros
$daysInMonth     = (int) date('t'); // Total days in current month
$daysRemaining   = $daysInMonth - $currentDay;
$daysRemainingLabel = $daysRemaining === 1 ? 'day' : 'days';
$monthProgress   = round(($currentDay / $daysInMonth) * 100);

// Greeting & theme based on time of day (Morning / Afternoon / Evening)
if ($hour >= 5 && $hour < 12) {
    $greeting     = 'Good Morning!';
    $periodLabel  = 'Morning';
    $emoji        = '🌅';
    $message      = 'Wishing you a fresh, focused, and productive start to your day.';
    $themeClass   = 'theme-morning';
} elseif ($hour >= 12 && $hour < 18) {
    $greeting     = 'Good Afternoon!';
    $periodLabel  = 'Afternoon';
    $emoji        = '☀️';
    $message      = 'Hope your day is going smoothly. Keep up the great momentum!';
    $themeClass   = 'theme-afternoon';
} else {
    $greeting     = 'Good Evening!';
    $periodLabel  = 'Evening';
    $emoji        = '🌙';
    $message      = 'Time to unwind, review what you accomplished today, and recharge.';
    $themeClass   = 'theme-evening';
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($greeting) ?> — Welcome Page</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            line-height: 1.6;
            color: #1e293b;
        }

        /* Dynamic Time-of-Day Themes */
        body.theme-morning {
            background: linear-gradient(135deg, #fef3c7 0%, #dbeafe 100%);
            --accent: #d97706;
            --accent-soft: #fffbeb;
            --banner-bg: linear-gradient(135deg, #f59e0b 0%, #3b82f6 100%);
        }

        body.theme-afternoon {
            background: linear-gradient(135deg, #e0f2fe 0%, #ede9fe 100%);
            --accent: #0284c7;
            --accent-soft: #f0f9ff;
            --banner-bg: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
        }

        body.theme-evening {
            background: linear-gradient(135deg, #0f172a 0%, #312e81 100%);
            --accent: #4f46e5;
            --accent-soft: #eef2ff;
            --banner-bg: linear-gradient(135deg, #1e293b 0%, #4338ca 100%);
        }

        .container {
            width: 100%;
            max-width: 680px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 24px 50px rgba(15, 23, 42, 0.18);
            overflow: hidden;
        }

        .hero {
            background: var(--banner-bg);
            color: #ffffff;
            padding: 40px 32px;
            text-align: center;
        }

        .hero-emoji {
            font-size: 3rem;
            margin-bottom: 10px;
            display: inline-block;
        }

        .hero h1 {
            font-size: 2.1rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .hero p {
            font-size: 1rem;
            opacity: 0.92;
            max-width: 480px;
            margin: 0 auto;
        }

        .content {
            padding: 30px 32px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 14px;
            text-align: center;
        }

        .stat-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--accent);
        }

        .stat-sub {
            font-size: 0.82rem;
            color: #64748b;
            margin-top: 4px;
        }

        .progress-box {
            background: var(--accent-soft);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.92rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #334155;
        }

        .progress-track {
            width: 100%;
            height: 10px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: <?= $monthProgress ?>%;
            background: var(--accent);
            border-radius: 999px;
        }

        .footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 14px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 0.86rem;
            color: #64748b;
        }

        @media (max-width: 600px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .hero, .content, .footer {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
    </style>
</head>
<body class="<?= e($themeClass) ?>">
    <main class="container">
        <header class="hero">
            <span class="hero-emoji"><?= $emoji ?></span>
            <h1><?= e($greeting) ?></h1>
            <p><?= e($message) ?></p>
        </header>

        <section class="content">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Day of Week</div>
                    <div class="stat-value"><?= e($dayOfWeek) ?></div>
                    <div class="stat-sub"><?= e($currentDate) ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Time of Day</div>
                    <div class="stat-value"><?= e($periodLabel) ?></div>
                    <div class="stat-sub"><?= e($currentTime) ?> (UTC+7)</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Days Left in Month</div>
                    <div class="stat-value"><?= $daysRemaining ?> <?= $daysRemainingLabel ?></div>
                    <div class="stat-sub">Day <?= $currentDay ?> of <?= $daysInMonth ?></div>
                </div>
            </div>

            <div class="progress-box">
                <div class="progress-header">
                    <span><?= e($currentMonth) ?> Progress</span>
                    <span><?= $monthProgress ?>% completed (<?= $daysRemaining ?> <?= $daysRemainingLabel ?> remaining)</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill"></div>
                </div>
            </div>
        </section>

        <footer class="footer">
            <span>INS3064 &bull; Week 01 — Welcome Page</span>
            <span>Generated by PHP on <?= e($dayOfWeek) ?>, <?= e($currentDate) ?></span>
        </footer>
    </main>
</body>
</html>
