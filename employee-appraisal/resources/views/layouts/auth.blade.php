<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Auth') - Employee Appraisal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(96, 165, 250, .45), transparent 34%),
                linear-gradient(135deg, #0f2f78 0%, #1d4ed8 48%, #38bdf8 100%);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .auth-card {
            border: 0;
            border-radius: 24px;
            box-shadow: 0 26px 70px rgba(15, 23, 42, .28);
        }

        .auth-logo {
            width: 56px;
            height: 56px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: #1d4ed8;
            color: #fff;
            font-size: 24px;
        }

        .form-control,
        .form-select,
        .btn,
        .input-group-text {
            border-radius: 12px;
        }

        .input-group .form-control {
            border-start-start-radius: 0;
            border-end-start-radius: 0;
        }

        .input-group .input-group-text {
            border-start-end-radius: 0;
            border-end-end-radius: 0;
        }
    </style>
</head>
<body>
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>
</html>
