<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CS85 Module 2A</title>
    <style>
        :root {
            --ink: #17202a;
            --graphite: #334155;
            --sky: #0ea5e9;
            --teal: #14b8a6;
            --gold: #f5b841;
            --coral: #f9736b;
            --paper: #ffffff;
            --mist: #f6f8fb;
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

        main {
            width: min(100%, 760px);
            padding: 40px;
            border: 1px solid rgba(23, 32, 42, 0.12);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 24px 60px rgba(23, 32, 42, 0.14);
        }

        .eyebrow {
            margin: 0 0 12px;
            color: var(--teal);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(2.25rem, 7vw, 4.4rem);
            line-height: 1.02;
        }

        p {
            margin: 18px 0 0;
            color: var(--graphite);
            font-size: 1.08rem;
            line-height: 1.65;
        }

        nav {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 32px;
        }

        a {
            min-height: 108px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 18px;
            border: 1px solid rgba(23, 32, 42, 0.12);
            border-radius: 8px;
            color: var(--ink);
            text-decoration: none;
            background: var(--paper);
            transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease;
        }

        a:hover {
            transform: translateY(-2px);
            border-color: rgba(14, 165, 233, 0.42);
            box-shadow: 0 14px 30px rgba(23, 32, 42, 0.12);
        }

        strong {
            color: var(--coral);
            font-size: 1.1rem;
        }

        span {
            margin-top: 6px;
            color: var(--graphite);
        }

        @media (max-width: 640px) {
            body {
                padding: 20px;
            }

            main {
                padding: 28px;
            }

            nav {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main>
        <p class="eyebrow">CS85 PHP Programming</p>
        <h1>T-Shirt Price Engine</h1>
        <p>Module 2A demonstrates the same pricing rules twice: first as a simple nested draft, then as a cleaner refactor.</p>

        <nav aria-label="Assignment pages">
            <a href="module2a/price_engine.php">
                <strong>Part A</strong>
                <span>Simple if-statement draft</span>
            </a>
            <a href="module2a/price_engine_refactored.php">
                <strong>Part B</strong>
                <span>Readable refactored version</span>
            </a>
        </nav>
    </main>
</body>
</html>
