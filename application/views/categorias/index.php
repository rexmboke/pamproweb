<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-tags text-tecnm me-2"></i>Gestión de Categorías</h2>
        <p class="text-muted small mb-0">Administra las categorías de productos y visualiza sus existencias acumuladas</p>
    </div>
    <a href="<?php echo site_url('categorias/crear'); ?>" class="btn btn-tecnm">
        <i class="bi bi-plus-lg me-1"></i> Nueva categoría
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?php echo site_url('categorias'); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-md-8">
                <label for="buscar" class="form-label small fw-semibold">Buscar categoría</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control" id="buscar" name="buscar"
                           value="<?php echo htmlspecialchars((string) $buscar, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Nombre o descripción">
                </div>
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-tecnm flex-fill">
                    <i class="bi bi-search me-1"></i> Buscar
                </button>
                <a href="<?php echo site_url('categorias'); ?>" class="btn btn-outline-secondary">Limpiar</a>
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
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th class="text-center">Productos</th>
                    <th class="text-center">Existencias</th>
                    <th>Estado</th>
                    <th class="text-end pe-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categorias)): ?>
                    <?php foreach ($categorias as $c): ?>
                        <tr>
                            <td class="ps-3 text-muted">#<?php echo (int) $c['id_categoria']; ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="small text-muted"><?php echo !empty($c['descripcion']) ? htmlspecialchars($c['descripcion'], ENT_QUOTES, 'UTF-8') : 'Sin descripción'; ?></td>
                            <td class="text-center"><span class="badge text-bg-light border text-dark"><?php echo (int) $c['total_equipos']; ?></span></td>
                            <td class="text-center"><span class="badge text-bg-primary"><?php echo (int) $c['total_existencias']; ?> uds.</span></td>
                            <td>
                                <span class="badge <?php echo ((int) $c['activo'] === 1) ? 'text-bg-success' : 'text-bg-secondary'; ?>">
                                    <?php echo ((int) $c['activo'] === 1) ? 'Activa' : 'Inactiva'; ?>
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?php echo site_url('categorias/editar/' . (int) $c['id_categoria']); ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square me-1"></i>Editar
                                    </a>
                                    <?php
                                        $msg_confirm = 'return confirm(' . json_encode('¿Seguro que deseas eliminar la categoría ' . $c['nombre'] . '?', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) . ');';
                                        echo form_open('categorias/eliminar/' . (int) $c['id_categoria'], ['class' => 'd-inline', 'onsubmit' => htmlspecialchars($msg_confirm, ENT_QUOTES, 'UTF-8')]);
                                    ?>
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
                            <i class="bi bi-tags fs-3 d-block mb-1"></i>
                            No se encontraron categorías registradas.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
