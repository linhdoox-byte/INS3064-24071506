<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 02 - Homework 02: Student Grade Calculator
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506 
 * Date: 2026-12-20
 */

// ============================================================================
// 1. Student Dataset (Associative arrays with indexed score arrays)
//    Includes normal cases, boundary values, identical scores, 0s, and 100s
// ============================================================================
$students = [
    ['name' => 'Nguyen Minh Anh',  'scores' => [100, 100, 100, 100]], // Edge case: perfect 100s
    ['name' => 'Tran Duc Huy',     'scores' => [90, 90, 90, 90]],     // Edge case: identical scores & boundary 90 -> A
    ['name' => 'Le Thu Ha',        'scores' => [85, 92, 78, 88]],     // Normal B
    ['name' => 'Pham Gia Bao',     'scores' => [80, 75, 85, 80]],     // Boundary 80 -> B
    ['name' => 'Hoang Khanh Linh', 'scores' => [72, 78, 74, 70]],     // Normal C
    ['name' => 'Vu Quang Minh',    'scores' => [60, 60, 60, 60]],     // Edge case: identical scores & boundary 60 -> D
    ['name' => 'Dang Hai Nam',     'scores' => [0, 55, 62, 58]],      // Edge case: contains a score of 0 -> F
    ['name' => 'Bui Ngoc Mai',     'scores' => [0, 0, 0, 0]],         // Edge case: all 0s -> F
];

// ============================================================================
// 2. Custom Functions
// ============================================================================

/**
 * Calculates the average score of a student using a for loop,
 * rounded to 1 decimal place.
 */
function calculateAverage(array $scores): float
{
    $count = count($scores);
    if ($count === 0) {
        return 0.0;
    }

    $sum = 0;
    for ($i = 0; $i < $count; $i++) {
        $sum += $scores[$i];
    }

    return round($sum / $count, 1);
}

/**
 * Assigns a letter grade based on the numeric average using if/elseif/else.
 * Scale: A (90-100), B (80-89), C (70-79), D (60-69), F (< 60)
 */
