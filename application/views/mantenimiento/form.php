<?php
    $es_edicion = ($modo === 'editar' && !empty($mantenimiento));
    $accion = $es_edicion ? 'mantenimiento/editar/' . (int) $mantenimiento['id_mantenimiento'] : 'mantenimiento/crear';
    $fmt = function ($dt) {
        if (empty($dt)) return '';
        return date('Y-m-d\TH:i', strtotime($dt));
    };

    $val_equipo = set_value('id_equipo', $es_edicion ? $mantenimiento['id_equipo'] : '');
    $val_falla = set_value('tipo_falla', $es_edicion ? $mantenimiento['tipo_falla'] : '');
    $val_desc = set_value('descripcion', $es_edicion ? $mantenimiento['descripcion'] : '');
    $val_estatus = set_value('estatus', $es_edicion ? $mantenimiento['estatus'] : 'en_revision');
    $val_tecnico = set_value('tecnico_responsable', $es_edicion ? (string) $mantenimiento['tecnico_responsable'] : '');
    $val_obs = set_value('observaciones', $es_edicion ? (string) $mantenimiento['observaciones'] : '');
    $val_f_rep = set_value('fecha_reporte', $es_edicion ? $fmt($mantenimiento['fecha_reporte']) : date('Y-m-d\TH:i'));
    $val_f_res = set_value('fecha_resolucion', $es_edicion ? $fmt($mantenimiento['fecha_resolucion']) : '');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="h4 fw-bold mb-0">
        <i class="bi bi-tools text-tecnm me-2"></i>
        <?php echo $es_edicion ? 'Editar Mantenimiento #' . (int) $mantenimiento['id_mantenimiento'] : 'Nuevo Reporte de Mantenimiento'; ?>
    </h2>
    <a href="<?php echo site_url('mantenimiento'); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Volver al listado
    </a>
</div>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger" role="alert"><?php echo validation_errors('<div>', '</div>'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-4">
        <?php echo form_open($accion); ?>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="id_equipo" class="form-label fw-semibold">Equipo</label>
                    <select class="form-select" id="id_equipo" name="id_equipo" required>
                        <option value="">-- Selecciona un equipo --</option>
                        <?php foreach ($equipos as $eq): ?>
                            <option value="<?php echo (int) $eq['id_equipo']; ?>" <?php echo ((string) $val_equipo === (string) $eq['id_equipo']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($eq['codigo_inventario'] . ' - ' . $eq['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label for="tipo_falla" class="form-label fw-semibold">Tipo de falla</label>
                    <input type="text" class="form-control" id="tipo_falla" name="tipo_falla"
                           value="<?php echo htmlspecialchars($val_falla, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Ej. No enciende, pantalla rota, batería dañada" required>
                </div>

                <div class="col-12 col-md-4">
                    <label for="estatus" class="form-label fw-semibold">Estatus</label>
                    <select class="form-select" id="estatus" name="estatus" required>
                        <option value="en_revision" <?php echo ($val_estatus === 'en_revision') ? 'selected' : ''; ?>>En revisión</option>
                        <option value="en_reparacion" <?php echo ($val_estatus === 'en_reparacion') ? 'selected' : ''; ?>>En reparación</option>
                        <option value="reparado" <?php echo ($val_estatus === 'reparado') ? 'selected' : ''; ?>>Reparado (Disponible)</option>
                        <option value="no_funciona" <?php echo ($val_estatus === 'no_funciona') ? 'selected' : ''; ?>>Ya no funciona (Dar de baja)</option>
                    </select>
                    <div class="form-text">Si seleccionas "Ya no funciona", el equipo pasará automáticamente a estado de Baja.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="tecnico_responsable" class="form-label fw-semibold">Técnico responsable</label>
                    <input type="text" class="form-control" id="tecnico_responsable" name="tecnico_responsable"
                           value="<?php echo htmlspecialchars($val_tecnico, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Nombre del técnico">
                </div>

                <div class="col-12 col-md-4">
                    <label for="fecha_reporte" class="form-label fw-semibold">Fecha de reporte</label>
                    <input type="datetime-local" class="form-control" id="fecha_reporte" name="fecha_reporte"
                           value="<?php echo htmlspecialchars($val_f_rep, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <?php if ($es_edicion): ?>
                    <div class="col-12 col-md-4">
                        <label for="fecha_resolucion" class="form-label fw-semibold">Fecha de resolución (opcional)</label>
                        <input type="datetime-local" class="form-control" id="fecha_resolucion" name="fecha_resolucion"
                               value="<?php echo htmlspecialchars($val_f_res, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                <?php endif; ?>

                <div class="col-12">
                    <label for="descripcion" class="form-label fw-semibold">Descripción de la falla</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required
                              placeholder="Detalla el problema encontrado en el equipo"><?php echo htmlspecialchars($val_desc, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="col-12">
                    <label for="observaciones" class="form-label fw-semibold">Observaciones / diagnóstico (opcional)</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="2"
                              placeholder="Refacciones necesarias o motivo por el cual ya no funciona"><?php echo htmlspecialchars($val_obs, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-tecnm">
                    <i class="bi bi-check-lg me-1"></i> <?php echo $es_edicion ? 'Actualizar registro' : 'Guardar registro'; ?>
                </button>
                <a href="<?php echo site_url('mantenimiento'); ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
