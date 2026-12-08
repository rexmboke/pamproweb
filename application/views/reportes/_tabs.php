<ul class="nav nav-pills mb-4 gap-2 no-print">
    <li class="nav-item">
        <a class="nav-link <?php echo ($tab_reporte === 'existencias') ? 'active bg-primary' : 'bg-white border text-dark'; ?>" href="<?php echo site_url('reportes/existencias'); ?>">
            <i class="bi bi-box-seam me-1"></i> Existencias
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo ($tab_reporte === 'movimientos') ? 'active bg-primary' : 'bg-white border text-dark'; ?>" href="<?php echo site_url('reportes/movimientos'); ?>">
            <i class="bi bi-arrow-down-up me-1"></i> Entradas y Salidas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo ($tab_reporte === 'mantenimiento') ? 'active bg-primary' : 'bg-white border text-dark'; ?>" href="<?php echo site_url('reportes/mantenimiento'); ?>">
            <i class="bi bi-tools me-1"></i> Mantenimiento y Bajas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo ($tab_reporte === 'prestamos') ? 'active bg-primary' : 'bg-white border text-dark'; ?>" href="<?php echo site_url('reportes/prestamos'); ?>">
            <i class="bi bi-arrow-left-right me-1"></i> Préstamos
        </a>
    </li>
</ul>
