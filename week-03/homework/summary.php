<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 03 - Homework 03: Multi-Page Registration & Survey Form
 * Page 3: Summary Page (summary.php)
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506 (Update to 24071505 if needed)
 * Date: 2026-12-20
 */

session_start();

// Handle "Start Over" action: clear session and return to register.php
if (isset($_GET['action']) && $_GET['action'] === 'reset') {
    session_unset();
    session_destroy();
    header('Location: register.php');
    exit;
}

// Guard: only accessible if both registration and survey session data exist
if (empty($_SESSION['registration']) || empty($_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}

/**
 * Escapes output safely for HTML to prevent XSS.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$reg    = $_SESSION['registration'];
$survey = $_SESSION['survey'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 3: Submission Summary — INS3064</title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --success: #16a34a;
            --success-bg: #f0fdf4;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg);
            color: var(--text);
            padding: 2rem 1rem;
            line-height: 1.5;
        }

        .container {
            max-width: 640px;
            margin: 0 auto;
            background: var(--card);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }

        .steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.75rem;
            gap: 0.5rem;
        }

        .step {
            flex: 1;
            text-align: center;
            padding: 0.5rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            background: #dcfce7;
            color: var(--success);
        }

        .step.active {
            background: var(--success);
            color: #ffffff;
        }

        .thank-you-banner {
            background: var(--success-bg);
            border: 1px solid #bbf7d0;
            border-left: 5px solid var(--success);
            border-radius: 10px;
            padding: 1.15rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .thank-you-banner h1 {
            color: #166534;
            font-size: 1.45rem;
            margin-bottom: 0.25rem;
        }

        .thank-you-banner p {
            color: #15803d;
            font-size: 0.94rem;
        }

        .summary-section {
            margin-bottom: 1.4rem;
        }

        .summary-section h2 {
            font-size: 1.08rem;
            color: var(--primary-dark);
            padding-bottom: 0.4rem;
            margin-bottom: 0.75rem;
            border-bottom: 2px solid var(--border);
        }

        dl {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 0.6rem 1rem;
        }

        dt {
            font-weight: 600;
            color: var(--muted);
            font-size: 0.92rem;
        }

        dd {
            font-size: 0.95rem;
            color: var(--text);
        }

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .tag {
            background: #dbeafe;
            color: var(--primary-dark);
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .actions {
            margin-top: 1.75rem;
            text-align: center;
        }

        .btn-reset {
            display: inline-block;
            padding: 0.8rem 1.8rem;
            background: var(--primary);
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.98rem;
            transition: background-color 0.2s;
        }

        .btn-reset:hover {
            background: var(--primary-dark);
        }

        @media (max-width: 520px) {
            dl {
                grid-template-columns: 1fr;
                gap: 0.25rem;
            }
            dd {
                margin-bottom: 0.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="steps" aria-label="Progress">
            <div class="step">✓ 1. Registration</div>
            <div class="step">✓ 2. Survey</div>
            <div class="step active">✓ 3. Summary</div>
        </nav>

        <div class="thank-you-banner">
            <h1>🎉 Thank you, <?= e($reg['full_name']) ?>!</h1>
            <p>Your registration and survey responses have been recorded successfully.</p>
        </div>

        <section class="summary-section">
            <h2>👤 Registration Details</h2>
            <dl>
                <dt>Full Name</dt>
                <dd><?= e($reg['full_name']) ?></dd>

                <dt>Email Address</dt>
                <dd><?= e($reg['email']) ?></dd>

                <dt>Password</dt>
                <dd><?= str_repeat('•', (int) $reg['password_length']) ?> (protected)</dd>

                <dt>Age</dt>
                <dd><?= e((string) $reg['age']) ?> years old</dd>

                <dt>Gender</dt>
                <dd><?= e($reg['gender']) ?></dd>
            </dl>
        </section>

        <section class="summary-section">
            <h2>💻 Survey Responses</h2>
            <dl>
                <dt>Favorite Language</dt>
                <dd><?= e($survey['favorite_language']) ?></dd>

                <dt>Experience Level</dt>
                <dd><?= e($survey['experience_level']) ?></dd>

                <dt>Areas of Interest</dt>
                <dd>
                    <div class="tag-list">
                        <?php foreach ($survey['interests'] as $item): ?>
                            <span class="tag"><?= e($item) ?></span>
                        <?php endforeach; ?>
                    </div>
                </dd>
            </dl>
        </section>

        <div class="actions">
            <a href="summary.php?action=reset" class="btn-reset">🔄 Start Over</a>
        </div>
    </div>
</body>
</html>
