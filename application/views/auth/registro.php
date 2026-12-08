<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - Laboratorio TecNM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #3b1b6aff 0%, #577ab0ff 100%);
        }
        .btn-tecnm {
            --bs-btn-color: #fff;
            --bs-btn-bg: #1b6a2dff;
            --bs-btn-border-color: #1b6a58ff;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #134d33ff;
            --bs-btn-hover-border-color: #3f4d13ff;
        }
        .text-tecnm { color: #1b6a3bff; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-tecnm px-3 py-2 mb-2 text-uppercase fw-semibold">
                            <i class="bi bi-pc-display-horizontal me-1"></i> Laboratorio TecNM
                        </span>
                        <h1 class="h3 fw-bold mb-1">Crear Cuenta</h1>
                        <p class="text-muted small mb-0">Regístrate para acceder al sistema</p>
                    </div>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2 py-2 small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div><?php echo htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (validation_errors()): ?>
                        <div class="alert alert-danger py-2 small" role="alert">
                            <?php echo validation_errors('<div>', '</div>'); ?>
                        </div>
                    <?php endif; ?>

                    <?php echo form_open('auth/registro'); ?>
                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-semibold small">Nombre completo</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person-badge text-muted"></i></span>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo set_value('nombre'); ?>" placeholder="Ej. Juan Pérez" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="usuario" class="form-label fw-semibold small">Nombre de usuario</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-at text-muted"></i></span>
                                <input type="text" class="form-control" id="usuario" name="usuario" value="<?php echo set_value('usuario'); ?>" placeholder="Ej. jperez" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label fw-semibold small">Correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" class="form-control" id="correo" name="correo" value="<?php echo set_value('correo'); ?>" placeholder="Ej. jperez@tecnm.mx" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Contraseña (mínimo 6 caracteres)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña segura" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirm" class="form-label fw-semibold small">Confirmar contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-muted"></i></span>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Repite tu contraseña" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-tecnm btn-lg fs-6 fw-semibold">
                                <i class="bi bi-person-plus me-1"></i> Crear cuenta
                            </button>
                        </div>
                    <?php echo form_close(); ?>

                    <hr class="my-4">

                    <p class="text-center small text-muted mb-0">
                        ¿Ya tienes cuenta?
                        <a href="<?php echo site_url('auth/login'); ?>" class="fw-semibold text-tecnm text-decoration-none">Inicia sesión</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
