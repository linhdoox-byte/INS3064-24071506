<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 02 - Exercise 3: Find Prime Numbers (Challenge)
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506
 */

/**
 * Check whether a given integer is a prime number.
 *
 * @param int $n
 * @return bool
 */
function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }
    if ($n === 2) {
        return true;
    }
    if ($n % 2 === 0) {
        return false;
    }

    $limit = (int) sqrt($n);
    for ($i = 3; $i <= $limit; $i += 2) {
        if ($n % $i === 0) {
            return false;
        }
    }

    return true;
}

// Find all prime numbers from 1 to 100
$primes = [];
for ($num = 1; $num <= 100; $num++) {
    if (isPrime($num)) {
        $primes[] = $num;
    }
}
$primeCount = count($primes);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers (1–100) — Week 02 Exercise 3</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 100%);
            color: #1e293b;
            min-height: 100vh;
            padding: 36px 20px;
            line-height: 1.6;
        }

        .container {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
            color: #ffffff;
            padding: 28px 32px;
            text-align: center;
        }

        .header h1 {
            font-size: 1.75rem;
            margin-bottom: 4px;
        }

        .header p {
            font-size: 0.94rem;
            opacity: 0.9;
        }

        .body {
            padding: 28px 32px;
        }

        .summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 22px;
            font-size: 0.95rem;
        }

        .count-pill {
            background: #eef2ff;
            color: #4338ca;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
        }

        .section-title {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .prime-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 28px;
        }

        .prime-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            height: 36px;
            padding: 0 10px;
            border-radius: 10px;
            background: #4f46e5;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .number-grid {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 6px;
        }

        .cell {
            padding: 8px 4px;
            text-align: center;
            border-radius: 8px;
            font-size: 0.88rem;
            background: #f1f5f9;
            color: #94a3b8;
            border: 1px solid #e2e8f0;
        }

        .cell.is-prime {
            background: #eef2ff;
            color: #3730a3;
            border-color: #a5b4fc;
            font-weight: 700;
        }

        @media (max-width: 600px) {
            .body, .header {
                padding-left: 18px;
                padding-right: 18px;
            }

            .number-grid {
                grid-template-columns: repeat(5, 1fr);
            }
        }
    </style>
</head>
<body>
    <main class="container">
        <header class="header">
            <h1>Prime Numbers (1 to 100)</h1>
            <p>INS3064 &bull; Week 02 — Exercise 3 (Challenge)</p>
        </header>

        <section class="body">
            <div class="summary">
                <span>All prime numbers between <strong>1</strong> and <strong>100</strong> using <code>isPrime($n)</code></span>
                <span class="count-pill">Total: <?= $primeCount ?> primes</span>
            </div>

            <h2 class="section-title">Prime Numbers List</h2>
            <div class="prime-list">
                <?php foreach ($primes as $prime): ?>
                    <span class="prime-badge"><?= $prime ?></span>
                <?php endforeach; ?>
            </div>

            <h2 class="section-title">Number Grid (1 – 100)</h2>
            <div class="number-grid">
                <?php for ($n = 1; $n <= 100; $n++): ?>
                    <div class="cell <?= isPrime($n) ? 'is-prime' : '' ?>">
                        <?= $n ?>
                    </div>
                <?php endfor; ?>
            </div>
        </section>
    </main>
</body>
</html>
