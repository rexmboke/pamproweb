<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-arrow-down-up text-tecnm me-2"></i>Reporte de Entradas y Salidas</h2>
        <p class="text-muted small mb-0">Historial completo de movimientos de inventario</p>
    </div>
    <button type="button" class="btn btn-dark no-print" onclick="window.print();">
        <i class="bi bi-printer me-1"></i> Imprimir reporte
    </button>
</div>

<?php $this->load->view('reportes/_tabs', ['tab_reporte' => $tab_reporte]); ?>

<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="get" action="<?php echo site_url('reportes/movimientos'); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-lg-2">
                <label for="tipo" class="form-label small fw-semibold">Tipo</label>
                <select class="form-select" id="tipo" name="tipo">
                    <option value="">Todos</option>
                    <option value="entrada" <?php echo ($filtros['tipo'] === 'entrada') ? 'selected' : ''; ?>>Entradas</option>
                    <option value="salida" <?php echo ($filtros['tipo'] === 'salida') ? 'selected' : ''; ?>>Salidas</option>
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <label for="fecha_inicio" class="form-label small fw-semibold">Desde</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="<?php echo htmlspecialchars((string) $filtros['fecha_inicio'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="col-6 col-lg-2">
                <label for="fecha_fin" class="form-label small fw-semibold">Hasta</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="<?php echo htmlspecialchars((string) $filtros['fecha_fin'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="col-12 col-lg-3">
                <label for="buscar" class="form-label small fw-semibold">Buscar</label>
                <input type="text" class="form-control" id="buscar" name="buscar" value="<?php echo htmlspecialchars((string) $filtros['buscar'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Equipo, motivo o responsable">
            </div>
            <div class="col-12 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-tecnm flex-fill"><i class="bi bi-funnel me-1"></i> Filtrar</button>
                <a href="<?php echo site_url('reportes/movimientos'); ?>" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Movimientos consultados</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?php echo (int) $total_registros; ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="text-success small fw-semibold">Unidades ingresadas (Entradas)</div>
                <div class="fs-3 fw-bold text-success mt-1">+<?php echo (int) $unidades_entrada; ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-start border-4 border-danger h-100">
            <div class="card-body">
                <div class="text-danger small fw-semibold">Unidades retiradas (Salidas)</div>
                <div class="fs-3 fw-bold text-danger mt-1">-<?php echo (int) $unidades_salida; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Fecha</th>
                    <th>Tipo</th>
                    <th>Equipo / Producto</th>
                    <th class="text-center">Cantidad</th>
                    <th>Motivo</th>
                    <th class="pe-3">Responsable</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($movimientos)): ?>
                    <?php foreach ($movimientos as $m): ?>
                        <?php $es_ent = ($m['tipo'] === 'entrada'); ?>
                        <tr>
                            <td class="ps-3 small"><?php echo htmlspecialchars($m['fecha_movimiento'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><span class="badge <?php echo $es_ent ? 'text-bg-success' : 'text-bg-danger'; ?> text-capitalize"><?php echo htmlspecialchars($m['tipo'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td>
                                <div class="fw-semibold"><?php echo htmlspecialchars($m['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($m['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td class="text-center fw-bold <?php echo $es_ent ? 'text-success' : 'text-danger'; ?>">
                                <?php echo $es_ent ? '+' : '-'; ?><?php echo (int) $m['cantidad']; ?>
                            </td>
                            <td><?php echo htmlspecialchars($m['motivo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="pe-3 small"><?php echo htmlspecialchars($m['responsable'], ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No hay movimientos registrados con los filtros seleccionados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
