# CS85 Module 2A - T-Shirt Price Engine

This project completes Module 2 Assignment 2A for CS85 PHP Programming.

## Files

- `module2a/price_engine.php` - Part A implementation using simple `if` statements only.
- `module2a/price_engine_refactored.php` - Part B entry point that delegates pricing to domain classes.
- `config/order.php` - Test order configuration.
- `src/Domain/Order` - Order data model.
- `src/Domain/Pricing` - Pricing rules, line items, quote totals, and money formatting.
- `src/Application` - Use case that turns configuration into a price quote.
- `src/Presentation` and `templates` - View model and HTML receipt template.
- `index.php` - A small project landing page that links to both assignment pages.
- `scripts/verify-pricing.php` - Fast pricing smoke checks for important rule combinations.

## Local URLs

If the folder is served directly by Laravel Herd or another local PHP server:

```text
http://cs85_module2a.test/module2a/price_engine.php
http://cs85_module2a.test/module2a/price_engine_refactored.php
```

## Quick Start

From the project folder, run:

```bash
chmod +x scripts/start-server.sh
./scripts/start-server.sh
```

Then open:

```text
http://127.0.0.1:8085/module2a/price_engine_refactored.php
```

Use the form on the page to choose size, color, customization, and first name. After pressing `Calculate Price`, the page shows the original order inputs and the final price breakdown.

If port `8085` is already busy, the script will automatically try the next available port and print the correct links.

To use a different port:

```bash
PORT=8090 ./scripts/start-server.sh
```

To verify the pricing rules from the command line:

```bash
php scripts/verify-pricing.php
```

If your instructor expects the exact course URL from the assignment, copy the `module2a` folder into the web root for `cs85_projects.test` and use:

```text
http://cs85_projects.test/module2a/price_engine_refactored.php
```

## Test Values

Part A has its configuration block inside `module2a/price_engine.php`. The professional Part B version uses `config/order.php` as default values, then lets you test inputs through the browser form.

Change these values to test every rule:

- `S`, `M`, `L`, and `XL` sizes
- regular and premium colors
- customized and non-customized shirts
- first names with more than six letters for the long-name discount
