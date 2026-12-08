<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-bar-chart-line text-tecnm me-2"></i>Reporte de Existencias e Inventario</h2>
        <p class="text-muted small mb-0">Resumen actual de existencias por producto, categoría y estado</p>
    </div>
    <button type="button" class="btn btn-dark no-print" onclick="window.print();">
        <i class="bi bi-printer me-1"></i> Imprimir reporte
    </button>
</div>

<?php $this->load->view('reportes/_tabs', ['tab_reporte' => $tab_reporte]); ?>

<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="get" action="<?php echo site_url('reportes/existencias'); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="buscar" class="form-label small fw-semibold">Buscar producto</label>
                <input type="text" class="form-control" id="buscar" name="buscar" value="<?php echo htmlspecialchars((string) $filtros['buscar'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Código o nombre">
            </div>
            <div class="col-12 col-md-3">
                <label for="id_categoria" class="form-label small fw-semibold">Categoría</label>
                <select class="form-select" id="id_categoria" name="id_categoria">
                    <option value="">Todas</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?php echo (int) $c['id_categoria']; ?>" <?php echo ((string) $filtros['id_categoria'] === (string) $c['id_categoria']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label for="estado" class="form-label small fw-semibold">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="disponible" <?php echo ($filtros['estado'] === 'disponible') ? 'selected' : ''; ?>>Disponible</option>
                    <option value="prestado" <?php echo ($filtros['estado'] === 'prestado') ? 'selected' : ''; ?>>Prestado</option>
                    <option value="mantenimiento" <?php echo ($filtros['estado'] === 'mantenimiento') ? 'selected' : ''; ?>>Mantenimiento</option>
                    <option value="baja" <?php echo ($filtros['estado'] === 'baja') ? 'selected' : ''; ?>>No funciona (Baja)</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-tecnm flex-fill"><i class="bi bi-funnel me-1"></i> Filtrar</button>
                <a href="<?php echo site_url('reportes/existencias'); ?>" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Productos consultados</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?php echo (int) $total_equipos; ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="text-success small fw-semibold">Existencias totales</div>
                <div class="fs-3 fw-bold text-success mt-1"><?php echo (int) $total_unidades; ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="text-warning-emphasis small fw-semibold">Con stock bajo o agotado</div>
                <div class="fs-3 fw-bold text-warning-emphasis mt-1"><?php echo (int) $stock_bajo; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Código</th>
                    <th>Equipo / Producto</th>
                    <th>Categoría</th>
                    <th class="text-center">Existencias</th>
                    <th class="text-center">Stock mínimo</th>
                    <th>Estado</th>
                    <th class="pe-3">Nivel de stock</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($equipos)): ?>
                    <?php foreach ($equipos as $eq): ?>
                        <?php
                            $stock = (int) $eq['existencias'];
                            $min = (int) $eq['stock_minimo'];
                        ?>
                        <tr>
                            <td class="ps-3 fw-semibold"><?php echo htmlspecialchars($eq['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($eq['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($eq['nombre_categoria'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-center fw-bold"><?php echo $stock; ?></td>
                            <td class="text-center text-muted"><?php echo $min; ?></td>
                            <td class="text-capitalize"><?php echo ($eq['estado'] === 'baja') ? 'No funciona (Baja)' : htmlspecialchars($eq['estado'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="pe-3">
                                <?php if ($eq['estado'] === 'baja'): ?>
                                    <span class="badge text-bg-danger">Fuera de servicio</span>
                                <?php elseif ($stock === 0): ?>
                                    <span class="badge text-bg-danger">Sin existencias</span>
                                <?php elseif ($stock <= $min): ?>
                                    <span class="badge text-bg-warning">Stock bajo</span>
                                <?php else: ?>
                                    <span class="badge text-bg-success">Óptimo</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron productos.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
