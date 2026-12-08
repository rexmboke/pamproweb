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
<?php
    $nav_actual = isset($nav_actual) ? $nav_actual : '';
    $rol_sesion = (string) $this->session->userdata('rol');
    $nombre_sesion = (string) $this->session->userdata('nombre');
?>
<nav class="navbar navbar-expand-xl navbar-dark navbar-tecnm shadow-sm sticky-top no-print">
    <div class="container-xl">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 me-3" href="<?php echo site_url('equipos'); ?>">
            <i class="bi bi-pc-display-horizontal"></i>
            <span>Laboratorio TecNM</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Mostrar menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto mb-2 mb-xl-0 gap-xl-1">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($nav_actual === 'equipos') ? 'active' : ''; ?>" href="<?php echo site_url('equipos'); ?>">
                        <i class="bi bi-box-seam me-1"></i> Equipos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($nav_actual === 'categorias') ? 'active' : ''; ?>" href="<?php echo site_url('categorias'); ?>">
                        <i class="bi bi-tags me-1"></i> Categorías
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($nav_actual === 'entradas') ? 'active' : ''; ?>" href="<?php echo site_url('movimientos/entradas'); ?>">
                        <i class="bi bi-box-arrow-in-down me-1"></i> Entradas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($nav_actual === 'salidas') ? 'active' : ''; ?>" href="<?php echo site_url('movimientos/salidas'); ?>">
                        <i class="bi bi-box-arrow-up me-1"></i> Salidas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($nav_actual === 'mantenimiento') ? 'active' : ''; ?>" href="<?php echo site_url('mantenimiento'); ?>">
                        <i class="bi bi-tools me-1"></i> Mantenimiento
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo in_array($nav_actual, ['prestamos', 'devoluciones'], TRUE) ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-arrow-left-right me-1"></i> Préstamos
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo site_url('prestamos'); ?>"><i class="bi bi-list-ul me-2"></i>Listado de Préstamos</a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('prestamos/registrar'); ?>"><i class="bi bi-plus-circle me-2"></i>Registrar Préstamo</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('prestamos/procesar_devolucion'); ?>"><i class="bi bi-box-arrow-in-left me-2"></i>Devoluciones</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($nav_actual === 'reportes') ? 'active' : ''; ?>" href="<?php echo site_url('reportes'); ?>">
                        <i class="bi bi-bar-chart-line me-1"></i> Reportes
                    </a>
                </li>
                <?php if ($rol_sesion === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($nav_actual === 'usuarios') ? 'active' : ''; ?>" href="<?php echo site_url('usuarios'); ?>">
                            <i class="bi bi-people me-1"></i> Usuarios
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2 text-white flex-wrap">
                <span class="small d-flex align-items-center gap-2">
                    <i class="bi bi-person-circle fs-5"></i>
                    <span><?php echo htmlspecialchars($nombre_sesion, ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="badge text-bg-light text-uppercase"><?php echo htmlspecialchars($rol_sesion, ENT_QUOTES, 'UTF-8'); ?></span>
                </span>
                <a class="btn btn-danger btn-sm ms-xl-2" href="<?php echo site_url('auth/logout'); ?>">
                    <i class="bi bi-box-arrow-right me-1"></i> Salir
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="container-xl py-4 flex-grow-1">
    <?php if ($this->session->flashdata('exito')): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 no-print" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <div><?php echo htmlspecialchars($this->session->flashdata('exito'), ENT_QUOTES, 'UTF-8'); ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 no-print" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?php echo htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8'); ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_formulario)): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 no-print" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?php echo htmlspecialchars($error_formulario, ENT_QUOTES, 'UTF-8'); ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>
