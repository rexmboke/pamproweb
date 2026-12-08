<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-tools text-tecnm me-2"></i>Reporte de Mantenimiento y Bajas</h2>
        <p class="text-muted small mb-0">Equipos con fallas, reparados o marcados porque ya no funcionan</p>
    </div>
    <button type="button" class="btn btn-dark no-print" onclick="window.print();">
        <i class="bi bi-printer me-1"></i> Imprimir reporte
    </button>
</div>

<?php $this->load->view('reportes/_tabs', ['tab_reporte' => $tab_reporte]); ?>

<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="get" action="<?php echo site_url('reportes/mantenimiento'); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label for="buscar" class="form-label small fw-semibold">Buscar</label>
                <input type="text" class="form-control" id="buscar" name="buscar" value="<?php echo htmlspecialchars((string) $filtros['buscar'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Código, equipo, falla o técnico">
            </div>
            <div class="col-12 col-md-4">
                <label for="estatus" class="form-label small fw-semibold">Estatus</label>
                <select class="form-select" id="estatus" name="estatus">
                    <option value="">Todos</option>
                    <option value="en_revision" <?php echo ($filtros['estatus'] === 'en_revision') ? 'selected' : ''; ?>>En revisión</option>
                    <option value="en_reparacion" <?php echo ($filtros['estatus'] === 'en_reparacion') ? 'selected' : ''; ?>>En reparación</option>
                    <option value="reparado" <?php echo ($filtros['estatus'] === 'reparado') ? 'selected' : ''; ?>>Reparado</option>
                    <option value="no_funciona" <?php echo ($filtros['estatus'] === 'no_funciona') ? 'selected' : ''; ?>>Ya no funciona (Baja)</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-tecnm flex-fill"><i class="bi bi-funnel me-1"></i> Filtrar</button>
                <a href="<?php echo site_url('reportes/mantenimiento'); ?>" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Total de reportes</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?php echo (int) $total_registros; ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="text-warning-emphasis small fw-semibold">Pendientes en taller</div>
                <div class="fs-3 fw-bold text-warning-emphasis mt-1"><?php echo (int) $pendientes; ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-start border-4 border-danger h-100">
            <div class="card-body">
                <div class="text-danger small fw-semibold">Ya no funcionan (Baja)</div>
                <div class="fs-3 fw-bold text-danger mt-1"><?php echo (int) $no_funcionan; ?></div>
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
                    <th>Falla</th>
                    <th>Técnico</th>
                    <th>Fecha reporte</th>
                    <th>Fecha resolución</th>
                    <th class="pe-3">Estatus</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($mantenimientos)): ?>
                    <?php foreach ($mantenimientos as $m): ?>
                        <?php
                            $badge = 'text-bg-secondary';
                            $etiqueta = $m['estatus'];
                            if ($m['estatus'] === 'en_revision') { $badge = 'text-bg-warning'; $etiqueta = 'En revisión'; }
                            elseif ($m['estatus'] === 'en_reparacion') { $badge = 'text-bg-primary'; $etiqueta = 'En reparación'; }
                            elseif ($m['estatus'] === 'reparado') { $badge = 'text-bg-success'; $etiqueta = 'Reparado'; }
                            elseif ($m['estatus'] === 'no_funciona') { $badge = 'text-bg-danger'; $etiqueta = 'Ya no funciona'; }
                        ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold"><?php echo htmlspecialchars($m['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($m['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td>
                                <div><?php echo htmlspecialchars($m['tipo_falla'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($m['descripcion'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td class="small"><?php echo !empty($m['tecnico_responsable']) ? htmlspecialchars($m['tecnico_responsable'], ENT_QUOTES, 'UTF-8') : 'Sin asignar'; ?></td>
                            <td class="small"><?php echo htmlspecialchars($m['fecha_reporte'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="small"><?php echo !empty($m['fecha_resolucion']) ? htmlspecialchars($m['fecha_resolucion'], ENT_QUOTES, 'UTF-8') : '<span class="text-muted">Pendiente</span>'; ?></td>
                            <td class="pe-3"><span class="badge <?php echo $badge; ?>"><?php echo $etiqueta; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron registros de mantenimiento.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
