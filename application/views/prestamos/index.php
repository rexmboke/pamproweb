<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-arrow-left-right text-tecnm me-2"></i>Gestión de Préstamos</h2>
        <p class="text-muted small mb-0">Consulta, registra, edita y controla los préstamos de equipos</p>
    </div>
    <a href="<?php echo site_url('prestamos/registrar'); ?>" class="btn btn-tecnm">
        <i class="bi bi-plus-lg me-1"></i> Nuevo préstamo
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?php echo site_url('prestamos'); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label for="buscar" class="form-label small fw-semibold">Buscar préstamo</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control" id="buscar" name="buscar"
                           value="<?php echo htmlspecialchars((string) $filtros['buscar'], ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Solicitante, no. control o equipo">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <label for="estatus" class="form-label small fw-semibold">Estatus</label>
                <select class="form-select" id="estatus" name="estatus">
                    <option value="">Todos</option>
                    <option value="activo" <?php echo ($filtros['estatus'] === 'activo') ? 'selected' : ''; ?>>Activo</option>
                    <option value="devuelto" <?php echo ($filtros['estatus'] === 'devuelto') ? 'selected' : ''; ?>>Devuelto</option>
                    <option value="retrasado" <?php echo ($filtros['estatus'] === 'retrasado') ? 'selected' : ''; ?>>Retrasado</option>
                </select>
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-tecnm flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filtrar
                </button>
                <a href="<?php echo site_url('prestamos'); ?>" class="btn btn-outline-secondary">Limpiar</a>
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
                    <th>Solicitante</th>
                    <th>Préstamo</th>
                    <th>Devolución estimada</th>
                    <th>Estatus</th>
                    <th class="text-end pe-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($prestamos)): ?>
                    <?php foreach ($prestamos as $p): ?>
                        <?php
                            $clase_badge = 'text-bg-secondary';
                            if ($p['estatus_prestamo'] === 'activo') $clase_badge = 'text-bg-primary';
                            elseif ($p['estatus_prestamo'] === 'devuelto') $clase_badge = 'text-bg-success';
                            elseif ($p['estatus_prestamo'] === 'retrasado') $clase_badge = 'text-bg-danger';
                        ?>
                        <tr>
                            <td class="ps-3 text-muted">#<?php echo (int) $p['id_prestamo']; ?></td>
                            <td>
                                <div class="fw-semibold"><?php echo htmlspecialchars($p['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($p['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td>
                                <div class="fw-medium"><?php echo htmlspecialchars($p['nombre_solicitante'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted">No. control: <?php echo htmlspecialchars($p['no_control'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td class="small"><?php echo htmlspecialchars($p['fecha_prestamo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="small"><?php echo htmlspecialchars($p['fecha_devolucion_estimada'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><span class="badge <?php echo $clase_badge; ?> text-capitalize"><?php echo htmlspecialchars($p['estatus_prestamo'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?php echo site_url('prestamos/editar/' . (int) $p['id_prestamo']); ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square me-1"></i>Editar
                                    </a>
                                    <?php echo form_open('prestamos/eliminar/' . (int) $p['id_prestamo'], ['class' => 'd-inline', 'onsubmit' => "return confirm('¿Seguro que deseas eliminar el préstamo #" . (int) $p['id_prestamo'] . "?');"]); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash me-1"></i>Eliminar
                                        </button>
                                    <?php echo form_close(); ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            No se encontraron préstamos registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