function assignGrade(float $average): string
{
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

/**
 * Returns the CSS class name used to color-code each letter grade.
 */
function getGradeClass(string $grade): string
{
    return match ($grade) {
        'A' => 'grade-a',
        'B' => 'grade-b',
        'C' => 'grade-c',
        'D' => 'grade-d',
        default => 'grade-f',
    };
}

/**
 * Escapes text safely for HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// ============================================================================
// 3. Process Student Data & Compute Statistics
// ============================================================================
$results = [];

foreach ($students as $student) {
    $scores  = $student['scores'];
    $average = calculateAverage($scores);
    $highest = count($scores) > 0 ? max($scores) : 0;
    $lowest  = count($scores) > 0 ? min($scores) : 0;
    $grade   = assignGrade($average);

    $results[] = [
        'name'    => $student['name'],
        'scores'  => $scores,
        'average' => $average,
        'highest' => $highest,
        'lowest'  => $lowest,
        'grade'   => $grade,
    ];
}

// Sort results by average score in descending order (highest first)
usort($results, function (array $a, array $b): int {
    return $b['average'] <=> $a['average'];
});

// Compute class summary statistics
$totalStudents = count($results);
$classAverage  = $totalStudents > 0
    ? calculateAverage(array_column($results, 'average'))
    : 0.0;
$topScore = $totalStudents > 0 ? $results[0]['average'] : 0.0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator — INS3064</title>
    <style>
        :root {
            --primary: #1d4ed8;
            --primary-dark: #1e3a8a;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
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
            padding: 2rem 1rem;
            line-height: 1.5;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        }

        header {
            border-bottom: 2px solid var(--border);
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }

        header h1 {
            color: var(--primary-dark);
            font-size: 1.75rem;
            margin-bottom: 0.25rem;
        }

        header p {
            color: var(--muted);
            font-size: 0.95rem;
        }

        /* Summary Cards */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .summary-card {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: 8px;
            padding: 0.9rem 1.1rem;
        }

        .summary-label {
            font-size: 0.82rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .summary-value {
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-top: 0.2rem;
        }

        /* Results Table */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        thead th {
            background-color: var(--primary-dark);
            color: #ffffff;
            text-align: left;
            padding: 0.85rem 1rem;
            font-weight: 600;
        }

        tbody td {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid var(--border);
        }

        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        tbody tr:hover {
            background-color: #eff6ff;
        }

        .num {
            text-align: center;
            font-variant-numeric: tabular-nums;
        }

        th.num {
            text-align: center;
        }

        .rank-badge {
            display: inline-block;
            min-width: 28px;
            padding: 0.15rem 0.5rem;
            border-radius: 999px;
            background: #e2e8f0;
            color: var(--text);
            font-weight: 700;
            font-size: 0.85rem;
        }

        .rank-1 {
            background: #fef08a;
            color: #854d0e;
        }

        /* Color-coded Letter Grades */
        .grade-badge {
            display: inline-block;
            min-width: 34px;
            padding: 0.2rem 0.65rem;
            border-radius: 6px;
            font-weight: 700;
            color: #ffffff;
            text-align: center;
        }

        .grade-a { background-color: #16a34a; } /* Green */
        .grade-b { background-color: #2563eb; } /* Blue */
        .grade-c { background-color: #0d9488; } /* Teal */
        .grade-d { background-color: #ea580c; } /* Orange */
        .grade-f { background-color: #dc2626; } /* Red */

        /* Legend */
        .legend {
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
            font-size: 0.88rem;
            color: var(--muted);
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem 1.25rem;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📊 Student Grade Calculator</h1>
            <p>INS3064 — Week 02 Homework · Sorted by average score (highest to lowest)</p>
        </header>

        <!-- Summary Statistics -->
        <section class="summary-grid" aria-label="Class Summary">
            <div class="summary-card">
                <div class="summary-label">Total Students</div>
                <div class="summary-value"><?= $totalStudents ?></div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Class Average</div>
                <div class="summary-value"><?= number_format($classAverage, 1) ?></div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Highest Average</div>
                <div class="summary-value"><?= number_format($topScore, 1) ?></div>
            </div>
        </section>

        <!-- Grade Results Table -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="num">Rank</th>
                        <th>Name</th>
                        <th>Scores</th>
                        <th class="num">Average</th>
                        <th class="num">Highest</th>
                        <th class="num">Lowest</th>
                        <th class="num">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < $totalStudents; $i++): ?>
                        <?php
                            $row        = $results[$i];
                            $rank       = $i + 1;
                            $gradeClass = getGradeClass($row['grade']);
                        ?>
                        <tr>
                            <td class="num">
                                <span class="rank-badge <?= $rank === 1 ? 'rank-1' : '' ?>">#<?= $rank ?></span>
                            </td>
                            <td><strong><?= e($row['name']) ?></strong></td>
                            <td><?= e(implode(', ', $row['scores'])) ?></td>
                            <td class="num"><strong><?= number_format($row['average'], 1) ?></strong></td>
                            <td class="num"><?= $row['highest'] ?></td>
                            <td class="num"><?= $row['lowest'] ?></td>
                            <td class="num">
                                <span class="grade-badge <?= e($gradeClass) ?>">
                                    <?= e($row['grade']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>

        <!-- Grading Scale Legend -->
        <footer class="legend">
            <strong>Grading Scale:</strong>
            <span><span class="grade-badge grade-a">A</span> 90–100</span>
            <span><span class="grade-badge grade-b">B</span> 80–89</span>
            <span><span class="grade-badge grade-c">C</span> 70–79</span>
            <span><span class="grade-badge grade-d">D</span> 60–69</span>
            <span><span class="grade-badge grade-f">F</span> &lt; 60</span>
        </footer>
    </div>
</body>
</html>
