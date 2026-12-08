<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-tools text-tecnm me-2"></i>Listado de Mantenimiento y Bajas</h2>
        <p class="text-muted small mb-0">Seguimiento de equipos con fallas, en reparación o marcados porque ya no funcionan</p>
    </div>
    <a href="<?php echo site_url('mantenimiento/crear'); ?>" class="btn btn-tecnm">
        <i class="bi bi-plus-lg me-1"></i> Reportar falla / mantenimiento
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="text-warning-emphasis small fw-semibold">En revisión</div>
                <div class="fs-3 fw-bold text-warning-emphasis mt-1"><?php echo (int) $resumen['en_revision']; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="text-primary small fw-semibold">En reparación</div>
                <div class="fs-3 fw-bold text-primary mt-1"><?php echo (int) $resumen['en_reparacion']; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="text-success small fw-semibold">Reparados</div>
                <div class="fs-3 fw-bold text-success mt-1"><?php echo (int) $resumen['reparado']; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-start border-4 border-danger h-100">
            <div class="card-body">
                <div class="text-danger small fw-semibold">Ya no funciona (Baja)</div>
                <div class="fs-3 fw-bold text-danger mt-1"><?php echo (int) $resumen['no_funciona']; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?php echo site_url('mantenimiento'); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label for="buscar" class="form-label small fw-semibold">Buscar registro</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control" id="buscar" name="buscar"
                           value="<?php echo htmlspecialchars((string) $filtros['buscar'], ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Código, equipo, falla o técnico">
                </div>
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
                <button type="submit" class="btn btn-tecnm flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filtrar
                </button>
                <a href="<?php echo site_url('mantenimiento'); ?>" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Equipo</th>
                    <th>Falla / Diagnóstico</th>
                    <th>Técnico</th>
                    <th>Fecha reporte</th>
                    <th>Estatus</th>
                    <th class="text-end pe-3">Acciones</th>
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
                            <td class="ps-3 text-muted">#<?php echo (int) $m['id_mantenimiento']; ?></td>
                            <td>
                                <div class="fw-semibold"><?php echo htmlspecialchars($m['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($m['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td>
                                <div class="fw-medium"><?php echo htmlspecialchars($m['tipo_falla'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($m['descripcion'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td class="small"><?php echo !empty($m['tecnico_responsable']) ? htmlspecialchars($m['tecnico_responsable'], ENT_QUOTES, 'UTF-8') : '<span class="text-muted">Sin asignar</span>'; ?></td>
                            <td class="small">
                                <div><?php echo htmlspecialchars($m['fecha_reporte'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php if (!empty($m['fecha_resolucion'])): ?>
                                    <small class="text-muted">Resuelto: <?php echo htmlspecialchars($m['fecha_resolucion'], ENT_QUOTES, 'UTF-8'); ?></small>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge <?php echo $badge; ?>"><?php echo $etiqueta; ?></span></td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1 flex-wrap justify-content-end">
                                    <?php if (in_array($m['estatus'], ['en_revision', 'en_reparacion'], TRUE)): ?>
                                        <?php echo form_open('mantenimiento/marcar_estatus/' . (int) $m['id_mantenimiento'], ['class' => 'd-inline']); ?>
                                            <input type="hidden" name="estatus" value="reparado">
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Marcar como reparado">
                                                <i class="bi bi-check-lg"></i> Reparado
                                            </button>
                                        <?php echo form_close(); ?>

                                        <?php echo form_open('mantenimiento/marcar_estatus/' . (int) $m['id_mantenimiento'], ['class' => 'd-inline', 'onsubmit' => "return confirm('¿Confirmar que este equipo ya no funciona y darlo de baja?');"]); ?>
                                            <input type="hidden" name="estatus" value="no_funciona">
                                            <button type="submit" class="btn btn-sm btn-danger" title="Marcar que ya no funciona">
                                                <i class="bi bi-x-octagon"></i> No funciona
                                            </button>
                                        <?php echo form_close(); ?>
                                    <?php endif; ?>

                                    <a href="<?php echo site_url('mantenimiento/editar/' . (int) $m['id_mantenimiento']); ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <?php echo form_open('mantenimiento/eliminar/' . (int) $m['id_mantenimiento'], ['class' => 'd-inline', 'onsubmit' => "return confirm('¿Seguro que deseas eliminar este registro de mantenimiento?');"]); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php echo form_close(); ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-tools fs-3 d-block mb-1"></i>
                            No hay registros de mantenimiento con los filtros seleccionados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
