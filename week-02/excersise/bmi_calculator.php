<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 02 - Exercise 1: BMI Calculator
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506
 */

// Input variables
$height = 1.70; // meters
$weight = 65;   // kg

// Calculate BMI = weight / (height)^2
$bmi = $weight / ($height * $height);
$bmiFormatted = number_format($bmi, 2);

// Assessment based on BMI thresholds
if ($bmi < 18.5) {
    $category   = 'Underweight';
    $badgeClass = 'badge-underweight';
    $advice     = 'Your BMI is below the normal range. Consider a balanced, nutrient-rich diet.';
} elseif ($bmi < 25) {
    $category   = 'Normal';
    $badgeClass = 'badge-normal';
    $advice     = 'Great job! Your BMI is within the healthy weight range.';
} elseif ($bmi < 30) {
    $category   = 'Overweight';
    $badgeClass = 'badge-overweight';
    $advice     = 'Your BMI is slightly above the normal range. Regular exercise and mindful nutrition can help.';
} else {
    $category   = 'Obese';
    $badgeClass = 'badge-obese';
    $advice     = 'Your BMI is in the obese range. Consider consulting a healthcare professional for guidance.';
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
    <title>BMI Calculator — Week 02 Exercise 1</title>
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

        .metrics {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }

        .metric-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
        }

        .metric-label {
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 600;
        }

        .metric-value {
            font-size: 1.4rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 4px;
        }

        .result-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            text-align: center;
            margin-bottom: 24px;
        }

        .bmi-number {
            font-size: 2.6rem;
            font-weight: 800;
            color: #1e40af;
            line-height: 1.1;
            margin: 6px 0 12px;
        }

        .badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.92rem;
            margin-bottom: 10px;
        }

        .badge-underweight { background: #e0f2fe; color: #0369a1; }
        .badge-normal      { background: #dcfce7; color: #15803d; }
        .badge-overweight  { background: #fef3c7; color: #b45309; }
        .badge-obese       { background: #fee2e2; color: #b91c1c; }

        .advice {
            font-size: 0.92rem;
            color: #475569;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        th, td {
            padding: 10px 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            font-weight: 600;
        }

        tr.active-row {
            background: #eff6ff;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <main class="card">
        <header class="card-header">
            <h1>BMI Calculator</h1>
            <p>INS3064 &bull; Week 02 — Exercise 1</p>
        </header>

        <section class="card-body">
            <div class="metrics">
                <div class="metric-box">
                    <div class="metric-label">Height</div>
                    <div class="metric-value"><?= number_format($height, 2) ?> m</div>
                </div>
                <div class="metric-box">
                    <div class="metric-label">Weight</div>
                    <div class="metric-value"><?= number_format($weight, 1) ?> kg</div>
                </div>
            </div>

            <div class="result-box">
                <div class="metric-label">Your Body Mass Index (BMI)</div>
                <div class="bmi-number"><?= e($bmiFormatted) ?></div>
                <span class="badge <?= e($badgeClass) ?>"><?= e($category) ?></span>
                <p class="advice"><?= e($advice) ?></p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>BMI Range</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="<?= $category === 'Underweight' ? 'active-row' : '' ?>">
                        <td>Underweight</td>
                        <td>&lt; 18.5</td>
                    </tr>
                    <tr class="<?= $category === 'Normal' ? 'active-row' : '' ?>">
                        <td>Normal</td>
                        <td>18.5 – 24.9</td>
                    </tr>
                    <tr class="<?= $category === 'Overweight' ? 'active-row' : '' ?>">
                        <td>Overweight</td>
                        <td>25.0 – 29.9</td>
                    </tr>
                    <tr class="<?= $category === 'Obese' ? 'active-row' : '' ?>">
                        <td>Obese</td>
                        <td>&ge; 30.0</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
