<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

        :root {
            --color-1: #39AC9F;
            --color-2: #3DB5A9;
            --color-3: #28C1A3;
            --color-4: #3FC787;
            --color-5: #3DC7AE;
            --primary: #3FC787;
            --primary-dark: #34A672;
            --primary-light: #5FD99D;
            --primary-color: #24c38a;
            --nav-bg-color: #f9fafb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f9fafb;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(63, 199, 135, 0.3);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #374151;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(63, 199, 135, 0.1);
        }

        .alert {
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid var(--primary);
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        nav {
            background-color: var(--nav-bg-color);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            padding: 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        nav .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        nav .logo {
            font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont,
                "Segoe UI", sans-serif;
            font-weight: 400;
            font-size: 24px;
            letter-spacing: 0.02em;
            color: var(--primary-color);
            text-decoration: none;
            margin-left: 0;
        }

        nav a {
            font-size: 14px;
            color: #111827;
            text-decoration: none;
            padding: 4px 0;
            margin-left: 20px;
            transition: color 0.2s;
        }

        nav a:hover {
            color: var(--primary-color);
            opacity: 1;
        }

        nav .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            font-family: system-ui, -apple-system, BlinkMacSystemFont,
                "Segoe UI", sans-serif;
        }

        nav .user-name {
            opacity: 0.9;
            font-size: 14px;
            color: #111827;
        }

        nav .logout-btn {
            margin-left: 0;
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            background: white;
            font-size: 13px;
            cursor: pointer;
            color: #111827;
            transition: all 0.2s;
        }

        nav .logout-btn:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            padding: 24px;
            margin-bottom: 20px;
            transition: all 0.3s;
            border: 1px solid #f0f0f0;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-yellow {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-green {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-red {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .stat-card {
            text-align: center;
        }

        .stat-card h4 {
            color: #6b7280;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .stat-card .number {
            font-size: 36px;
            font-weight: 700;
            color: var(--primary);
            margin: 10px 0;
        }

        .stat-card a {
            color: var(--primary);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }

        .stat-card a:hover {
            text-decoration: underline;
        }
    </style>
    @stack('styles')
</head>

<body>


        @include('layouts.navigation')


    <main style="padding: 40px 0;">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')

        </div>

    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.5.2/flowbite.min.js"></script>

    @stack('scripts')
</body>

</html>
