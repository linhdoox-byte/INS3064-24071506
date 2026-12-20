<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 01 - Homework 01: Personal Portfolio Page
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506 
 * Date: 2026-12-20
 */

// Set local timezone to Vietnam (UTC+7) for accurate dynamic timestamp
date_default_timezone_set('Asia/Ho_Chi_Minh');

// ============================================================================
// 1. Personal Information Variables
// ============================================================================
$firstName   = 'Thuy Linh';
$lastName    = 'Do';
$fullName    = $lastName . ' ' . $firstName; // String concatenation (#1)
$initials    = 'DL';
$studentId   = '24071506'; // Check and update if your ID is 24071505
$courseCode  = 'INS3064';
$courseName  = 'Multimedia Design and Web Development';
$university  = 'Vietnam National University - International School (VNU-IS)';
$email       = '24071506@vnu.edu.vn';
$location    = 'Hanoi, Vietnam';

// Variable interpolation (#2)
$headerSubtitle = "Student ID: {$studentId} | {$courseCode} — {$courseName}";

// Short bio (2-3 sentences) using variable interpolation (#3)
$bio = "Hello! I am {$fullName}, an undergraduate student at {$university}. "
     . "I am passionate about web development, clean user interface design, and building practical digital solutions. "
     . "Through {$courseCode}, I am strengthening my skills in PHP, MySQL, and full-stack web technologies.";

// ============================================================================
// 2. Education History (at least 2 entries)
// ============================================================================
$education = [
    [
        'period'      => '2024 – Present',
        'institution' => 'Vietnam National University – International School (VNU-IS)',
        'degree'      => 'Bachelor of Science in Management Information Systems / IT',
        'details'     => 'Focusing on web development, database systems, and multimedia design.'
    ],
    [
        'period'      => '2021 – 2024',
        'institution' => 'High School Diploma',
        'degree'      => 'General Secondary Education',
        'details'     => 'Graduated with strong foundation in Mathematics, Informatics, and English.'
    ]
];

// ============================================================================
// 3. Technical Skills (at least 4 with proficiency levels)
// ============================================================================
$skills = [
    ['name' => 'HTML5 & Semantic Markup', 'level' => 'Intermediate', 'percent' => 75],
    ['name' => 'CSS3 & Responsive Layout', 'level' => 'Intermediate', 'percent' => 70],
    ['name' => 'PHP (Server-Side Scripting)', 'level' => 'Beginner', 'percent' => 55],
    ['name' => 'MySQL & Database Design', 'level' => 'Intermediate', 'percent' => 72],
    ['name' => 'Git & GitHub', 'level' => 'Beginner', 'percent' => 60],
    ['name' => 'UI/UX & Multimedia Design', 'level' => 'Intermediate', 'percent' => 68]
];

// ============================================================================
// 4. Hobbies & Interests (at least 3)
// ============================================================================
$hobbies = [
    ['icon' => '🎨', 'title' => 'Graphic & UI Design', 'desc' => 'Exploring color palettes, typography, and modern web layouts.'],
    ['icon' => '📷', 'title' => 'Photography', 'desc' => 'Capturing street scenes, architecture, and everyday moments.'],
    ['icon' => '📚', 'title' => 'Reading Tech & Design Blogs', 'desc' => 'Staying up to date with web trends and creative tools.'],
    ['icon' => '🎵', 'title' => 'Listening to Music', 'desc' => 'Relaxing with acoustic and indie playlists while coding.']
];

// ============================================================================
// 5. Dynamic Timestamp & Footer Info
// ============================================================================
$lastUpdated = date('d M Y, H:i');
$currentYear = date('Y');
$footerNote  = '© ' . $currentYear . ' ' . $fullName . ' — Built with PHP & HTML5'; // String concatenation (#4)

