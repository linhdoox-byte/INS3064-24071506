<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 03 - Exercise 1: Contact Form with Validation
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506
 */

$fullName = '';
$email    = '';
$phone    = '';
$message  = '';

$errors    = [];
$submitted = false;
$savedData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $message  = trim($_POST['message'] ?? '');

    // Validate Full Name
    if ($fullName === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif (mb_strlen($fullName) < 2) {
        $errors['full_name'] = 'Full name must be at least 2 characters.';
    }

    // Validate Email
    if ($email === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Validate Phone Number
    $phoneDigits = preg_replace('/\D+/', '', $phone);
    if ($phone === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^[0-9+\-\s()]+$/', $phone) || strlen($phoneDigits) < 9 || strlen($phoneDigits) > 15) {
        $errors['phone'] = 'Please enter a valid phone number (9–15 digits).';
    }

    // Validate Message
    if ($message === '') {
        $errors['message'] = 'Message is required.';
    } elseif (mb_strlen($message) < 10) {
        $errors['message'] = 'Message must be at least 10 characters long.';
    }

    // If no errors, mark as submitted and reset inputs
    if (empty($errors)) {
        $submitted = true;
        $savedData = [
            'full_name' => $fullName,
            'email'     => $email,
            'phone'     => $phone,
            'message'   => $message,
        ];
        $fullName = $email = $phone = $message = '';
    }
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
    <title>Contact Form — Week 03 Exercise 1</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #eff6ff 0%, #f1f5f9 100%);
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
            max-width: 600px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%);
            color: #ffffff;
            padding: 28px 32px;
            text-align: center;
        }

        .card-header h1 {
            font-size: 1.65rem;
            margin-bottom: 4px;
        }

        .card-header p {
            font-size: 0.92rem;
            opacity: 0.9;
        }

        .card-body {
            padding: 28px 32px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.93rem;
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

        .summary-list {
            margin-top: 10px;
            padding-left: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.92rem;
            margin-bottom: 6px;
            color: #334155;
        }

        .required {
            color: #dc2626;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: inherit;
            color: #0f172a;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .input-error {
            border-color: #dc2626 !important;
            background: #fef2f2;
        }

        .error-text {
            color: #dc2626;
            font-size: 0.84rem;
            margin-top: 5px;
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px 18px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        button[type="submit"]:hover {
            opacity: 0.92;
        }
    </style>
</head>
<body>
    <main class="card">
        <header class="card-header">
            <h1>Contact Us</h1>
            <p>INS3064 &bull; Week 03 — Exercise 1 (Contact Form)</p>
        </header>

        <section class="card-body">
            <?php if ($submitted): ?>
                <div class="alert alert-success">
                    <strong>Thank you! Your message has been sent successfully.</strong>
                    <ul class="summary-list">
                        <li><strong>Full Name:</strong> <?= e($savedData['full_name']) ?></li>
                        <li><strong>Email:</strong> <?= e($savedData['email']) ?></li>
                        <li><strong>Phone:</strong> <?= e($savedData['phone']) ?></li>
                        <li><strong>Message:</strong> <?= nl2br(e($savedData['message'])) ?></li>
                    </ul>
                </div>
            <?php elseif (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong>Please fix the errors below before submitting.</strong>
                </div>
            <?php endif; ?>

            <form method="POST" action="" novalidate>
                <div class="form-group">
                    <label for="full_name">Full Name <span class="required">*</span></label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="<?= e($fullName) ?>"
                        placeholder="e.g., Do Thuy Linh"
                        class="<?= isset($errors['full_name']) ? 'input-error' : '' ?>"
                    >
                    <?php if (isset($errors['full_name'])): ?>
                        <div class="error-text"><?= e($errors['full_name']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= e($email) ?>"
                        placeholder="e.g., example@vnu.edu.vn"
                        class="<?= isset($errors['email']) ? 'input-error' : '' ?>"
                    >
                    <?php if (isset($errors['email'])): ?>
                        <div class="error-text"><?= e($errors['email']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number <span class="required">*</span></label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="<?= e($phone) ?>"
                        placeholder="e.g., 0912345678"
                        class="<?= isset($errors['phone']) ? 'input-error' : '' ?>"
                    >
                    <?php if (isset($errors['phone'])): ?>
                        <div class="error-text"><?= e($errors['phone']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="message">Message <span class="required">*</span></label>
                    <textarea
                        id="message"
                        name="message"
                        placeholder="Write your message here (at least 10 characters)..."
                        class="<?= isset($errors['message']) ? 'input-error' : '' ?>"
                    ><?= e($message) ?></textarea>
                    <?php if (isset($errors['message'])): ?>
                        <div class="error-text"><?= e($errors['message']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit">Send Message</button>
            </form>
        </section>
    </main>
</body>
</html>
