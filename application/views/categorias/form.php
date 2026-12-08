<?php
    $es_edicion = ($modo === 'editar' && !empty($categoria));
    $accion = $es_edicion ? 'categorias/editar/' . (int) $categoria['id_categoria'] : 'categorias/crear';
    $val_nombre = set_value('nombre', $es_edicion ? $categoria['nombre'] : '');
    $val_desc = set_value('descripcion', $es_edicion ? (string) $categoria['descripcion'] : '');
    $val_activo = set_value('activo', $es_edicion ? (string) $categoria['activo'] : '1');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="h4 fw-bold mb-0">
        <i class="bi bi-<?php echo $es_edicion ? 'pencil-square' : 'plus-circle'; ?> text-tecnm me-2"></i>
        <?php echo $es_edicion ? 'Editar Categoría #' . (int) $categoria['id_categoria'] : 'Nueva Categoría'; ?>
    </h2>
    <a href="<?php echo site_url('categorias'); ?>" class="btn btn-outline-secondary">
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
                <div class="col-12 col-md-8">
                    <label for="nombre" class="form-label fw-semibold">Nombre de la categoría</label>
                    <input type="text" class="form-control" id="nombre" name="nombre"
                           value="<?php echo htmlspecialchars($val_nombre, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Ej. Laptop, Proyector, Sensores" required>
                </div>

                <div class="col-12 col-md-4">
                    <label for="activo" class="form-label fw-semibold">Estado</label>
                    <select class="form-select" id="activo" name="activo" required>
                        <option value="1" <?php echo ($val_activo === '1') ? 'selected' : ''; ?>>Activa</option>
                        <option value="0" <?php echo ($val_activo === '0') ? 'selected' : ''; ?>>Inactiva</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="descripcion" class="form-label fw-semibold">Descripción (opcional)</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"
                              placeholder="Describe qué tipo de equipos o productos pertenecen a esta categoría"><?php echo htmlspecialchars($val_desc, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-tecnm">
                    <i class="bi bi-check-lg me-1"></i> <?php echo $es_edicion ? 'Actualizar categoría' : 'Guardar categoría'; ?>
                </button>
                <a href="<?php echo site_url('categorias'); ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
