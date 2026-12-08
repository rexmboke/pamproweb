<?php
    $es_edicion = ($modo === 'editar' && !empty($usuario));
    $accion = $es_edicion ? 'usuarios/editar/' . (int) $usuario['id_usuario'] : 'usuarios/crear';
    $val_nombre = set_value('nombre', $es_edicion ? $usuario['nombre'] : '');
    $val_usuario = set_value('usuario', $es_edicion ? $usuario['usuario'] : '');
    $val_correo = set_value('correo', $es_edicion ? $usuario['correo'] : '');
    $val_rol = set_value('rol', $es_edicion ? $usuario['rol'] : 'encargado');
    $val_activo = set_value('activo', $es_edicion ? (string) $usuario['activo'] : '1');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="h4 fw-bold mb-0">
        <i class="bi bi-<?php echo $es_edicion ? 'person-gear' : 'person-plus'; ?> text-tecnm me-2"></i>
        <?php echo $es_edicion ? 'Editar Usuario #' . (int) $usuario['id_usuario'] : 'Crear Nuevo Usuario'; ?>
    </h2>
    <a href="<?php echo site_url('usuarios'); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Volver al listado
    </a>
</div>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger" role="alert"><?php echo validation_errors('<div>', '</div>'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-4">
        <?php echo form_open($accion); ?>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="nombre" class="form-label fw-semibold">Nombre completo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($val_nombre, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="usuario" class="form-label fw-semibold">Nombre de usuario</label>
                    <input type="text" class="form-control" id="usuario" name="usuario" value="<?php echo htmlspecialchars($val_usuario, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="correo" class="form-label fw-semibold">Correo electrónico</label>
                    <input type="email" class="form-control" id="correo" name="correo" value="<?php echo htmlspecialchars($val_correo, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="password" class="form-label fw-semibold">Contraseña <?php echo $es_edicion ? '(opcional)' : '(mínimo 6 caracteres)'; ?></label>
                    <input type="password" class="form-control" id="password" name="password" <?php echo $es_edicion ? '' : 'required'; ?> placeholder="<?php echo $es_edicion ? 'Dejar vacío para mantener la actual' : 'Mínimo 6 caracteres'; ?>">
                </div>

                <div class="col-12 col-md-6">
                    <label for="rol" class="form-label fw-semibold">Rol</label>
                    <select class="form-select" id="rol" name="rol" required>
                        <option value="encargado" <?php echo ($val_rol === 'encargado') ? 'selected' : ''; ?>>Encargado</option>
                        <option value="admin" <?php echo ($val_rol === 'admin') ? 'selected' : ''; ?>>Administrador</option>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label for="activo" class="form-label fw-semibold">Estado de la cuenta</label>
                    <select class="form-select" id="activo" name="activo" required>
                        <option value="1" <?php echo ($val_activo === '1') ? 'selected' : ''; ?>>Activo</option>
                        <option value="0" <?php echo ($val_activo === '0') ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-tecnm">
                    <i class="bi bi-check-lg me-1"></i> <?php echo $es_edicion ? 'Actualizar usuario' : 'Guardar usuario'; ?>
                </button>
                <a href="<?php echo site_url('usuarios'); ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
