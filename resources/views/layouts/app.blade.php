<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Menu workspace') | Menu workspace</title>
    <style>
        :root {
            color-scheme: light;
            --page: oklch(0.97 0.012 84);
            --surface: oklch(0.995 0.008 84);
            --surface-muted: oklch(0.945 0.016 84);
            --ink: oklch(0.25 0.025 80);
            --muted: oklch(0.53 0.02 80);
            --line: oklch(0.88 0.018 80);
            --accent: oklch(0.43 0.075 145);
            --accent-hover: oklch(0.36 0.075 145);
            --danger: oklch(0.5 0.13 25);
            --focus: oklch(0.62 0.11 145);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", system-ui, sans-serif;
            color: var(--ink);
            background: var(--page);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
        }

        a {
            color: inherit;
        }

        button,
        input,
        select {
            font: inherit;
        }

        :focus-visible {
            outline: 3px solid var(--focus);
            outline-offset: 3px;
        }

        .site-header {
            border-bottom: 1px solid var(--line);
            background: var(--surface);
        }

        .header-inner,
        .shell {
            width: min(1120px, calc(100% - 40px));
            margin-inline: auto;
        }

        .header-inner {
            display: flex;
            min-height: 72px;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            color: var(--accent);
            font-size: 0.9rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-decoration: none;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .main-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .main-nav a {
            padding: 9px 11px;
            border-radius: 7px;
            color: var(--muted);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
        }

        .main-nav a:hover,
        .main-nav a[aria-current="page"] {
            background: var(--surface-muted);
            color: var(--ink);
        }

        .main-nav-form {
            display: flex;
        }

        .main-nav-form .button {
            min-height: 38px;
            border: 0;
            background: transparent;
            color: var(--muted);
        }

        .main-nav-form .button:hover {
            background: var(--surface-muted);
            color: var(--ink);
        }

        .shell {
            padding-block: 42px 72px;
        }

        .page-header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 24px;
        }

        .eyebrow {
            margin: 0 0 8px;
            color: var(--accent);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.13em;
            text-transform: uppercase;
        }

        h1,
        h2,
        h3,
        p {
            margin-top: 0;
        }

        h1 {
            margin-bottom: 0;
            font-size: clamp(1.9rem, 4vw, 2.65rem);
            letter-spacing: -0.045em;
            line-height: 1.08;
        }

        h2 {
            margin-bottom: 18px;
            font-size: 1.12rem;
            letter-spacing: -0.015em;
        }

        h3 {
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .page-description,
        .muted,
        .table-meta {
            color: var(--muted);
        }

        .page-description {
            max-width: 64ch;
            margin: 10px 0 0;
            line-height: 1.55;
        }

        .page-actions,
        .button-row,
        .inline-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
        }

        .button {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 7px;
            cursor: pointer;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 160ms ease-out, border-color 160ms ease-out, color 160ms ease-out;
        }

        .button-primary {
            background: var(--accent);
            color: var(--surface);
        }

        .button-primary:hover {
            background: var(--accent-hover);
        }

        .button-secondary {
            border-color: var(--line);
            background: var(--surface);
            color: var(--ink);
        }

        .button-secondary:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .button-danger {
            min-height: 36px;
            padding: 7px 10px;
            background: transparent;
            color: var(--danger);
        }

        .button-danger:hover {
            background: oklch(0.96 0.025 25);
        }

        .panel {
            padding: 24px;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: var(--surface);
        }

        .panel + .panel {
            margin-top: 22px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .data-table th,
        .data-table td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }

        .data-table th {
            color: var(--muted);
            font-size: 0.74rem;
            font-weight: 750;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .data-table td {
            font-size: 0.92rem;
        }

        .data-table tr:last-child td {
            border-bottom: 0;
        }

        .table-link {
            color: var(--accent);
            font-weight: 700;
            text-decoration-thickness: 1px;
            text-underline-offset: 3px;
        }

        .form-grid {
            display: grid;
            gap: 18px;
            max-width: 620px;
        }

        .form-field {
            display: grid;
            gap: 7px;
        }

        .form-field label {
            font-size: 0.88rem;
            font-weight: 700;
        }

        .form-control {
            width: 100%;
            min-height: 43px;
            padding: 9px 11px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: var(--surface);
            color: var(--ink);
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .field-hint {
            color: var(--muted);
            font-size: 0.82rem;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 4px;
        }

        .inline-form {
            display: inline;
            margin: 0;
        }

        .notice {
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid var(--line);
            border-radius: 9px;
            background: var(--surface);
            font-size: 0.92rem;
        }

        .notice-success {
            border-color: oklch(0.82 0.055 145);
            background: oklch(0.96 0.025 145);
            color: oklch(0.32 0.07 145);
        }

        .notice-error {
            border-color: oklch(0.84 0.07 25);
            background: oklch(0.97 0.025 25);
            color: var(--danger);
        }

        .notice ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .empty-state {
            padding: 35px 16px;
            color: var(--muted);
            text-align: center;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 26px;
            margin: 0;
        }

        .detail-grid div {
            padding-bottom: 14px;
            border-bottom: 1px solid var(--line);
        }

        .detail-grid dt {
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 0.75rem;
            font-weight: 750;
            letter-spacing: 0.07em;
            text-transform: uppercase;
        }

        .detail-grid dd {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
        }

        .badge {
            display: inline-flex;
            padding: 4px 8px;
            border-radius: 999px;
            background: var(--surface-muted);
            color: var(--ink);
            font-size: 0.78rem;
            font-weight: 650;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(250px, 0.75fr);
            align-items: start;
            gap: 22px;
        }

        .cart-row,
        .menu-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 12px 18px;
            padding-block: 16px;
            border-top: 1px solid var(--line);
        }

        .menu-section {
            margin-top: 22px;
        }

        .menu-row {
            grid-template-columns: minmax(0, 1fr) auto auto;
            align-items: center;
        }

        .line-total,
        .menu-price {
            white-space: nowrap;
        }

        .cart-actions {
            grid-column: 1 / -1;
            justify-content: space-between;
        }

        .cart-actions,
        .quantity-form,
        .add-form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .quantity-input {
            width: 74px;
            min-height: 38px;
            padding: 7px 9px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: var(--surface);
            color: var(--ink);
        }

        .summary-panel {
            position: sticky;
            top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding-block: 12px;
            border-top: 1px solid var(--line);
        }

        .summary-total {
            font-size: 1.06rem;
            font-weight: 750;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        @media (max-width: 760px) {
            .header-inner,
            .shell {
                width: min(100% - 28px, 640px);
            }

            .header-inner {
                align-items: flex-start;
                flex-direction: column;
                justify-content: center;
                gap: 8px;
                padding-block: 14px;
            }

            .main-nav {
                margin-inline: -8px;
            }

            .shell {
                padding-top: 30px;
            }

            .cart-layout {
                grid-template-columns: 1fr;
            }

            .summary-panel {
                position: static;
                grid-row: 1;
            }
        }

        @media (max-width: 520px) {
            .page-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .panel {
                padding: 18px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .cart-row {
                grid-template-columns: minmax(0, 1fr);
            }

            .menu-row {
                grid-template-columns: minmax(0, 1fr) auto;
            }

            .add-form {
                grid-column: 1 / -1;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('menuitems.index') }}">Menu workspace</a>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="{{ route('menuitems.index') }}" @if (request()->routeIs('menuitems.*')) aria-current="page" @endif>Menu items</a>
                <a href="{{ route('sections.index') }}" @if (request()->routeIs('sections.*')) aria-current="page" @endif>Sections</a>
                <a href="{{ route('employees.index') }}" @if (request()->routeIs('employees.*')) aria-current="page" @endif>Employees</a>
                <a href="{{ route('cart.index') }}" @if (request()->routeIs('cart.*')) aria-current="page" @endif>Cart</a>
                @guest('employee')
                    <a href="{{ route('employees.login') }}" @if (request()->routeIs('employees.login')) aria-current="page" @endif>Employee login</a>
                @endguest
                @auth('employee')
                    <form class="main-nav-form" action="{{ route('employees.logout') }}" method="POST">
                        @csrf
                        <button class="button" type="submit">Employee logout</button>
                    </form>
                @endauth
                @guest('customer')
                    <a href="{{ route('customer.login') }}" @if (request()->routeIs('customer.login')) aria-current="page" @endif>Customer login</a>
                @endguest
                @auth('customer')
                    <form class="main-nav-form" action="{{ route('customer.logout') }}" method="POST">
                        @csrf
                        <button class="button" type="submit">Customer logout</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="shell">
        @if (session('success'))
            <div class="notice notice-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="notice notice-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="notice notice-error" role="alert">
                <strong>Please check the details below.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
