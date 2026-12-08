<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-people text-tecnm me-2"></i>Gestión de Usuarios</h2>
        <p class="text-muted small mb-0">Administra cuentas de acceso y roles del laboratorio</p>
    </div>
    <a href="<?php echo site_url('usuarios/crear'); ?>" class="btn btn-tecnm">
        <i class="bi bi-person-plus me-1"></i> Nuevo usuario
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?php echo site_url('usuarios'); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-md-8">
                <label for="buscar" class="form-label small fw-semibold">Buscar usuario</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control" id="buscar" name="buscar"
                           value="<?php echo htmlspecialchars((string) $buscar, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Nombre, usuario o correo">
                </div>
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-tecnm flex-fill">
                    <i class="bi bi-search me-1"></i> Buscar
                </button>
                <a href="<?php echo site_url('usuarios'); ?>" class="btn btn-outline-secondary">Limpiar</a>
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
                    <th>Usuario</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th class="text-end pe-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($usuarios)): ?>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td class="ps-3 text-muted">#<?php echo (int) $u['id_usuario']; ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($u['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><code><?php echo htmlspecialchars($u['usuario'], ENT_QUOTES, 'UTF-8'); ?></code></td>
                            <td><?php echo htmlspecialchars($u['correo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <span class="badge <?php echo ($u['rol'] === 'admin') ? 'text-bg-primary' : 'text-bg-secondary'; ?> text-capitalize">
                                    <?php echo htmlspecialchars($u['rol'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo ((int) $u['activo'] === 1) ? 'text-bg-success' : 'text-bg-danger'; ?>">
                                    <?php echo ((int) $u['activo'] === 1) ? 'Activo' : 'Inactivo'; ?>
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?php echo site_url('usuarios/editar/' . (int) $u['id_usuario']); ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square me-1"></i>Editar
                                    </a>
                                    <?php if ((int) $u['id_usuario'] !== (int) $mi_id): ?>
                                        <?php
                                            $msg_confirm = 'return confirm(' . json_encode('¿Seguro que deseas eliminar al usuario ' . $u['usuario'] . '?', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) . ');';
                                            echo form_open('usuarios/eliminar/' . (int) $u['id_usuario'], ['class' => 'd-inline', 'onsubmit' => htmlspecialchars($msg_confirm, ENT_QUOTES, 'UTF-8')]);
                                        ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i>Eliminar
                                            </button>
                                        <?php echo form_close(); ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-people fs-3 d-block mb-1"></i>
                            No se encontraron usuarios registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
