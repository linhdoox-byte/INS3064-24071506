<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 03 - Homework 03: Multi-Page Registration & Survey Form
 * Page 2: Survey Form (survey.php)
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506 
 * Date: 2026-12-20
 */

session_start();

// Guard: only accessible if registration session data exists
if (empty($_SESSION['registration'])) {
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

$allowedLanguages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$allowedLevels    = ['Beginner', 'Intermediate', 'Advanced'];
$allowedInterests = [
    'Web Development',
    'Mobile Apps',
    'Data Science',
    'Cybersecurity',
    'AI/ML',
    'UI/UX Design',
];

// Initialize form values from session if returning
$favoriteLanguage = $_SESSION['survey']['favorite_language'] ?? '';
$experienceLevel  = $_SESSION['survey']['experience_level'] ?? '';
$interests        = $_SESSION['survey']['interests'] ?? [];
$errors           = [];

// Process POST submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $favoriteLanguage = $_POST['favorite_language'] ?? '';
    $experienceLevel  = $_POST['experience_level'] ?? '';
    $submittedInterests = $_POST['interests'] ?? [];

    // Filter interests against allowed options
    $interests = is_array($submittedInterests)
        ? array_values(array_intersect($submittedInterests, $allowedInterests))
        : [];

    // 1. Validate Favorite Programming Language
    if ($favoriteLanguage === '' || !in_array($favoriteLanguage, $allowedLanguages, true)) {
        $errors['favorite_language'] = 'Please select your favorite programming language.';
    }

    // 2. Validate Experience Level
    if ($experienceLevel === '' || !in_array($experienceLevel, $allowedLevels, true)) {
        $errors['experience_level'] = 'Please select your experience level.';
    }

    // 3. Validate Interests (at least one checkbox must be selected)
    if (count($interests) === 0) {
        $errors['interests'] = 'Please select at least one area of interest.';
    }

    // If valid, merge survey data into session and redirect to Page 3 (summary.php)
    if (empty($errors)) {
        $_SESSION['survey'] = [
            'favorite_language' => $favoriteLanguage,
            'experience_level'  => $experienceLevel,
            'interests'         => $interests,
        ];

        header('Location: summary.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 2: Developer Survey — INS3064</title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --success: #16a34a;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #cbd5e1;
            --error: #dc2626;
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

        .step.done {
            background: #dcfce7;
            color: var(--success);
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
            margin-bottom: 1.25rem;
        }

        label.field-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.4rem;
            font-size: 0.94rem;
        }

        select {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            background: #ffffff;
        }

        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .radio-group {
            display: flex;
            gap: 1.25rem;
            flex-wrap: wrap;
        }

        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 0.6rem;
        }

        .option-item {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.55rem 0.75rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.93rem;
            background: #f8fafc;
        }

        .option-item:hover {
            border-color: var(--primary);
            background: #eff6ff;
        }

        .error-msg {
            color: var(--error);
            font-size: 0.84rem;
            margin-top: 0.35rem;
            font-weight: 500;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .btn {
            padding: 0.75rem 1.25rem;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            border: none;
        }

        .btn-back {
            background: #e2e8f0;
            color: var(--text);
        }

        .btn-back:hover {
            background: #cbd5e1;
        }

        .btn-submit {
            flex: 1;
            background: var(--primary);
            color: #ffffff;
        }

        .btn-submit:hover {
            background: var(--primary-dark);
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="steps" aria-label="Progress">
            <div class="step done">✓ 1. Registration</div>
            <div class="step active">2. Survey</div>
            <div class="step">3. Summary</div>
        </nav>

        <h1>Quick Developer Survey</h1>
        <p class="subtitle">
            Welcome, <strong><?= e($_SESSION['registration']['full_name']) ?></strong>! Tell us about your tech interests.
        </p>

        <form method="post" action="survey.php" novalidate>
            <div class="form-group">
                <label class="field-label" for="favorite_language">Favorite Programming Language *</label>
                <select id="favorite_language" name="favorite_language" required>
                    <option value="">-- Choose a language --</option>
                    <?php foreach ($allowedLanguages as $lang): ?>
                        <option value="<?= e($lang) ?>" <?= $favoriteLanguage === $lang ? 'selected' : '' ?>>
                            <?= e($lang) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['favorite_language'])): ?>
                    <div class="error-msg"><?= e($errors['favorite_language']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <span class="field-label">Experience Level *</span>
                <div class="radio-group">
                    <?php foreach ($allowedLevels as $level): ?>
                        <label class="option-item">
                            <input
                                type="radio"
                                name="experience_level"
                                value="<?= e($level) ?>"
                                <?= $experienceLevel === $level ? 'checked' : '' ?>
                                required
                            >
                            <?= e($level) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['experience_level'])): ?>
                    <div class="error-msg"><?= e($errors['experience_level']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <span class="field-label">Areas of Interest (select at least 1) *</span>
                <div class="checkbox-grid">
                    <?php foreach ($allowedInterests as $interest): ?>
                        <label class="option-item">
                            <input
                                type="checkbox"
                                name="interests[]"
                                value="<?= e($interest) ?>"
                                <?= in_array($interest, $interests, true) ? 'checked' : '' ?>
                            >
                            <?= e($interest) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['interests'])): ?>
                    <div class="error-msg"><?= e($errors['interests']) ?></div>
                <?php endif; ?>
            </div>

            <div class="actions">
                <a href="register.php" class="btn btn-back">← Back</a>
                <button type="submit" class="btn btn-submit">View Summary →</button>
            </div>
        </form>
    </div>
</body>
</html>
