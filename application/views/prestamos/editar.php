<?php
    $fmt = function ($dt) {
        if (empty($dt)) return '';
        return date('Y-m-d\TH:i', strtotime($dt));
    };

    $val_equipo = set_value('id_equipo', $prestamo['id_equipo']);
    $val_control = set_value('no_control', $prestamo['no_control']);
    $val_solicitante = set_value('nombre_solicitante', $prestamo['nombre_solicitante']);
    $val_fecha_p = set_value('fecha_prestamo', $fmt($prestamo['fecha_prestamo']));
    $val_fecha_est = set_value('fecha_devolucion_estimada', $fmt($prestamo['fecha_devolucion_estimada']));
    $val_fecha_real = set_value('fecha_devolucion_real', $fmt($prestamo['fecha_devolucion_real']));
    $val_estatus = set_value('estatus_prestamo', $prestamo['estatus_prestamo']);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="h4 fw-bold mb-0"><i class="bi bi-pencil-square text-tecnm me-2"></i>Editar Préstamo #<?php echo (int) $prestamo['id_prestamo']; ?></h2>
    <a href="<?php echo site_url('prestamos'); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Volver al listado
    </a>
</div>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger" role="alert"><?php echo validation_errors('<div>', '</div>'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-4">
        <?php echo form_open('prestamos/editar/' . (int) $prestamo['id_prestamo']); ?>
            <div class="mb-3">
                <label for="id_equipo" class="form-label fw-semibold">Equipo</label>
                <select class="form-select" id="id_equipo" name="id_equipo" required>
                    <?php foreach ($equipos as $eq): ?>
                        <option value="<?php echo (int) $eq['id_equipo']; ?>" <?php echo ((int) $val_equipo === (int) $eq['id_equipo']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($eq['codigo_inventario'] . ' - ' . $eq['nombre_equipo'] . ' (' . $eq['categoria'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="no_control" class="form-label fw-semibold">Número de control</label>
                    <input type="text" class="form-control" id="no_control" name="no_control" value="<?php echo htmlspecialchars($val_control, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="nombre_solicitante" class="form-label fw-semibold">Nombre del solicitante</label>
                    <input type="text" class="form-control" id="nombre_solicitante" name="nombre_solicitante" value="<?php echo htmlspecialchars($val_solicitante, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="fecha_prestamo" class="form-label fw-semibold">Fecha y hora de préstamo</label>
                    <input type="datetime-local" class="form-control" id="fecha_prestamo" name="fecha_prestamo" value="<?php echo htmlspecialchars($val_fecha_p, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="fecha_devolucion_estimada" class="form-label fw-semibold">Fecha y hora de devolución estimada</label>
                    <input type="datetime-local" class="form-control" id="fecha_devolucion_estimada" name="fecha_devolucion_estimada" value="<?php echo htmlspecialchars($val_fecha_est, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="estatus_prestamo" class="form-label fw-semibold">Estatus del préstamo</label>
                    <select class="form-select" id="estatus_prestamo" name="estatus_prestamo" required>
                        <option value="activo" <?php echo ($val_estatus === 'activo') ? 'selected' : ''; ?>>Activo</option>
                        <option value="devuelto" <?php echo ($val_estatus === 'devuelto') ? 'selected' : ''; ?>>Devuelto</option>
                        <option value="retrasado" <?php echo ($val_estatus === 'retrasado') ? 'selected' : ''; ?>>Retrasado</option>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label for="fecha_devolucion_real" class="form-label fw-semibold">Fecha de devolución real (opcional)</label>
                    <input type="datetime-local" class="form-control" id="fecha_devolucion_real" name="fecha_devolucion_real" value="<?php echo htmlspecialchars($val_fecha_real, ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="form-text">Si el estatus es "activo" se limpia automáticamente.</div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-tecnm">
                    <i class="bi bi-check-lg me-1"></i> Actualizar préstamo
                </button>
                <a href="<?php echo site_url('prestamos'); ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
