<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de Equipo - Laboratorio TecNM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f6f8; color: #222; }
        .contenedor { max-width: 820px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .nav { margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #e2e5ea; }
        .nav a { margin-right: 14px; text-decoration: none; color: #0b5ed7; font-weight: bold; }
        .campo { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], select { width: 100%; padding: 8px 10px; border: 1px solid #c5ccd6; border-radius: 4px; box-sizing: border-box; }
        button { background: #0b5ed7; color: #fff; border: none; padding: 10px 18px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #094db1; }
        .alerta-error { background: #fdecea; color: #9b1c1c; border: 1px solid #f5c2c7; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .alerta-exito { background: #e8f5e9; color: #1e6b34; border: 1px solid #badbcc; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #dce1e7; padding: 8px 10px; text-align: left; }
        th { background: #eef2f7; }
    </style>
</head>
<body>
<div class="contenedor">
    <div class="nav">
        <a href="<?php echo site_url('equipos/alta'); ?>">Alta de Equipos</a>
        <a href="<?php echo site_url('prestamos/registrar'); ?>">Registrar Préstamo</a>
        <a href="<?php echo site_url('prestamos/procesar_devolucion'); ?>">Devoluciones</a>
        <a href="<?php echo site_url('reportes/prestamos'); ?>">Reportes</a>
    </div>

    <h2>Alta de Equipo de Cómputo y Laboratorio</h2>

    <?php if ($this->session->flashdata('exito')): ?>
        <div class="alerta-exito"><?php echo $this->session->flashdata('exito'); ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alerta-error"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <?php if (validation_errors()): ?>
        <div class="alerta-error"><?php echo validation_errors(); ?></div>
    <?php endif; ?>

    <?php echo form_open('equipos/alta'); ?>
        <div class="campo">
            <label for="codigo_inventario">Código de inventario</label>
            <input type="text" id="codigo_inventario" name="codigo_inventario"
                   value="<?php echo set_value('codigo_inventario'); ?>"
                   placeholder="Ej. LAB-LAP-001">
        </div>

        <div class="campo">
            <label for="nombre_equipo">Nombre del equipo</label>
            <input type="text" id="nombre_equipo" name="nombre_equipo"
                   value="<?php echo set_value('nombre_equipo'); ?>"
                   placeholder="Ej. Laptop Dell Latitude 5420">
        </div>

        <div class="campo">
            <label for="categoria">Categoría</label>
            <input type="text" id="categoria" name="categoria" list="lista_categorias"
                   value="<?php echo set_value('categoria'); ?>"
                   placeholder="Ej. Laptop, Proyector, Multímetro">
            <datalist id="lista_categorias">
                <option value="Laptop">
                <option value="Proyector">
                <option value="Multímetro">
                <option value="Osciloscopio">
                <option value="Fuente de poder">
            </datalist>
        </div>

        <button type="submit">Guardar equipo</button>
    <?php echo form_close(); ?>

    <h3>Equipos registrados</h3>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($equipos)): ?>
                <?php foreach ($equipos as $eq): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($eq['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($eq['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($eq['categoria'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($eq['estado'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Aún no hay equipos registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>