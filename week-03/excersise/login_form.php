<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 03 - Exercise 3: Login Form (Challenge)
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506
 */

session_start();

// Hardcoded credentials per exercise requirements
const VALID_USERNAME = 'admin';
const VALID_PASSWORD = '123456';

// Initialize failed login attempts counter in session
if (!isset($_SESSION['failed_attempts'])) {
    $_SESSION['failed_attempts'] = 0;
}

$username      = '';
$statusType    = ''; // 'success' | 'error'
$statusMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset'])) {
        $_SESSION['failed_attempts'] = 0;
        $statusType    = 'info';
        $statusMessage = 'Failed login attempt counter has been reset.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $_SESSION['failed_attempts']++;
            $statusType    = 'error';
            $statusMessage = 'Please enter both username and password.';
        } elseif ($username === VALID_USERNAME && $password === VALID_PASSWORD) {
            $_SESSION['failed_attempts'] = 0;
            $statusType    = 'success';
            $statusMessage = 'Login successful! Welcome back, admin.';
        } else {
            $_SESSION['failed_attempts']++;
            $statusType    = 'error';
            $statusMessage = 'Invalid username or password. Please try again.';
        }
    }
}

$failedAttempts = (int) $_SESSION['failed_attempts'];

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
    <title>Login Form — Week 03 Exercise 3</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            line-height: 1.6;
        }

        .card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: #ffffff;
            padding: 28px 28px 24px;
            text-align: center;
        }

        .card-header h1 {
            font-size: 1.6rem;
            margin-bottom: 4px;
        }

        .card-header p {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .card-body {
            padding: 28px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        .alert-info {
            background: #e0f2fe;
            border: 1px solid #7dd3fc;
            color: #075985;
        }

        .attempts-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 18px;
            font-size: 0.9rem;
        }

        .attempts-badge {
            padding: 3px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.85rem;
            background: #e2e8f0;
            color: #334155;
        }

        .attempts-badge.has-fails {
            background: #fee2e2;
            color: #b91c1c;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.92rem;
            margin-bottom: 6px;
            color: #334155;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: inherit;
            color: #0f172a;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }

        button {
            padding: 11px 16px;
            border: none;
            border-radius: 10px;
            font-size: 0.96rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary {
            flex: 1;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: #ffffff;
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        button:hover {
            opacity: 0.92;
        }

        .hint {
            margin-top: 18px;
            text-align: center;
            font-size: 0.84rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <main class="card">
        <header class="card-header">
            <h1>Account Login</h1>
            <p>INS3064 &bull; Week 03 — Exercise 3 (Challenge)</p>
        </header>

        <section class="card-body">
            <?php if ($statusMessage !== ''): ?>
                <div class="alert alert-<?= e($statusType) ?>">
                    <?= e($statusMessage) ?>
                </div>
            <?php endif; ?>

            <div class="attempts-bar">
                <span>Failed Login Attempts</span>
                <span class="attempts-badge <?= $failedAttempts > 0 ? 'has-fails' : '' ?>">
                    <?= $failedAttempts ?>
                </span>
            </div>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?= e($username) ?>"
                        placeholder="Enter username"
                        autocomplete="username"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        autocomplete="current-password"
                    >
                </div>

                <div class="actions">
                    <button type="submit" class="btn-primary">Sign In</button>
                    <?php if ($failedAttempts > 0): ?>
                        <button type="submit" name="reset" value="1" class="btn-secondary">Reset Count</button>
                    <?php endif; ?>
                </div>
            </form>

            <p class="hint">Demo credentials: <code>admin</code> / <code>123456</code></p>
        </section>
    </main>
</body>
</html>
