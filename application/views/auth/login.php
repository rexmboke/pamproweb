<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Laboratorio TecNM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #337f36ff 0%, #0f471cff 100%);
        }
        .btn-tecnm {
            --bs-btn-color: #fff;
            --bs-btn-bg: #14532d;
            --bs-btn-border-color: #14532d;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #0f3f22;
            --bs-btn-hover-border-color: #0f3f22;
        }
        .text-tecnm { color: #14532d; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-tecnm px-3 py-2 mb-2 text-uppercase fw-semibold">
                            <i class="bi bi-pc-display-horizontal me-1"></i> Laboratorio TecNM
                        </span>
                        <h1 class="h3 fw-bold mb-1">Iniciar Sesión</h1>
                        <p class="text-muted small mb-0">Sistema de Control de Equipos y Préstamos</p>
                    </div>

                    <?php if ($this->session->flashdata('exito')): ?>
                        <div class="alert alert-success d-flex align-items-center gap-2 py-2 small" role="alert">
                            <i class="bi bi-check-circle-fill"></i>
                            <div><?php echo htmlspecialchars($this->session->flashdata('exito'), ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    <?php endif; ?>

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

                    <?php echo form_open('auth/login'); ?>
                        <div class="mb-3">
                            <label for="identificador" class="form-label fw-semibold small">Usuario o correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" class="form-control" id="identificador" name="identificador"
                                       value="<?php echo set_value('identificador'); ?>"
                                       placeholder="Ej. admin o admin@tecnm.mx" autofocus required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold small">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Ingresa tu contraseña" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-tecnm btn-lg fs-6 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Entrar al sistema
                            </button>
                        </div>
                    <?php echo form_close(); ?>

                    <hr class="my-4">

                    <p class="text-center small text-muted mb-0">
                        ¿No tienes cuenta?
                        <a href="<?php echo site_url('auth/registro'); ?>" class="fw-semibold text-tecnm text-decoration-none">Regístrate aquí</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
