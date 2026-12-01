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
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymControl - <?php echo $socioActual ? 'Editar Socio' : 'Nuevo Socio'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/gim/public/css/gym-auth.css" rel="stylesheet">
</head>
<body class="gym-light-body">

    <nav class="gym-navbar">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a class="gym-nav-brand" href="dashboard.php">
                <span class="gym-nav-logo" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6.5 6.5v11"/>
                        <path d="M17.5 6.5v11"/>
                        <path d="M3.5 8.5v7"/>
                        <path d="M20.5 8.5v7"/>
                        <path d="M6.5 12h11"/>
                    </svg>
                </span>
                <span class="gym-nav-title"><span class="brand-white">Gym</span><span style="color:#1697ff;">Control</span></span>
            </a>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="gym-role-pill mt-0 py-1 px-3">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <strong><?php echo htmlspecialchars($_SESSION['admin_nombre'] ?? 'Administrador'); ?></strong>
                    <span class="badge bg-primary ms-1">Admin</span>
                </span>
                <a href="dashboard.php" class="btn gym-btn-outline btn-sm px-3">Panel Socios</a>
                <a href="logout.php" class="btn btn-danger btn-sm fw-semibold px-3" style="border-radius: 10px;">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container my-5" style="max-width: 680px;">
        <div class="gym-light-panel p-4 p-md-5">
            <h2 class="mb-1 text-center fw-bold" style="color: #0f172a;">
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

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label gym-light-label">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->fecha_nacimiento ?? '') : ''; ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label gym-light-label">Fecha de Pago</label>
                        <input type="date" name="fecha_pago" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->fecha_pago ?? $socioActual->fecha_alta) : date('Y-m-d'); ?>" required>
                        <div class="form-text">Día que abonó la cuota</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label gym-light-label">Fecha de Vencimiento</label>
                        <input type="date" name="fecha_vencimiento" class="form-control gym-light-control" value="<?php echo $socioActual ? htmlspecialchars($socioActual->fecha_vencimiento) : date('Y-m-d', strtotime('+30 days')); ?>" required>
                        <div class="form-text">Vencimiento del pase</div>
                    </div>
                </div>

                <div class="gym-light-divider"></div>

                <div class="d-flex justify-content-between align-items-center gap-3">
                    <a href="dashboard.php" class="btn gym-btn-light-outline px-4 py-2">Cancelar</a>
                    <button type="submit" class="gym-btn-primary px-4" style="width: auto; margin-top: 0;">
                        Guardar Socio
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
