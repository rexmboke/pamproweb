<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-bar-chart-line text-tecnm me-2"></i>Reporte de Préstamos de Equipo</h2>
        <p class="text-muted small mb-0">Filtra el historial de préstamos e imprime el reporte</p>
    </div>
    <button type="button" class="btn btn-dark no-print" onclick="window.print();">
        <i class="bi bi-printer me-1"></i> Imprimir reporte
    </button>
</div>

<?php $this->load->view('reportes/_tabs', ['tab_reporte' => isset($tab_reporte) ? $tab_reporte : 'prestamos']); ?>

<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="get" action="<?php echo site_url('reportes/prestamos'); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-lg-2">
                <label for="fecha_inicio" class="form-label small fw-semibold">Fecha inicio</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="<?php echo htmlspecialchars((string) $filtros['fecha_inicio'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="col-12 col-sm-6 col-lg-2">
                <label for="fecha_fin" class="form-label small fw-semibold">Fecha fin</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="<?php echo htmlspecialchars((string) $filtros['fecha_fin'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="solicitante" class="form-label small fw-semibold">Solicitante / No. control</label>
                <input type="text" class="form-control" id="solicitante" name="solicitante" value="<?php echo htmlspecialchars((string) $filtros['solicitante'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nombre o matrícula">
            </div>

            <div class="col-12 col-sm-6 col-lg-2">
                <label for="estatus" class="form-label small fw-semibold">Estatus</label>
                <select class="form-select" id="estatus" name="estatus">
                    <option value="">Todos</option>
                    <option value="activo" <?php echo ($filtros['estatus'] === 'activo') ? 'selected' : ''; ?>>Activo</option>
                    <option value="devuelto" <?php echo ($filtros['estatus'] === 'devuelto') ? 'selected' : ''; ?>>Devuelto</option>
                    <option value="retrasado" <?php echo ($filtros['estatus'] === 'retrasado') ? 'selected' : ''; ?>>Retrasado</option>
                </select>
            </div>

            <div class="col-12 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-tecnm flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filtrar
                </button>
                <a href="<?php echo site_url('reportes/prestamos'); ?>" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <div class="card border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Total de préstamos consultados</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?php echo (int) $total_registros; ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card border-start border-4 border-danger h-100">
            <div class="card-body">
                <div class="text-danger small fw-semibold">Indicador de devoluciones tardías</div>
                <div class="fs-3 fw-bold text-danger mt-1"><?php echo (int) $devoluciones_tardias; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Equipo</th>
                    <th>Solicitante</th>
                    <th>Fecha préstamo</th>
                    <th>Estimada</th>
                    <th>Devolución real</th>
                    <th>Estatus</th>
                    <th class="pe-3">Indicador tardía</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($prestamos)): ?>
                    <?php foreach ($prestamos as $row): ?>
                        <?php
                            $clase_est = 'text-bg-secondary';
                            if ($row['estatus_prestamo'] === 'activo') $clase_est = 'text-bg-primary';
                            elseif ($row['estatus_prestamo'] === 'devuelto') $clase_est = 'text-bg-success';
                            elseif ($row['estatus_prestamo'] === 'retrasado') $clase_est = 'text-bg-danger';
                        ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold"><?php echo htmlspecialchars($row['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($row['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td>
                                <div class="fw-medium"><?php echo htmlspecialchars($row['nombre_solicitante'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted">No. control: <?php echo htmlspecialchars($row['no_control'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td class="small"><?php echo htmlspecialchars($row['fecha_prestamo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="small"><?php echo htmlspecialchars($row['fecha_devolucion_estimada'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="small"><?php echo !empty($row['fecha_devolucion_real']) ? htmlspecialchars($row['fecha_devolucion_real'], ENT_QUOTES, 'UTF-8') : '<span class="text-muted">Pendiente</span>'; ?></td>
                            <td><span class="badge <?php echo $clase_est; ?> text-capitalize"><?php echo htmlspecialchars($row['estatus_prestamo'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td class="pe-3">
                                <?php if (!empty($row['devolucion_tardia'])): ?>
                                    <span class="badge text-bg-danger">Devolución tardía</span>
                                <?php else: ?>
                                    <span class="badge text-bg-success">A tiempo / Sin retraso</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            No se encontraron préstamos con los filtros seleccionados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
