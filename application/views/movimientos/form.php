<?php
    $es_entrada = ($tipo === 'entrada');
    $es_edicion = ($modo === 'editar' && !empty($movimiento));
    $ruta_volver = $es_entrada ? 'movimientos/entradas' : 'movimientos/salidas';
    $accion = $es_edicion ? 'movimientos/editar/' . (int) $movimiento['id_movimiento'] : 'movimientos/crear/' . $tipo;

    $fmt = function ($dt) {
        if (empty($dt)) return date('Y-m-d\TH:i');
        return date('Y-m-d\TH:i', strtotime($dt));
    };

    $val_equipo = set_value('id_equipo', $es_edicion ? $movimiento['id_equipo'] : '');
    $val_cantidad = set_value('cantidad', $es_edicion ? $movimiento['cantidad'] : '1');
    $val_motivo = set_value('motivo', $es_edicion ? $movimiento['motivo'] : '');
    $val_resp = set_value('responsable', $es_edicion ? $movimiento['responsable'] : (string) $this->session->userdata('nombre'));
    $val_obs = set_value('observaciones', $es_edicion ? (string) $movimiento['observaciones'] : '');
    $val_fecha = set_value('fecha_movimiento', $es_edicion ? $fmt($movimiento['fecha_movimiento']) : date('Y-m-d\TH:i'));
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="h4 fw-bold mb-0">
        <i class="bi bi-<?php echo $es_entrada ? 'box-arrow-in-down text-success' : 'box-arrow-up text-danger'; ?> me-2"></i>
        <?php
            if ($es_edicion) echo ($es_entrada ? 'Editar Entrada #' : 'Editar Salida #') . (int) $movimiento['id_movimiento'];
            else echo $es_entrada ? 'Registrar Nueva Entrada' : 'Registrar Nueva Salida';
        ?>
    </h2>
    <a href="<?php echo site_url($ruta_volver); ?>" class="btn btn-outline-secondary">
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
                <div class="col-12 col-md-8">
                    <label for="id_equipo" class="form-label fw-semibold">Equipo / Producto</label>
                    <select class="form-select" id="id_equipo" name="id_equipo" required>
                        <option value="">-- Selecciona un equipo --</option>
                        <?php foreach ($equipos as $eq): ?>
                            <option value="<?php echo (int) $eq['id_equipo']; ?>" <?php echo ((string) $val_equipo === (string) $eq['id_equipo']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($eq['codigo_inventario'] . ' - ' . $eq['nombre_equipo'] . ' (Existencias: ' . (int) $eq['existencias'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="cantidad" class="form-label fw-semibold">Cantidad</label>
                    <input type="number" min="1" class="form-control" id="cantidad" name="cantidad"
                           value="<?php echo htmlspecialchars($val_cantidad, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="motivo" class="form-label fw-semibold">Motivo</label>
                    <input type="text" class="form-control" id="motivo" name="motivo"
                           value="<?php echo htmlspecialchars($val_motivo, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="<?php echo $es_entrada ? 'Ej. Compra nueva, reposición, devolución de proveedor' : 'Ej. Asignación a laboratorio, consumo en práctica, traslado'; ?>" required>
                </div>

                <div class="col-12 col-md-3">
                    <label for="responsable" class="form-label fw-semibold">Responsable</label>
                    <input type="text" class="form-control" id="responsable" name="responsable"
                           value="<?php echo htmlspecialchars($val_resp, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="col-12 col-md-3">
                    <label for="fecha_movimiento" class="form-label fw-semibold">Fecha y hora</label>
                    <input type="datetime-local" class="form-control" id="fecha_movimiento" name="fecha_movimiento"
                           value="<?php echo htmlspecialchars($val_fecha, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="col-12">
                    <label for="observaciones" class="form-label fw-semibold">Observaciones (opcional)</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3"
                              placeholder="Notas adicionales, folio de factura o detalles del movimiento"><?php echo htmlspecialchars($val_obs, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn <?php echo $es_entrada ? 'btn-success' : 'btn-danger'; ?>">
                    <i class="bi bi-check-lg me-1"></i>
                    <?php echo $es_edicion ? 'Actualizar movimiento' : ($es_entrada ? 'Guardar entrada' : 'Guardar salida'); ?>
                </button>
                <a href="<?php echo site_url($ruta_volver); ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
