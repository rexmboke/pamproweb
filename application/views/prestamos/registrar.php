<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="h4 fw-bold mb-0"><i class="bi bi-plus-circle text-tecnm me-2"></i>Registrar Nuevo Préstamo</h2>
    <a href="<?php echo site_url('prestamos'); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Volver al listado
    </a>
</div>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger" role="alert"><?php echo validation_errors('<div>', '</div>'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-4">
        <?php echo form_open('prestamos/registrar'); ?>
            <div class="mb-3">
                <label for="id_equipo" class="form-label fw-semibold">Equipo disponible</label>
                <select class="form-select" id="id_equipo" name="id_equipo" required>
                    <option value="">-- Selecciona un equipo disponible --</option>
                    <?php foreach ($equipos_disponibles as $eq): ?>
                        <option value="<?php echo (int) $eq['id_equipo']; ?>" <?php echo set_select('id_equipo', $eq['id_equipo']); ?>>
                            <?php echo htmlspecialchars($eq['codigo_inventario'] . ' - ' . $eq['nombre_equipo'] . ' (' . $eq['categoria'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($equipos_disponibles)): ?>
                    <div class="form-text text-danger">No hay equipos con estado "disponible" en este momento.</div>
                <?php endif; ?>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="no_control" class="form-label fw-semibold">Número de control</label>
                    <input type="text" class="form-control" id="no_control" name="no_control" value="<?php echo set_value('no_control'); ?>" placeholder="Ej. 21120455" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="nombre_solicitante" class="form-label fw-semibold">Nombre del solicitante</label>
                    <input type="text" class="form-control" id="nombre_solicitante" name="nombre_solicitante" value="<?php echo set_value('nombre_solicitante'); ?>" placeholder="Nombre completo" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="fecha_prestamo" class="form-label fw-semibold">Fecha y hora de préstamo</label>
                    <input type="datetime-local" class="form-control" id="fecha_prestamo" name="fecha_prestamo" value="<?php echo set_value('fecha_prestamo', date('Y-m-d\TH:i')); ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="fecha_devolucion_estimada" class="form-label fw-semibold">Fecha y hora de devolución estimada</label>
                    <input type="datetime-local" class="form-control" id="fecha_devolucion_estimada" name="fecha_devolucion_estimada" value="<?php echo set_value('fecha_devolucion_estimada'); ?>" required>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-tecnm">
                    <i class="bi bi-check-lg me-1"></i> Registrar préstamo
                </button>
                <a href="<?php echo site_url('prestamos'); ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
