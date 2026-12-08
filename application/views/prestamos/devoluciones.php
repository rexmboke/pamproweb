<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-box-arrow-in-left text-tecnm me-2"></i>Procesar Devoluciones</h2>
        <p class="text-muted small mb-0">Registra la entrega de equipos con préstamos activos</p>
    </div>
    <a href="<?php echo site_url('prestamos'); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-list-ul me-1"></i> Ver todos los préstamos
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Equipo</th>
                    <th>Solicitante</th>
                    <th>Préstamo</th>
                    <th>Devolución estimada</th>
                    <th class="text-end pe-3">Falla y acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($prestamos_activos)): ?>
                    <?php foreach ($prestamos_activos as $p): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold"><?php echo htmlspecialchars($p['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($p['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td>
                                <div class="fw-medium"><?php echo htmlspecialchars($p['nombre_solicitante'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted">No. control: <?php echo htmlspecialchars($p['no_control'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td class="small"><?php echo htmlspecialchars($p['fecha_prestamo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="small"><?php echo htmlspecialchars($p['fecha_devolucion_estimada'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-end pe-3">
                                <?php echo form_open('prestamos/procesar_devolucion', ['class' => 'd-inline-flex align-items-center gap-3 flex-wrap justify-content-end']); ?>
                                    <input type="hidden" name="id_prestamo" value="<?php echo (int) $p['id_prestamo']; ?>">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="checkbox" name="reporta_falla" value="1" id="falla_<?php echo (int) $p['id_prestamo']; ?>">
                                        <label class="form-check-label small" for="falla_<?php echo (int) $p['id_prestamo']; ?>">Reporta falla</label>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-check2-circle me-1"></i> Devolver
                                    </button>
                                <?php echo form_close(); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-check-circle fs-3 d-block mb-1 text-success"></i>
                            No hay préstamos activos pendientes de devolución.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
