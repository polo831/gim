<?php
require_once __DIR__ . '/../controllers/PerfilController.php';

if (isset($_GET['logout'])) {
    PerfilController::cerrarSesion();
}

$dniParam = isset($_GET['dni']) ? trim($_GET['dni']) : '';
$socio = null;

if ($dniParam !== '') {
    $socio = SocioModel::buscarPorDni($dniParam);
    if ($socio) {
        $id = is_object($socio) ? ($socio->id_socio ?? null) : ($socio['id_socio'] ?? null);
        if ($id) {
            $_SESSION['socio_id'] = $id;
            $_SESSION['socio_dni'] = is_object($socio) ? ($socio->dni ?? $dniParam) : ($socio['dni'] ?? $dniParam);
        }
    }
} elseif (!empty($_SESSION['socio_id'])) {
    $socio = SocioModel::obtenerPorId($_SESSION['socio_id']);
}

if (!$socio) {
    header("Location: index.php");
    exit();
}

$idSocioActual = is_object($socio) ? $socio->id_socio : $socio['id_socio'];
$feedback = PerfilController::procesarAcciones($idSocioActual);
$socio = SocioModel::obtenerPorId($idSocioActual);
$rutina = SocioModel::obtenerRutina($idSocioActual);
$historial = SocioModel::obtenerHistorialAsistencias($idSocioActual);

$fotoMostrar = !empty($socio->foto_url)
    ? htmlspecialchars($socio->foto_url)
    : "https://via.placeholder.com/150?text=Sin+Foto";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymControl - Mi Perfil (<?php echo htmlspecialchars($socio->nombre); ?>)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/gim/public/css/gym-auth.css?v=<?php echo @filemtime(__DIR__ . '/../../public/css/gym-auth.css'); ?>" rel="stylesheet">
</head>
<body class="gym-light-body">

<nav class="gym-navbar mb-3" style="padding: 0.52rem 0;">
    <div class="gym-admin-container d-flex flex-wrap justify-content-between align-items-center gap-2" style="max-width: 820px;">
        <a class="gym-nav-brand" href="index.php">
            <span class="gym-nav-logo" style="width: 32px; height: 32px;" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6.5 6.5v11"/>
                    <path d="M17.5 6.5v11"/>
                    <path d="M3.5 8.5v7"/>
                    <path d="M20.5 8.5v7"/>
                    <path d="M6.5 12h11"/>
                </svg>
            </span>
            <span class="gym-nav-title" style="font-size: 1.08rem;"><span class="brand-white">Gym</span><span style="color:#1697ff;">Control</span> <small class="fw-normal" style="color:#94a3b8; font-size: 0.85rem;">· Mi Perfil</small></span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="btn gym-btn-outline btn-sm px-3">Entrada DNI</a>
            <a href="perfil.php?logout=1" class="btn btn-danger btn-sm fw-semibold px-3" style="border-radius: 8px;">Salir</a>
        </div>
    </div>
</nav>