/**
 * Helper function to safely escape output for HTML (prevents XSS)
 */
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
    <title><?= e($fullName) ?> — Personal Portfolio</title>
    <style>
        /* Base Reset & Color Palette */
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --accent: #0ea5e9;
            --bg: #f1f5f9;
            --card-bg: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --badge-adv: #16a34a;
            --badge-int: #2563eb;
            --badge-beg: #d97706;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        /* Header / Hero Section */
        header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary), var(--accent));
            color: #ffffff;
            padding: 3rem 1.5rem 2.5rem;
            text-align: center;
        }

        .profile-avatar {
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 4px solid rgba(255, 255, 255, 0.85);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        header h1 {
            font-size: 2.1rem;
            margin-bottom: 0.4rem;
        }

        .subtitle {
            font-size: 1rem;
            opacity: 0.92;
            margin-bottom: 0.9rem;
        }

        .contact-pills {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.6rem;
            font-size: 0.9rem;
        }

        .pill {
            background: rgba(255, 255, 255, 0.18);
            padding: 0.3rem 0.85rem;
            border-radius: 999px;
        }

        /* Main Container */
        main {
            max-width: 920px;
            margin: -1.5rem auto 2.5rem;
            padding: 0 1.25rem;
            display: grid;
            gap: 1.5rem;
        }

        /* Card Sections */
        section.card {
            background-color: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.75rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }

        section.card h2 {
            color: var(--primary-dark);
            font-size: 1.35rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--border);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .bio-text {
            font-size: 1.02rem;
            color: var(--text);
        }

        /* Education Timeline */
        .edu-list {
            display: grid;
            gap: 1rem;
        }

        .edu-item {
            padding: 1rem 1.2rem;
            border-left: 4px solid var(--primary);
            background-color: #f8fafc;
            border-radius: 0 8px 8px 0;
        }

        .edu-period {
            display: inline-block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--primary);
            background: #dbeafe;
            padding: 0.15rem 0.6rem;
            border-radius: 999px;
            margin-bottom: 0.35rem;
        }

        .edu-item h3 {
            font-size: 1.05rem;
            color: var(--text);
        }

        .edu-degree {
            font-weight: 600;
            color: var(--muted);
            font-size: 0.94rem;
            margin: 0.15rem 0 0.3rem;
        }

        .edu-details {
            font-size: 0.92rem;
            color: var(--muted);
        }

        /* Skills Grid */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1rem;
        }

        .skill-item {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.9rem 1rem;
        }

        .skill-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .skill-name {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .level-badge {
            font-size: 0.78rem;
            font-weight: 600;
            color: #ffffff;
            padding: 0.15rem 0.55rem;
            border-radius: 999px;
        }

        .level-advanced     { background-color: var(--badge-adv); }
        .level-intermediate { background-color: var(--badge-int); }
        .level-beginner     { background-color: var(--badge-beg); }

        .progress-track {
            width: 100%;
            height: 8px;
            background-color: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 999px;
        }

        /* Hobbies Grid */
        .hobbies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .hobby-card {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
        }

        .hobby-icon {
            font-size: 2rem;
            margin-bottom: 0.4rem;
        }

        .hobby-card h3 {
            font-size: 1rem;
            color: var(--primary-dark);
            margin-bottom: 0.3rem;
        }

        .hobby-card p {
            font-size: 0.88rem;
            color: var(--muted);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 1.5rem 1rem 2.5rem;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .timestamp {
            margin-top: 0.35rem;
            font-weight: 600;
            color: var(--primary-dark);
        }
    </style>
</head>
<body>
    <!-- Header Section: Profile Photo Placeholder & Basic Personal Info -->
    <header>
        <div class="profile-avatar" aria-label="Profile photo placeholder">
            <?= e($initials) ?>
        </div>
        <h1><?= e($fullName) ?></h1>
        <p class="subtitle"><?= e($headerSubtitle) ?></p>
        <div class="contact-pills">
            <span class="pill">📍 <?= e($location) ?></span>
            <span class="pill">✉️ <?= e($email) ?></span>
            <span class="pill">🎓 <?= e($courseCode) ?></span>
        </div>
    </header>

    <main>
        <!-- About Me / Short Bio -->
        <section class="card" id="about">
            <h2>👋 About Me</h2>
            <p class="bio-text"><?php echo e($bio); ?></p>
        </section>

        <!-- Education History -->
        <section class="card" id="education">
            <h2>🎓 Education History</h2>
            <div class="edu-list">
                <?php foreach ($education as $edu): ?>
                    <article class="edu-item">
                        <span class="edu-period"><?= e($edu['period']) ?></span>
                        <h3><?= e($edu['institution']) ?></h3>
                        <p class="edu-degree"><?= e($edu['degree']) ?></p>
                        <p class="edu-details"><?= e($edu['details']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Technical Skills -->
        <section class="card" id="skills">
            <h2>💻 Technical Skills</h2>
            <div class="skills-grid">
                <?php foreach ($skills as $skill): ?>
                    <?php
                        // Determine badge CSS class based on proficiency level
                        $levelClass = 'level-' . strtolower($skill['level']);
                    ?>
                    <div class="skill-item">
                        <div class="skill-header">
                            <span class="skill-name"><?= e($skill['name']) ?></span>
                            <span class="level-badge <?= e($levelClass) ?>"><?= e($skill['level']) ?></span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: <?= (int) $skill['percent'] ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Hobbies & Interests -->
        <section class="card" id="hobbies">
            <h2>✨ Hobbies &amp; Interests</h2>
            <div class="hobbies-grid">
                <?php foreach ($hobbies as $hobby): ?>
                    <div class="hobby-card">
                        <div class="hobby-icon"><?= $hobby['icon'] ?></div>
                        <h3><?= e($hobby['title']) ?></h3>
                        <p><?= e($hobby['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <!-- Footer with Dynamic PHP Timestamp -->
    <footer>
        <p><?php echo e($footerNote); ?></p>
        <p class="timestamp">Last updated: <?= e($lastUpdated) ?></p>
    </footer>
</body>
</html>
