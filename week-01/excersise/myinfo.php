<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 01 - Practical Exercise 1: Personal Information Page
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506
 */

// Set timezone to Vietnam (UTC+7)
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Personal Information
$fullName    = 'Do Thuy Linh';
$studentId   = '24071506';
$dateOfBirth = '15/08/2006';
$hometown    = 'Hanoi, Vietnam';
$university  = 'Vietnam National University - International School (VNU-IS)';
$hobbies     = [
    ['icon' => '🎨', 'name' => 'Graphic & UI Design'],
    ['icon' => '📷', 'name' => 'Photography'],
    ['icon' => '📚', 'name' => 'Reading Tech & Design Blogs'],
    ['icon' => '🎵', 'name' => 'Listening to Music'],
];

// Dynamic access date and time
$accessDate = date('l, d F Y');
$accessTime = date('H:i:s');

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
    <title>Personal Information — <?= e($fullName) ?></title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --accent: #0ea5e9;
            --bg-start: #eff6ff;
            --bg-end: #f1f5f9;
            --card-bg: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --tag-bg: #eff6ff;
            --tag-text: #1d4ed8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--bg-start) 0%, var(--bg-end) 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            line-height: 1.6;
        }

        .card {
            width: 100%;
            max-width: 640px;
            background: var(--card-bg);
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: #ffffff;
            padding: 36px 32px;
            text-align: center;
        }

        .avatar {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 3px solid rgba(255, 255, 255, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 700;
            margin: 0 auto 16px;
            letter-spacing: 1px;
        }

        .card-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .card-header p {
            font-size: 0.95rem;
            opacity: 0.92;
        }

        .card-body {
            padding: 30px 32px;
        }

        .info-list {
            list-style: none;
            display: grid;
            gap: 14px;
            margin-bottom: 24px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 14px 16px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .info-label {
            font-weight: 600;
            color: var(--muted);
            font-size: 0.92rem;
        }

        .info-value {
            font-weight: 600;
            color: var(--text);
            text-align: right;
        }

        .section-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 12px;
        }

        .hobbies-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .hobby-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--tag-bg);
            color: var(--tag-text);
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.92rem;
            font-weight: 500;
            border: 1px solid #bfdbfe;
        }

        .card-footer {
            background: #f8fafc;
            border-top: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 0.88rem;
            color: var(--muted);
        }

        .access-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--primary-dark);
            font-weight: 600;
        }

        @media (max-width: 520px) {
            .card-header, .card-body, .card-footer {
                padding-left: 20px;
                padding-right: 20px;
            }

            .info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
            }

            .info-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <main class="card">
        <header class="card-header">
            <div class="avatar">DL</div>
            <h1><?= e($fullName) ?></h1>
            <p><?= e($university) ?> &bull; ID: <?= e($studentId) ?></p>
        </header>

        <section class="card-body">
            <ul class="info-list">
                <li class="info-item">
                    <span class="info-label">Full Name</span>
                    <span class="info-value"><?= e($fullName) ?></span>
                </li>
                <li class="info-item">
                    <span class="info-label">Date of Birth</span>
                    <span class="info-value"><?= e($dateOfBirth) ?></span>
                </li>
                <li class="info-item">
                    <span class="info-label">Hometown</span>
                    <span class="info-value"><?= e($hometown) ?></span>
                </li>
            </ul>

            <h2 class="section-title">Hobbies &amp; Interests</h2>
            <div class="hobbies-grid">
                <?php foreach ($hobbies as $hobby): ?>
                    <span class="hobby-tag">
                        <span><?= $hobby['icon'] ?></span>
                        <span><?= e($hobby['name']) ?></span>
                    </span>
                <?php endforeach; ?>
            </div>
        </section>

        <footer class="card-footer">
            <span>Access Date: <strong><?= e($accessDate) ?></strong></span>
            <span class="access-badge">🕒 <?= e($accessTime) ?> (UTC+7)</span>
        </footer>
    </main>
</body>
</html>
