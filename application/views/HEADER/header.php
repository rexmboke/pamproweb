<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo) ? htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') . ' - ' : ''; ?>Laboratorio TecNM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tecnm-primary: #14532d;
            --tecnm-primary-dark: #0f3f22;
        }
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-tecnm {
            background-color: var(--tecnm-primary);
        }
        .navbar-tecnm .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            font-size: 0.92rem;
            border-radius: 0.375rem;
            padding: 0.45rem 0.7rem;
            white-space: nowrap;
        }
        .navbar-tecnm .nav-link:hover,
        .navbar-tecnm .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.16);
        }
        .btn-tecnm {
            --bs-btn-color: #fff;
            --bs-btn-bg: var(--tecnm-primary);
            --bs-btn-border-color: var(--tecnm-primary);
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: var(--tecnm-primary-dark);
            --bs-btn-hover-border-color: var(--tecnm-primary-dark);
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: var(--tecnm-primary-dark);
            --bs-btn-active-border-color: var(--tecnm-primary-dark);
        }
        .text-tecnm {
            color: var(--tecnm-primary) !important;
        }
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.5rem rgba(15, 23, 42, 0.06);
        }
        .table thead th {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #475569;
            background-color: #f8fafc;
        }
        @media print {
            body { background-color: #ffffff !important; }
            .no-print, .navbar, footer { display: none !important; }
            .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
            .container, .container-xl { max-width: 100% !important; padding: 0 !important; }
        }
    </style>
</head>
<body>
