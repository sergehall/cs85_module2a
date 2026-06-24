<?php

declare(strict_types=1);

use Cs85\Module2A\Application\QuoteTShirtOrder;
use Cs85\Module2A\Domain\Pricing\TShirtPriceCalculator;

require_once dirname(__DIR__) . '/bootstrap/autoload.php';

$quoteOrder = new QuoteTShirtOrder(new TShirtPriceCalculator());

$cases = [
    [
        'name' => 'XL premium customized standard-length name',
        'config' => [
            'size' => 'XL',
            'color' => 'Sunset Orange',
            'is_customized' => true,
            'customer_first_name' => 'Sergio',
        ],
        'expected_cents' => 3500,
    ],
    [
        'name' => 'L standard color customized long name',
        'config' => [
            'size' => 'L',
            'color' => 'Black',
            'is_customized' => true,
            'customer_first_name' => 'Sergioo',
        ],
        'expected_cents' => 2825,
    ],
    [
        'name' => 'M premium color no customization',
        'config' => [
            'size' => 'M',
            'color' => 'Ocean Blue',
            'is_customized' => false,
            'customer_first_name' => 'Alex',
        ],
        'expected_cents' => 2450,
    ],
];

foreach ($cases as $case) {
    $quote = $quoteOrder->handle($case['config']);
    $actualCents = $quote->totalCents();

    if ($actualCents !== $case['expected_cents']) {
        echo "FAIL: {$case['name']} expected {$case['expected_cents']} but received {$actualCents}" . PHP_EOL;
        exit(1);
    }

    echo "PASS: {$case['name']}" . PHP_EOL;
}

echo "All pricing checks passed." . PHP_EOL;
