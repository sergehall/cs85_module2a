# CS85 Module 2A - T-Shirt Price Engine

This project completes Module 2 Assignment 2A for CS85 PHP Programming.

## Files

- `module2a/price_engine.php` - Part A implementation using simple `if` statements only.
- `module2a/price_engine_refactored.php` - Part B refactor using `if/elseif/else` and compound operators where they improve readability.
- `index.php` - A small project landing page that links to both assignment pages.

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

If port `8085` is already busy, the script will automatically try the next available port and print the correct links.

To use a different port:

```bash
PORT=8090 ./scripts/start-server.sh
```

If your instructor expects the exact course URL from the assignment, copy the `module2a` folder into the web root for `cs85_projects.test` and use:

```text
http://cs85_projects.test/module2a/price_engine_refactored.php
```

## Test Values

The configuration block at the top of each PHP file can be changed to test every rule:

- `S`, `M`, `L`, and `XL` sizes
- regular and premium colors
- customized and non-customized shirts
- first names with more than six letters for the long-name discount
