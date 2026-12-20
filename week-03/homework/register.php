<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 03 - Homework 03: Multi-Page Registration & Survey Form
 * Page 1: Registration Form (register.php)
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506 
 * Date: 2026-12-20
 */

session_start();

/**
 * Escapes output safely for HTML to prevent XSS.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Initialize form values (pre-fill from existing session if user returns)
$fullName = $_SESSION['registration']['full_name'] ?? '';
$email    = $_SESSION['registration']['email'] ?? '';
$age      = $_SESSION['registration']['age'] ?? '';
$gender   = $_SESSION['registration']['gender'] ?? '';
$errors   = [];

$allowedGenders = ['Male', 'Female', 'Other'];

// Process POST form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName        = trim($_POST['full_name'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $age             = trim($_POST['age'] ?? '');
    $gender          = $_POST['gender'] ?? '';

    // 1. Validate Full Name
    if ($fullName === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif (mb_strlen($fullName) < 2) {
        $errors['full_name'] = 'Full name must be at least 2 characters.';
    }

    // 2. Validate Email
    if ($email === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address (e.g., name@example.com).';
    }

    // 3. Validate Password (minimum 6 characters)
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters long.';
    }

    // 4. Validate Confirm Password
    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($confirmPassword !== $password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // 5. Validate Age (integer between 10 and 100)
    if ($age === '') {
        $errors['age'] = 'Age is required.';
    } elseif (filter_var($age, FILTER_VALIDATE_INT) === false) {
        $errors['age'] = 'Age must be a whole number.';
    } elseif ((int) $age < 10 || (int) $age > 100) {
        $errors['age'] = 'Age must be between 10 and 100.';
    }

    // 6. Validate Gender
    if ($gender === '' || !in_array($gender, $allowedGenders, true)) {
        $errors['gender'] = 'Please select your gender.';
    }

    // If all validations pass, save to session and redirect to Page 2 (survey.php)
    if (empty($errors)) {
        $_SESSION['registration'] = [
            'full_name'       => $fullName,
            'email'           => $email,
            'age'             => (int) $age,
            'gender'          => $gender,
            'password_length' => strlen($password), // Store length only, never plain password
        ];

        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1: Registration — INS3064</title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #cbd5e1;
            --error: #dc2626;
            --error-bg: #fef2f2;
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
            max-width: 600px;
            margin: 0 auto;
            background: var(--card);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }

        /* Step Progress Bar */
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
            background: #e2e8f0;
            color: var(--muted);
        }

        .step.active {
            background: var(--primary);
            color: #ffffff;
        }

        h1 {
            color: var(--primary-dark);
            font-size: 1.6rem;
            margin-bottom: 0.25rem;
        }

        .subtitle {
            color: var(--muted);
            font-size: 0.92rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.15rem;
        }

        label.field-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.35rem;
            font-size: 0.94rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"] {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .input-error {
            border-color: var(--error) !important;
            background-color: var(--error-bg);
        }

        .radio-group {
            display: flex;
            gap: 1.25rem;
            flex-wrap: wrap;
            padding-top: 0.25rem;
        }

        .radio-group label {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .error-msg {
            color: var(--error);
            font-size: 0.84rem;
            margin-top: 0.3rem;
            font-weight: 500;
        }

        .btn-submit {
            width: 100%;
            padding: 0.8rem 1.2rem;
            background: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background: var(--primary-dark);
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="steps" aria-label="Progress">
            <div class="step active">1. Registration</div>
            <div class="step">2. Survey</div>
            <div class="step">3. Summary</div>
        </nav>

        <h1>User Registration</h1>
        <p class="subtitle">Please fill out your personal details to continue to the survey.</p>

        <!-- novalidate allows PHP server-side validation to be demonstrated clearly -->
        <form method="post" action="register.php" novalidate>
            <div class="form-group">
                <label class="field-label" for="full_name">Full Name *</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    required
                    placeholder="e.g., Do Thuy Linh"
                    value="<?= e($fullName) ?>"
                    class="<?= isset($errors['full_name']) ? 'input-error' : '' ?>"
                >
                <?php if (isset($errors['full_name'])): ?>
                    <div class="error-msg"><?= e($errors['full_name']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="email">Email Address *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    placeholder="e.g., linh@vnu.edu.vn"
                    value="<?= e($email) ?>"
                    class="<?= isset($errors['email']) ? 'input-error' : '' ?>"
                >
                <?php if (isset($errors['email'])): ?>
                    <div class="error-msg"><?= e($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="password">Password (min 6 characters) *</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="6"
                    placeholder="Enter at least 6 characters"
                    class="<?= isset($errors['password']) ? 'input-error' : '' ?>"
                >
                <?php if (isset($errors['password'])): ?>
                    <div class="error-msg"><?= e($errors['password']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="confirm_password">Confirm Password *</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    required
                    placeholder="Re-enter your password"
                    class="<?= isset($errors['confirm_password']) ? 'input-error' : '' ?>"
                >
                <?php if (isset($errors['confirm_password'])): ?>
                    <div class="error-msg"><?= e($errors['confirm_password']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="age">Age (10–100) *</label>
                <input
                    type="number"
                    id="age"
                    name="age"
                    required
                    min="10"
                    max="100"
                    placeholder="e.g., 20"
                    value="<?= e((string) $age) ?>"
                    class="<?= isset($errors['age']) ? 'input-error' : '' ?>"
                >
                <?php if (isset($errors['age'])): ?>
                    <div class="error-msg"><?= e($errors['age']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <span class="field-label">Gender *</span>
                <div class="radio-group">
                    <?php foreach ($allowedGenders as $option): ?>
                        <label>
                            <input
                                type="radio"
                                name="gender"
                                value="<?= e($option) ?>"
                                <?= $gender === $option ? 'checked' : '' ?>
                                required
                            >
                            <?= e($option) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['gender'])): ?>
                    <div class="error-msg"><?= e($errors['gender']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit">Continue to Survey →</button>
        </form>
    </div>
</body>
</html>
