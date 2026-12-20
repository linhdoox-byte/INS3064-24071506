<?php
/**
 * INS3064 - Multimedia Design and Web Development
 * Week 03 - Exercise 2: Simple Calculator Form
 *
 * Author: Do Thuy Linh
 * Student ID: 24071506
 */

$num1Input = '';
$num2Input = '';
$operation = 'add';

$result     = null;
$expression = '';
$error      = '';

$operations = [
    'add' => ['label' => 'Addition (+)',       'symbol' => '+'],
    'sub' => ['label' => 'Subtraction (−)',    'symbol' => '−'],
    'mul' => ['label' => 'Multiplication (×)', 'symbol' => '×'],
    'div' => ['label' => 'Division (÷)',       'symbol' => '÷'],
    'mod' => ['label' => 'Modulus (%)',        'symbol' => '%'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1Input = trim($_POST['num1'] ?? '');
    $num2Input = trim($_POST['num2'] ?? '');
    $operation = $_POST['operation'] ?? 'add';

    if ($num1Input === '' || $num2Input === '') {
        $error = 'Please enter both numbers.';
    } elseif (!is_numeric($num1Input) || !is_numeric($num2Input)) {
        $error = 'Both inputs must be valid numbers.';
    } elseif (!array_key_exists($operation, $operations)) {
        $error = 'Invalid operation selected.';
    } else {
        $a = (float) $num1Input;
        $b = (float) $num2Input;

        switch ($operation) {
            case 'add':
                $result = $a + $b;
                break;
            case 'sub':
                $result = $a - $b;
                break;
            case 'mul':
                $result = $a * $b;
                break;
            case 'div':
                if ($b == 0.0) {
                    $error = 'Cannot divide by zero.';
                } else {
                    $result = $a / $b;
                }
                break;
            case 'mod':
                if ($b == 0.0) {
                    $error = 'Cannot calculate modulus by zero.';
                } else {
                    $result = fmod($a, $b);
                }
                break;
        }

        if ($error === '' && $result !== null) {
            $symbol = $operations[$operation]['symbol'];
            $formattedResult = rtrim(rtrim(number_format($result, 6, '.', ''), '0'), '.');
            if ($formattedResult === '-0') {
                $formattedResult = '0';
            }
            $expression = "{$num1Input} {$symbol} {$num2Input} = {$formattedResult}";
        }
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
    <title>Calculator Form — Week 03 Exercise 2</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #ede9fe 100%);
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
            max-width: 480px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #4f46e5 0%, #0ea5e9 100%);
            color: #ffffff;
            padding: 26px 28px;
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

        input[type="number"],
        select {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.96rem;
            font-family: inherit;
            color: #0f172a;
            background: #ffffff;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px 18px;
            background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
        }

        button[type="submit"]:hover {
            opacity: 0.92;
        }

        .result-box {
            margin-top: 22px;
            padding: 18px;
            border-radius: 12px;
            text-align: center;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
        }

        .result-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #4338ca;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .result-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1e1b4b;
            word-break: break-word;
        }

        .error-box {
            margin-top: 20px;
            padding: 14px 16px;
            border-radius: 12px;
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            font-weight: 500;
            text-align: center;
        }
    </style>
</head>
<body>
    <main class="card">
        <header class="card-header">
            <h1>Simple Calculator</h1>
            <p>INS3064 &bull; Week 03 — Exercise 2</p>
        </header>

        <section class="card-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="num1">First Number</label>
                    <input
                        type="number"
                        step="any"
                        id="num1"
                        name="num1"
                        value="<?= e($num1Input) ?>"
                        placeholder="Enter first number"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="operation">Operation</label>
                    <select id="operation" name="operation">
                        <?php foreach ($operations as $key => $op): ?>
                            <option value="<?= e($key) ?>" <?= $operation === $key ? 'selected' : '' ?>>
                                <?= e($op['label']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="num2">Second Number</label>
                    <input
                        type="number"
                        step="any"
                        id="num2"
                        name="num2"
                        value="<?= e($num2Input) ?>"
                        placeholder="Enter second number"
                        required
                    >
                </div>

                <button type="submit">Calculate</button>
            </form>

            <?php if ($error !== ''): ?>
                <div class="error-box"><?= e($error) ?></div>
            <?php elseif ($expression !== ''): ?>
                <div class="result-box">
                    <div class="result-label">Result</div>
                    <div class="result-value"><?= e($expression) ?></div>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