<div class="gym-admin-container pb-4" style="max-width: 820px;">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="gym-light-panel text-center p-3">
                <img src="<?php echo $fotoMostrar; ?>" alt="Foto de perfil"
                     class="rounded-circle mx-auto mb-2 gym-avatar-ring">

                <h5 class="fw-bold mb-1" style="color: #0f172a;"><?php echo htmlspecialchars($socio->nombre . ' ' . $socio->apellido); ?></h5>
                <p class="mb-2 small" style="color: #475569;">DNI: <strong style="color: #0369a1;"><?php echo htmlspecialchars($socio->dni); ?></strong></p>

                <?php if ($socio->fecha_vencimiento >= date('Y-m-d')): ?>
                    <span class="badge bg-success px-2 py-1 mb-2">Cuota al día</span>
                <?php else: ?>
                    <span class="badge bg-danger px-2 py-1 mb-2">Cuota vencida</span>
                <?php endif; ?>
                <p class="small mb-2" style="color: #334155;">Vencimiento: <strong style="color: #0f172a;"><?php echo htmlspecialchars($socio->fecha_vencimiento); ?></strong></p>

                <div class="gym-light-divider my-2"></div>

                <form method="POST" enctype="multipart/form-data" class="text-start">
                    <input type="hidden" name="accion" value="subir_foto">
                    <input type="hidden" name="dni" value="<?php echo htmlspecialchars($socio->dni); ?>">
                    <label class="form-label gym-light-label small">Cambiar foto de perfil</label>
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm gym-light-control mb-2" required>
                    <button type="submit" class="btn gym-btn-light-outline btn-sm w-100 py-1">Subir Foto</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <ul class="nav nav-tabs gym-light-tabs mb-2" id="perfilTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active fw-bold py-2 px-3 small" data-bs-toggle="tab" data-bs-target="#tab-rutina" type="button">Mi Rutina</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-bold py-2 px-3 small" data-bs-toggle="tab" data-bs-target="#tab-historial" type="button">Historial</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-bold py-2 px-3 small" data-bs-toggle="tab" data-bs-target="#tab-datos" type="button">Mis Datos</button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-rutina">
                    <div class="gym-light-panel p-3">
                        <h6 class="fw-bold mb-3" style="color: #0f172a;">Cargar / Actualizar Rutina</h6>
                        <form method="POST">
                            <input type="hidden" name="accion" value="guardar_rutina">
                            <input type="hidden" name="dni" value="<?php echo htmlspecialchars($socio->dni); ?>">
                            <div class="mb-3">
                                <label class="form-label gym-light-label">Nombre de la rutina</label>
                                <input type="text" name="titulo_rutina" class="form-control gym-light-control"
                                       value="<?php echo htmlspecialchars($rutina->titulo ?? 'Rutina Semanal'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label gym-light-label">Ejercicios, series y repeticiones</label>
                                <textarea name="detalle_rutina" rows="8" class="form-control gym-light-control"
                                          placeholder="Ej:&#10;Lunes - Pecho y Tríceps:&#10;- Press banca 4x10&#10;- Aperturas 3x12..." required><?php echo htmlspecialchars($rutina->detalle ?? ''); ?></textarea>
                            </div>
                            <button type="submit" class="gym-btn-primary px-4" style="width: auto;">Guardar Rutina</button>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-historial">
                    <div class="gym-light-panel p-3">
                        <h6 class="fw-bold mb-2" style="color: #0f172a;">Historial de Asistencias</h6>
                        <div class="table-responsive">
                            <table class="table gym-light-table table-striped table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Fecha y Hora</th>
                                        <th>Estado del Ingreso</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($historial)): ?>
                                        <?php foreach ($historial as $item): ?>
                                            <tr>
                                                <td class="fw-medium" style="color: #0f172a;"><?php echo htmlspecialchars($item->fecha_hora); ?></td>
                                                <td>
                                                    <?php if ($item->acceso_permitido): ?>
                                                        <span class="badge bg-success px-2 py-1">Permitido</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger px-2 py-1">Denegado</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="2" class="text-center py-3" style="color: #64748b;">Aún no tienes asistencias registradas.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-datos">
                    <div class="gym-light-panel p-3">
                        <h6 class="fw-bold mb-3" style="color: #0f172a;">Modificar Datos Personales</h6>
                        <form method="POST">
                            <input type="hidden" name="accion" value="actualizar_datos">
                            <input type="hidden" name="dni" value="<?php echo htmlspecialchars($socio->dni); ?>">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label gym-light-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control gym-light-control"
                                           value="<?php echo htmlspecialchars($socio->nombre); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label gym-light-label">Apellido</label>
                                    <input type="text" name="apellido" class="form-control gym-light-control"
                                           value="<?php echo htmlspecialchars($socio->apellido); ?>" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label gym-light-label">Teléfono</label>
                                    <input type="text" name="telefono" class="form-control gym-light-control"
                                           value="<?php echo htmlspecialchars($socio->telefono ?? ''); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label gym-light-label">Email</label>
                                    <input type="email" name="email" class="form-control gym-light-control"
                                           value="<?php echo htmlspecialchars($socio->email ?? ''); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label gym-light-label">Fecha de Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" class="form-control gym-light-control"
                                       value="<?php echo htmlspecialchars($socio->fecha_nacimiento ?? ''); ?>">
                            </div>
                            <button type="submit" class="gym-btn-primary px-4" style="width: auto;">Guardar Cambios</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    $toastMensaje = ($feedback && !empty($feedback['mensaje'])) ? $feedback['mensaje'] : null;
    $toastTipo    = ($feedback && isset($feedback['tipo']) && $feedback['tipo'] === 'danger') ? 'danger' : 'success';
    require __DIR__ . '/inc/toast.php';
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
