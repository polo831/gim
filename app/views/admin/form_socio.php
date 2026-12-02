<?php
require_once __DIR__ . '/../../controllers/AdminAuthController.php';
AdminAuthController::verificarSesionAdmin();

require_once __DIR__ . '/../../controllers/SocioController.php';

$socioActual = null;
if (isset($_GET['id'])) {
    $socioActual = SocioModel::obtenerPorId($_GET['id']);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    SocioController::guardar();
}

$secActivo = 'socios';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymControl - <?php echo $socioActual ? 'Editar Socio' : 'Nuevo Socio'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/gim/public/css/gym-auth.css?v=<?php echo @filemtime(__DIR__ . '/../../../public/css/gym-auth.css'); ?>" rel="stylesheet">
</head>
<body class="gym-admin-body">

    <?php require __DIR__ . '/_header.php'; ?>

    <div class="container my-3" style="max-width: 620px;">
        <div class="gym-light-panel p-4">
            <h2 class="h4 mb-1 text-center fw-bold" style="color: #0f172a;">
                <?php echo $socioActual ? 'Editar Socio' : 'Registrar Nuevo Socio'; ?>
            </h2>
            <p class="text-center small mb-3" style="color: #475569;">
                Completá los datos personales y fechas de membresía
            </p>

            <div class="gym-light-divider"></div>

            <form action="form_socio.php" method="POST">
                <?php if ($socioActual): ?>
                    <input type="hidden" name="id_socio" value="<?php echo $socioActual->id_socio; ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label gym-light-label">DNI</label>
                    <input type="text" name="dni" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->dni) : ''; ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label gym-light-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->nombre) : ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label gym-light-label">Apellido</label>
                        <input type="text" name="apellido" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->apellido) : ''; ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label gym-light-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->telefono ?? '') : ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label gym-light-label">Email</label>
                        <input type="email" name="email" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->email ?? '') : ''; ?>">
                    </div>
                </div>

                <div class="row g-3 align-items-start">
                    <div class="col-md-4 mb-2">
                        <label class="form-label gym-light-label text-nowrap" style="font-size: 0.82rem;">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->fecha_nacimiento ?? '') : ''; ?>">
                        <div class="form-text text-nowrap" style="font-size: 0.75rem;">Opcional</div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label gym-light-label text-nowrap" style="font-size: 0.82rem;">Fecha de Pago</label>
                        <input type="date" name="fecha_pago" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->fecha_pago ?? $socioActual->fecha_alta) : date('Y-m-d'); ?>" required>
                        <div class="form-text text-nowrap" style="font-size: 0.75rem;">Día que abonó la cuota</div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label gym-light-label text-nowrap" style="font-size: 0.82rem;">Fecha de Vencimiento</label>
                        <input type="date" name="fecha_vencimiento" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->fecha_vencimiento) : date('Y-m-d', strtotime('+30 days')); ?>" required>
                        <div class="form-text text-nowrap" style="font-size: 0.75rem;">Vencimiento del pase</div>
                    </div>
                </div>

                <div class="gym-light-divider"></div>

                <div class="d-flex justify-content-between align-items-center gap-3">
                    <a href="dashboard.php?sec=socios" class="btn gym-btn-light-outline px-4 py-2">Cancelar</a>
                    <button type="submit" class="gym-btn-primary px-4" style="width: auto; margin-top: 0;">
                        Guardar Socio
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
