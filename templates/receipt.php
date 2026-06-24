<?php

declare(strict_types=1);

use Cs85\Module2A\Presentation\ReceiptViewModel;

/** @var ReceiptViewModel $viewModel */
/** @var string $pageTitle */
/** @var string $eyebrow */

$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$orderSummary = $viewModel->orderSummary();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $escape($pageTitle); ?></title>
    <style>
        :root {
            --ink: #17202a;
            --graphite: #334155;
            --teal: #14b8a6;
            --gold: #f5b841;
            --success: #16a34a;
            --paper: #ffffff;
            --line: rgba(23, 32, 42, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 32px;
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #eef7fb 0%, #f8fbf7 48%, #fff5ee 100%);
        }

        .receipt {
            width: min(100%, 540px);
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 24px 60px rgba(23, 32, 42, 0.14);
        }

        .receipt-header {
            padding: 28px 28px 22px;
            color: var(--paper);
            background: linear-gradient(135deg, var(--ink), #0f766e);
        }

        .eyebrow {
            margin: 0 0 10px;
            color: var(--gold);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(2rem, 7vw, 3.2rem);
            line-height: 1.04;
        }

        .meta {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            padding: 18px 28px;
            background: #f8fafc;
            border-bottom: 1px solid var(--line);
        }

        .meta div {
            min-width: 0;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--paper);
        }

        .meta span {
            display: block;
            color: var(--graphite);
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .meta strong {
            display: block;
            margin-top: 4px;
            overflow-wrap: anywhere;
            font-size: 0.98rem;
        }

        .receipt-body {
            padding: 24px 28px 28px;
        }

        ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        li {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 13px 0;
            border-bottom: 1px solid rgba(23, 32, 42, 0.1);
            color: var(--graphite);
        }

        li span:last-child {
            color: var(--ink);
            font-weight: 800;
            white-space: nowrap;
        }

        .discount span:last-child {
            color: #0f766e;
        }

        .total-row {
            margin-top: 18px;
            padding: 18px;
            border: 1px solid rgba(22, 163, 74, 0.28);
            border-radius: 8px;
            background: #f0fdf4;
        }

        .total-row li {
            padding: 0;
            border: 0;
        }

        .total {
            color: var(--success);
            font-size: 1.4rem;
            font-weight: 900;
        }

        @media (max-width: 560px) {
            body {
                padding: 18px;
            }

            .receipt-header,
            .receipt-body,
            .meta {
                padding-left: 20px;
                padding-right: 20px;
            }

            .meta {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="receipt">
    <div class="receipt-header">
        <p class="eyebrow"><?= $escape($eyebrow); ?></p>
        <h1>Order Summary</h1>
    </div>

    <section class="meta" aria-label="Order configuration">
        <div>
            <span>Size</span>
            <strong><?= $escape($orderSummary['size']); ?></strong>
        </div>
        <div>
            <span>Color</span>
            <strong><?= $escape($orderSummary['color']); ?></strong>
        </div>
        <div>
            <span>Custom</span>
            <strong><?= $escape($orderSummary['customized']); ?></strong>
        </div>
    </section>

    <div class="receipt-body">
        <ul>
            <?php foreach ($viewModel->lineItems() as $lineItem): ?>
                <li class="<?= $lineItem['is_discount'] ? 'discount' : ''; ?>">
                    <span><?= $escape($lineItem['label']); ?></span>
                    <span><?= $escape($lineItem['amount']); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>

        <ul class="total-row">
            <li>
                <span class="total">Final Price</span>
                <span class="total"><?= $escape($viewModel->total()); ?></span>
            </li>
        </ul>
    </div>
</div>
</body>
</html>
