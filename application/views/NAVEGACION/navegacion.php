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
