<?php
    $es_entrada = ($tipo === 'entrada');
    $ruta_actual = $es_entrada ? 'movimientos/entradas' : 'movimientos/salidas';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0">
            <i class="bi bi-<?php echo $es_entrada ? 'box-arrow-in-down text-success' : 'box-arrow-up text-danger'; ?> me-2"></i>
            <?php echo $es_entrada ? 'Registro de Entradas' : 'Registro de Salidas'; ?>
        </h2>
        <p class="text-muted small mb-0">
            <?php echo $es_entrada ? 'Ingresos de equipos y reposición de existencias en almacén' : 'Egresos, consumos o entregas que descuentan existencias del inventario'; ?>
        </p>
    </div>
    <a href="<?php echo site_url('movimientos/crear/' . $tipo); ?>" class="btn <?php echo $es_entrada ? 'btn-success' : 'btn-danger'; ?>">
        <i class="bi bi-plus-lg me-1"></i> <?php echo $es_entrada ? 'Nueva entrada' : 'Nueva salida'; ?>
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <div class="card border-start border-4 <?php echo $es_entrada ? 'border-success' : 'border-danger'; ?> h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Total de <?php echo $es_entrada ? 'entradas' : 'salidas'; ?> registradas</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?php echo (int) $total_registros; ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="text-primary small fw-semibold">Unidades totales <?php echo $es_entrada ? 'ingresadas' : 'retiradas'; ?></div>
                <div class="fs-3 fw-bold text-primary mt-1"><?php echo (int) $total_unidades; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?php echo site_url($ruta_actual); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="buscar" class="form-label small fw-semibold">Buscar</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control" id="buscar" name="buscar"
                           value="<?php echo htmlspecialchars((string) $filtros['buscar'], ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Equipo, motivo o responsable">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label for="fecha_inicio" class="form-label small fw-semibold">Desde</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="<?php echo htmlspecialchars((string) $filtros['fecha_inicio'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="col-6 col-md-2">
                <label for="fecha_fin" class="form-label small fw-semibold">Hasta</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="<?php echo htmlspecialchars((string) $filtros['fecha_fin'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-tecnm flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filtrar
                </button>
                <a href="<?php echo site_url($ruta_actual); ?>" class="btn btn-outline-secondary">Limpiar</a>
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
                    <th>Fecha</th>
                    <th>Equipo / Producto</th>
                    <th class="text-center">Cantidad</th>
                    <th class="text-center">Stock actual</th>
                    <th>Motivo</th>
                    <th>Responsable</th>
                    <th class="text-end pe-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($movimientos)): ?>
                    <?php foreach ($movimientos as $m): ?>
                        <tr>
                            <td class="ps-3 text-muted">#<?php echo (int) $m['id_movimiento']; ?></td>
                            <td class="small"><?php echo htmlspecialchars($m['fecha_movimiento'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <div class="fw-semibold"><?php echo htmlspecialchars($m['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($m['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td class="text-center">
                                <span class="badge <?php echo $es_entrada ? 'text-bg-success' : 'text-bg-danger'; ?> fs-6">
                                    <?php echo $es_entrada ? '+' : '-'; ?><?php echo (int) $m['cantidad']; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge text-bg-light border text-dark"><?php echo (int) $m['existencias_actuales']; ?> uds.</span>
                            </td>
                            <td>
                                <div><?php echo htmlspecialchars($m['motivo'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php if (!empty($m['observaciones'])): ?>
                                    <small class="text-muted"><?php echo htmlspecialchars($m['observaciones'], ENT_QUOTES, 'UTF-8'); ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?php echo htmlspecialchars($m['responsable'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?php echo site_url('movimientos/editar/' . (int) $m['id_movimiento']); ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square me-1"></i>Editar
                                    </a>
                                    <?php echo form_open('movimientos/eliminar/' . (int) $m['id_movimiento'], ['class' => 'd-inline', 'onsubmit' => "return confirm('¿Seguro que deseas eliminar este movimiento? Se revertirá el ajuste en existencias.');"]); ?>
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
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            No hay <?php echo $es_entrada ? 'entradas' : 'salidas'; ?> registradas.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
