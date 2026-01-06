<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Firma XYZ - Rejestr Użytkowników')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
            text-decoration: none;
        }

        .navbar-menu {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .navbar-menu a {
            color: #333;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .navbar-menu a:hover {
            background-color: #667eea;
            color: white;
        }

        .navbar-menu form {
            margin: 0;
        }

        .navbar-menu button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .navbar-menu button:hover {
            background-color: #c82333;
        }

        .container {
            flex: 1;
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
            width: 100%;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5568d3;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        table th,
        table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        table tr:hover {
            background-color: #f8f9fa;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .badge-admin {
            background-color: #dc3545;
            color: white;
        }

        .badge-manager {
            background-color: #ffc107;
            color: #212529;
        }

        .badge-employee {
            background-color: #28a745;
            color: white;
        }

        .badge-active {
            background-color: #28a745;
            color: white;
        }

        .badge-inactive {
            background-color: #6c757d;
            color: white;
        }

        .text-center {
            text-align: center;
        }

        .mb-3 {
            margin-bottom: 1rem;
        }

        .mt-3 {
            margin-top: 1rem;
        }

        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .gap-2 {
            gap: 0.5rem;
        }

        h1, h2, h3 {
            color: #333;
            margin-bottom: 1.5rem;
        }

        /* Pagination styles */
        nav[role="navigation"] {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }

        nav[role="navigation"] svg {
            width: 16px;
            height: 16px;
        }

        /* Hide Previous/Next buttons completely */
        nav[role="navigation"] a[rel="prev"],
        nav[role="navigation"] a[rel="next"],
        nav[role="navigation"] span[rel="prev"],
        nav[role="navigation"] span[rel="next"] {
            display: none !important;
        }

        nav[role="navigation"] a,
        nav[role="navigation"] span {
            padding: 0.5rem 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
        }

        nav[role="navigation"] a:hover {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
        }

        nav[role="navigation"] span[aria-current="page"] {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
        }

        nav[role="navigation"] span[aria-disabled="true"] {
            opacity: 0.5;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .navbar-content {
                flex-direction: column;
                gap: 1rem;
            }

            .navbar-menu {
                flex-wrap: wrap;
                justify-content: center;
            }

            table {
                font-size: 0.875rem;
            }

            table th,
            table td {
                padding: 0.5rem;
            }
        }
    </style>
    @yield('extra-css')
</head>
<body>
    @auth
    <nav class="navbar">
        <div class="navbar-content">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isManager() ? route('manager.dashboard') : route('employee.dashboard')) }}" class="navbar-brand">
                Firma XYZ
            </a>
            <div class="navbar-menu">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('users.index') }}">Użytkownicy</a>
                    <a href="{{ route('work-hours.index') }}">Godziny pracy</a>
                @elseif(auth()->user()->isManager())
                    <a href="{{ route('manager.dashboard') }}">Dashboard</a>
                    <a href="{{ route('work-hours.index') }}">Godziny pracy</a>
                    <a href="{{ route('work-hours.monthly-summary') }}">Raporty</a>
                @else
                    <a href="{{ route('employee.dashboard') }}">Mój Dashboard</a>
                    <a href="{{ route('employee.work-hours') }}">Moje godziny</a>
                @endif
                
                <span style="color: #666;">{{ auth()->user()->name }}</span>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Wyloguj</button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
