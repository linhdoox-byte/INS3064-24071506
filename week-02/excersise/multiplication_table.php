<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 02 - Exercise 2: Print Multiplication Table (2 to 9)
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table (2–9) — Week 02 Exercise 2</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
            color: #1e293b;
            min-height: 100vh;
            padding: 36px 20px;
            line-height: 1.5;
        }

        .wrapper {
            max-width: 1120px;
            margin: 0 auto;
        }

        .page-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-size: 2rem;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #475569;
            font-size: 0.96rem;
        }

        .table-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        thead th {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            padding: 14px 10px;
            font-size: 0.95rem;
            font-weight: 700;
            text-align: center;
            border-right: 1px solid rgba(255, 255, 255, 0.15);
        }

        thead th:last-child {
            border-right: none;
        }

        tbody td {
            padding: 11px 10px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #f1f5f9;
            font-size: 0.92rem;
            white-space: nowrap;
        }

        tbody td:last-child {
            border-right: none;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr:hover {
            background: #eff6ff;
        }

        .result {
            font-weight: 700;
            color: #1d4ed8;
        }

        .footer-note {
            text-align: center;
            margin-top: 18px;
            font-size: 0.88rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <main class="wrapper">
        <header class="page-header">
            <h1>Multiplication Table (2 to 9)</h1>
            <p>INS3064 &bull; Week 02 — Exercise 2 (Generated with Nested Loops)</p>
        </header>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <?php for ($i = 2; $i <= 9; $i++): ?>
                            <th>Table of <?= $i ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($j = 1; $j <= 10; $j++): ?>
                        <tr>
                            <?php for ($i = 2; $i <= 9; $i++): ?>
                                <td>
                                    <?= $i ?> &times; <?= $j ?> = <span class="result"><?= $i * $j ?></span>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>

        <p class="footer-note">Using nested <code>for</code> loops: outer loop <code>1..10</code>, inner loop <code>2..9</code>.</p>
    </main>
</body>
</html>
