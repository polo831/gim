<?php
require_once __DIR__ . '/../../controllers/AdminAuthController.php';
AdminAuthController::verificarSesionAdmin();

require_once __DIR__ . '/../../controllers/SocioController.php';
require_once __DIR__ . '/../../models/AdminModel.php';

// Si hacen clic en eliminar socio
if (isset($_GET['action']) && $_GET['action'] == 'eliminar') {
    SocioController::borrar();
}

// Procesar acciones POST de módulos (Cuotas, Planes, Rutinas)
$mensajeExito = null;
$mensajeError = null;
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'socio_guardado') $mensajeExito = 'Socio guardado correctamente.';
    if ($_GET['msg'] === 'socio_eliminado') $mensajeExito = 'Socio eliminado correctamente.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'renovar_cuota') {
        $idSocio = (int)($_POST['id_socio'] ?? 0);
        $idPlan  = !empty($_POST['id_plan']) ? (int)$_POST['id_plan'] : null;
        $monto   = (float)($_POST['monto'] ?? 0);
        $metodo  = $_POST['metodo_pago'] ?? 'efectivo';
        $fechaPago = !empty($_POST['fecha_pago']) ? $_POST['fecha_pago'] : date('Y-m-d');
        $nuevoVenc = $_POST['nuevo_vencimiento'] ?? '';

        if ($idSocio && !empty($nuevoVenc)) {
            $ok = AdminModel::renovarCuota($idSocio, $idPlan, $monto, $metodo, $fechaPago, $nuevoVenc);
            $mensajeExito = $ok ? 'Pago registrado y cuota renovada correctamente.' : null;
            $mensajeError = !$ok ? 'No se pudo registrar el pago.' : null;
        }
    } elseif ($accion === 'crear_plan') {
        $nombre = trim($_POST['nombre_plan'] ?? '');
        $dias   = (int)($_POST['duracion_dias'] ?? 30);
        $precio = (float)($_POST['precio'] ?? 0);
        if ($nombre !== '' && $dias > 0) {
            $ok = AdminModel::crearPlan($nombre, $dias, $precio);
            $mensajeExito = $ok ? 'Plan creado correctamente.' : null;
            $mensajeError = !$ok ? 'No se pudo crear el plan.' : null;
        }
    } elseif ($accion === 'toggle_plan') {
        $idPlan = (int)($_POST['id_plan'] ?? 0);
        if ($idPlan > 0) {
            AdminModel::togglePlan($idPlan);
            $mensajeExito = 'Estado del plan actualizado.';
        }
    } elseif ($accion === 'guardar_rutina_admin') {
        $idSocio = (int)($_POST['id_socio'] ?? 0);
        $titulo  = trim($_POST['titulo'] ?? 'Rutina Personalizada');
        $detalle = trim($_POST['detalle'] ?? '');
        if ($idSocio > 0 && $detalle !== '') {
            $ok = SocioModel::guardarRutina($idSocio, $titulo, $detalle);
            $mensajeExito = $ok ? 'Rutina guardada correctamente.' : null;
            $mensajeError = !$ok ? 'No se pudo guardar la rutina.' : null;
        }
    }
}

$seccionesValidas = ['inicio', 'socios', 'cuotas', 'asistencias', 'planes', 'rutinas'];
$secActivo = $_GET['sec'] ?? 'inicio';
if (!in_array($secActivo, $seccionesValidas, true)) {
    $secActivo = 'inicio';
}

$socios = SocioController::listar();
$hoy = date('Y-m-d');

// Cálculo de estadísticas KPI
$totalSocios = count($socios);
$cuotasAlDia = 0;
$venceHoy    = 0;
$vencidas    = 0;

foreach ($socios as $s) {
    $v = $s->fecha_vencimiento ?? '';
    if ($v !== '' && $v >= $hoy) {
        $cuotasAlDia++;
        if ($v === $hoy) {
            $venceHoy++;
        }
    } else {
        $vencidas++;
    }
}

$filtroEstado = $_GET['filtro'] ?? 'todos';
$sociosFiltrados = $socios;
if ($secActivo === 'socios' && $filtroEstado !== 'todos') {
    $sociosFiltrados = array_filter($socios, function ($s) use ($hoy, $filtroEstado) {
        $v = $s->fecha_vencimiento ?? '';
        if ($filtroEstado === 'al_dia') return ($v !== '' && $v >= $hoy);
        if ($filtroEstado === 'vence_hoy') return ($v === $hoy);
        if ($filtroEstado === 'vencidas') return ($v === '' || $v < $hoy);
        return true;
    });
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymControl - Panel de Administración</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/gim/public/css/gym-auth.css?v=<?php echo @filemtime(__DIR__ . '/../../../public/css/gym-auth.css'); ?>" rel="stylesheet">
</head>
<body class="gym-admin-body">

    <?php require __DIR__ . '/_header.php'; ?>

    <main class="gym-admin-container py-2">
        <?php if ($secActivo === 'inicio'): ?>
            <!-- Banner de Bienvenida -->
            <section class="gym-welcome-card mb-3">
                <div class="gym-welcome-copy">
                    <h1 class="h4 fw-bold mb-1" style="color: #0f172a; letter-spacing: -0.02em;">
                        Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_nombre'] ?? 'Administrador'); ?>
                    </h1>
                    <p class="mb-0" style="color: #475569; font-size: 0.88rem; max-width: 560px; line-height: 1.45;">
                        Sistema integral de gestión de gimnasios. Administrá tus socios, membresías y asistencias desde un solo lugar.
                    </p>
                </div>
                <div class="gym-welcome-media">
                    <img src="/gim/public/img/gym-bg.jpg" alt="Interior del gimnasio" class="gym-welcome-img">
                </div>
            </section>

            <!-- Tarjetas KPI -->
            <section class="row g-2 g-md-3 mb-3">
                <div class="col-6 col-lg-3">
                    <a href="dashboard.php?sec=socios&filtro=todos" class="gym-kpi-card">
                        <span class="gym-kpi-icon gym-kpi-icon--blue" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </span>
                        <div>
                            <div class="gym-kpi-num" style="color: #1d7afc;"><?php echo $totalSocios; ?></div>
                            <div class="gym-kpi-label">Socios activos</div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="dashboard.php?sec=socios&filtro=al_dia" class="gym-kpi-card">
                        <span class="gym-kpi-icon gym-kpi-icon--green" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"/>
                                <line x1="2" y1="10" x2="22" y2="10"/>
                            </svg>
                        </span>
                        <div>
                            <div class="gym-kpi-num" style="color: #16a34a;"><?php echo $cuotasAlDia; ?></div>
                            <div class="gym-kpi-label">Cuotas al día</div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="dashboard.php?sec=socios&filtro=vence_hoy" class="gym-kpi-card">
                        <span class="gym-kpi-icon gym-kpi-icon--amber" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </span>
                        <div>
                            <div class="gym-kpi-num" style="color: #d97706;"><?php echo $venceHoy; ?></div>
                            <div class="gym-kpi-label">Vence hoy</div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="dashboard.php?sec=socios&filtro=vencidas" class="gym-kpi-card">
                        <span class="gym-kpi-icon gym-kpi-icon--red" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                                <line x1="12" y1="9" x2="12" y2="13"/>
                                <line x1="12" y1="17" x2="12.01" y2="17"/>
                            </svg>
                        </span>
                        <div>
                            <div class="gym-kpi-num" style="color: #dc2626;"><?php echo $vencidas; ?></div>
                            <div class="gym-kpi-label">Vencidas</div>
                        </div>
                    </a>
                </div>
            </section>

            <!-- Panel Principal (6 Módulos) -->
            <section class="mb-3">
                <h2 class="gym-section-heading">Panel principal</h2>
                <div class="row g-2 g-md-3">
                    <div class="col-12 col-md-6 col-lg-4">
                        <a href="dashboard.php?sec=socios" class="gym-module-card">
                            <span class="gym-module-icon" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            </span>
                            <div class="gym-module-body">
                                <h3 class="gym-module-title">Gestión de socios</h3>
                                <p class="gym-module-desc">Administrar altas, bajas y datos personales.</p>
                            </div>
                            <svg class="gym-module-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <a href="dashboard.php?sec=cuotas" class="gym-module-card">
                            <span class="gym-module-icon" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
                                    <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
                                </svg>
                            </span>
                            <div class="gym-module-body">
                                <h3 class="gym-module-title">Cuotas y pagos</h3>
                                <p class="gym-module-desc">Registrar pagos y renovar membresías.</p>
                            </div>
                            <svg class="gym-module-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <a href="dashboard.php?sec=asistencias" class="gym-module-card">
                            <span class="gym-module-icon" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>
                                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                    <path d="m9 14 2 2 4-4"/>
                                </svg>
                            </span>
                            <div class="gym-module-body">
                                <h3 class="gym-module-title">Asistencias</h3>
                                <p class="gym-module-desc">Consultar ingresos permitidos y denegados.</p>
                            </div>
                            <svg class="gym-module-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <a href="dashboard.php?sec=planes" class="gym-module-card">
                            <span class="gym-module-icon" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                            </span>
                            <div class="gym-module-body">
                                <h3 class="gym-module-title">Planes y membresías</h3>
                                <p class="gym-module-desc">Administrar precios y duración de planes.</p>
                            </div>
                            <svg class="gym-module-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <a href="dashboard.php?sec=rutinas" class="gym-module-card">
                            <span class="gym-module-icon" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6.5 6.5v11"/>
                                    <path d="M17.5 6.5v11"/>
                                    <path d="M3.5 8.5v7"/>
                                    <path d="M20.5 8.5v7"/>
                                    <path d="M6.5 12h11"/>
                                </svg>
                            </span>
                            <div class="gym-module-body">
                                <h3 class="gym-module-title">Rutinas</h3>
                                <p class="gym-module-desc">Consultar entrenamientos de los socios.</p>
                            </div>
                            <svg class="gym-module-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <a href="../index.php" class="gym-module-card">
                            <span class="gym-module-icon" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 7V5a2 2 0 0 1 2-2h2"/>
                                    <path d="M17 3h2a2 2 0 0 1 2 2v2"/>
                                    <path d="M21 17v2a2 2 0 0 1-2 2h-2"/>
                                    <path d="M7 21H5a2 2 0 0 1-2-2v-2"/>
                                    <circle cx="12" cy="10" r="3"/>
                                    <path d="M7 18c1-2.2 2.7-3 5-3s4 .8 5 3"/>
                                </svg>
                            </span>
                            <div class="gym-module-body">
                                <h3 class="gym-module-title">Tótem de ingreso</h3>
                                <p class="gym-module-desc">Acceder al control de ingreso mediante DNI.</p>
                            </div>
                            <svg class="gym-module-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    </div>
                </div>
            </section>

                <div class="gym-info-banner">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <span>Panel de administración de <strong>GymControl</strong>.</span>
                </div>

        <?php elseif ($secActivo === 'socios'): ?>
            <!-- SECCIÓN SOCIOS -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div>
                    <h2 class="h4 fw-bold mb-0" style="color: #0f172a;">Gestión de Socios</h2>
                    <p class="small mb-0" style="color: #475569; font-size: 0.8rem;">Cuotas, vencimientos, pagos y asistencias en una sola vista</p>
                </div>
                <a href="form_socio.php" class="btn gym-btn-sm-primary btn-sm px-3 py-2">+ Nuevo Socio</a>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="btn-group btn-group-sm shadow-sm">
                    <a href="dashboard.php?sec=socios&filtro=todos" class="btn <?php echo $filtroEstado === 'todos' ? 'btn-primary' : 'btn-outline-secondary bg-white'; ?>">Todos (<?php echo $totalSocios; ?>)</a>
                    <a href="dashboard.php?sec=socios&filtro=al_dia" class="btn <?php echo $filtroEstado === 'al_dia' ? 'btn-success' : 'btn-outline-secondary bg-white'; ?>">Al día (<?php echo $cuotasAlDia; ?>)</a>
                    <a href="dashboard.php?sec=socios&filtro=vence_hoy" class="btn <?php echo $filtroEstado === 'vence_hoy' ? 'btn-warning' : 'btn-outline-secondary bg-white'; ?>">Vence hoy (<?php echo $venceHoy; ?>)</a>
                    <a href="dashboard.php?sec=socios&filtro=vencidas" class="btn <?php echo $filtroEstado === 'vencidas' ? 'btn-danger' : 'btn-outline-secondary bg-white'; ?>">Vencidas (<?php echo $vencidas; ?>)</a>
                </div>
                <input type="search" id="buscarSocio" class="form-control form-control-sm gym-light-control" style="max-width: 240px;" placeholder="🔍 Buscar DNI o nombre...">
            </div>

            <div class="gym-light-panel overflow-hidden">
                <div class="table-responsive">
                    <table class="table gym-light-table table-striped table-hover align-middle" id="tablaSocios">
                        <thead>
                            <tr>
                                <th>Socio y Contacto</th>
                                <th class="text-center">Pago</th>
                                <th class="text-center">Vencimiento</th>
                                <th class="text-center">Estado / Saldo</th>
                                <th class="text-center">Último Tótem</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($sociosFiltrados)): ?>
                                <?php foreach ($sociosFiltrados as $socio): 
                                    $venc = $socio->fecha_vencimiento ?? '';
                                    $alDia = (!empty($venc) && $venc >= $hoy);
                                    $diasRestantes = !empty($venc) ? (int)round((strtotime($venc) - strtotime($hoy)) / 86400) : 0;

                                    $fechaPagoRaw = !empty($socio->fecha_pago) ? $socio->fecha_pago : ($socio->fecha_alta ?? null);
                                    $fechaPagoFmt = $fechaPagoRaw ? date('d/m/Y', strtotime($fechaPagoRaw)) : '-';
                                    $fechaVencFmt = !empty($venc) ? date('d/m/Y', strtotime($venc)) : '-';

                                    $ultimoIngresoFmt = '<span class="badge bg-light text-secondary border">Sin registros</span>';
                                    if (!empty($socio->ultimo_ingreso)) {
                                        $horaIngreso = date('d/m/Y H:i', strtotime($socio->ultimo_ingreso));
                                        $icono = (isset($socio->ultimo_ingreso_permitido) && $socio->ultimo_ingreso_permitido == 1) 
                                            ? '<span class="badge bg-success-subtle text-success border border-success" style="font-size: 0.7rem;">Permitido</span>' 
                                            : '<span class="badge bg-danger-subtle text-danger border border-danger" style="font-size: 0.7rem;">Denegado</span>';
                                        $ultimoIngresoFmt = "<div class='fw-semibold text-dark' style='font-size:0.78rem;'>{$horaIngreso}</div>{$icono}";
                                    }
                                ?>
                                    <tr class="fila-socio">
                                        <td>
                                            <div class="fw-bold" style="color: #0f172a;"><?php echo htmlspecialchars($socio->nombre . ' ' . $socio->apellido); ?></div>
                                            <div style="font-size: 0.76rem; color: #475569;">
                                                <strong style="color: #0369a1;">DNI <?php echo htmlspecialchars($socio->dni); ?></strong>
                                                <?php if (!empty($socio->telefono)): ?>
                                                    · Tel: <?php echo htmlspecialchars($socio->telefono); ?>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (!empty($socio->email)): ?>
                                                <div style="font-size: 0.74rem; color: #64748b;"><?php echo htmlspecialchars($socio->email); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border border-secondary-subtle px-2 py-1 fw-semibold">
                                                <?php echo $fechaPagoFmt; ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-bold <?php echo $alDia ? 'text-success' : 'text-danger'; ?>">
                                                <?php echo $fechaVencFmt; ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($alDia): ?>
                                                <span class="badge bg-success mb-1">Al día</span>
                                                <div style="font-size: 0.75rem;">
                                                    <?php if ($diasRestantes > 1): ?>
                                                        <span class="text-success fw-semibold"><?php echo $diasRestantes; ?> días restantes</span>
                                                    <?php elseif ($diasRestantes == 1): ?>
                                                        <span class="text-warning fw-bold">1 día restante</span>
                                                    <?php else: ?>
                                                        <span class="text-warning fw-bold">Vence hoy</span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge bg-danger mb-1">Vencido</span>
                                                <div style="font-size: 0.75rem;" class="text-danger fw-semibold">
                                                    Hace <?php echo $diasRestantes < 0 ? abs($diasRestantes) . ' día(s)' : 'hoy'; ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php echo $ultimoIngresoFmt; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="form_socio.php?id=<?php echo $socio->id_socio; ?>" class="btn btn-outline-primary btn-sm fw-semibold px-2 py-1" style="border-radius: 7px; font-size: 0.76rem;" title="Editar socio">✏️ Editar</a>
                                                <a href="dashboard.php?action=eliminar&id=<?php echo $socio->id_socio; ?>" class="btn btn-outline-danger btn-sm px-2 py-1" style="border-radius: 7px; font-size: 0.76rem;" onclick="return confirm('¿Estás seguro de eliminar este socio?');" title="Eliminar socio">🗑️</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4" style="color: #64748b;">
                                        No hay socios para mostrar con este filtro.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <script>
                (function () {
                    const input = document.getElementById('buscarSocio');
                    if (!input) return;
                    input.addEventListener('input', function () {
                        const q = input.value.toLowerCase().trim();
                        document.querySelectorAll('#tablaSocios tbody tr.fila-socio').forEach(function (row) {
                            row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
                        });
                    });
                })();
            </script>

        <?php elseif ($secActivo === 'cuotas'): 
            $pagos = AdminModel::obtenerPagosRecientes();
            $planesActivos = array_filter(AdminModel::obtenerPlanes(), function ($p) { return !empty($p->activo); });
        ?>
            <!-- SECCIÓN CUOTAS Y PAGOS -->
            <div class="gym-centered-wrap">
                <div class="text-center mb-3">
                    <h2 class="h4 fw-bold mb-1" style="color: #0f172a;">Cuotas y Pagos</h2>
                    <p class="small mb-0" style="color: #475569;">Registrá un cobro para renovar la membresía y consultá el historial</p>
                </div>

                <div class="gym-light-panel p-3 p-md-4 mb-3">
                    <h6 class="fw-bold mb-3 text-center" style="color: #0f172a;">Registrar Pago / Renovar Membresía</h6>
                    <form action="dashboard.php?sec=cuotas" method="POST" class="row g-3 align-items-start">
                        <input type="hidden" name="accion" value="renovar_cuota">
                        <div class="col-md-4">
                            <label class="form-label gym-light-label">Socio</label>
                            <select name="id_socio" class="form-select gym-light-control" required>
                                <option value="">Seleccionar socio...</option>
                                <?php foreach ($socios as $s): ?>
                                    <option value="<?php echo $s->id_socio; ?>">
                                        <?php echo htmlspecialchars($s->nombre . ' ' . $s->apellido . ' (DNI ' . $s->dni . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label gym-light-label">Plan (opcional)</label>
                            <select name="id_plan" id="selectPlanPago" class="form-select gym-light-control">
                                <option value="" data-precio="" data-dias="30">Personalizado (30 días)</option>
                                <?php foreach ($planesActivos as $pl): ?>
                                    <option value="<?php echo $pl->id_plan; ?>" data-precio="<?php echo $pl->precio; ?>" data-dias="<?php echo $pl->duracion_dias; ?>">
                                        <?php echo htmlspecialchars($pl->nombre_plan . ' (' . $pl->duracion_dias . ' d - $' . number_format((float)$pl->precio, 0, ',', '.') . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label gym-light-label">Monto ($)</label>
                            <input type="number" step="0.01" name="monto" id="montoPago" class="form-control gym-light-control" placeholder="0.00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label gym-light-label">Método de pago</label>
                            <select name="metodo_pago" class="form-select gym-light-control">
                                <option value="efectivo">Efectivo</option>
                                <option value="transferencia">Transferencia</option>
                                <option value="tarjeta_debito">Tarjeta de Débito</option>
                                <option value="tarjeta_credito">Tarjeta de Crédito</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label gym-light-label">Fecha de pago</label>
                            <input type="date" name="fecha_pago" id="fechaPagoCuota" class="form-control gym-light-control" value="<?php echo $hoy; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label gym-light-label">Nuevo vencimiento</label>
                            <input type="date" name="nuevo_vencimiento" id="nuevoVencCuota" class="form-control gym-light-control" value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
                        </div>
                        <div class="col-12 text-center mt-3">
                            <button type="submit" class="btn gym-btn-sm-primary px-5 py-2">Registrar Pago</button>
                        </div>
                    </form>
                </div>

                <div class="gym-light-panel overflow-hidden">
                    <div class="table-responsive">
                        <table class="table gym-light-table table-striped table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Socio</th>
                                    <th>Plan / Método</th>
                                    <th class="text-end">Monto</th>
                                    <th class="text-center">Vencimiento</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($pagos)): ?>
                                    <?php foreach ($pagos as $p): ?>
                                        <tr>
                                            <td class="fw-semibold"><?php echo date('d/m/Y', strtotime($p->fecha_pago)); ?></td>
                                            <td>
                                                <div class="fw-semibold" style="color:#0f172a;"><?php echo htmlspecialchars($p->nombre . ' ' . $p->apellido); ?></div>
                                                <small style="color:#0369a1;">DNI <?php echo htmlspecialchars($p->dni); ?></small>
                                            </td>
                                            <td>
                                                <div><?php echo htmlspecialchars($p->nombre_plan ?? 'Manual'); ?></div>
                                                <span class="badge bg-light text-dark border text-capitalize" style="font-size:0.7rem;"><?php echo htmlspecialchars(str_replace('_', ' ', $p->metodo_pago)); ?></span>
                                            </td>
                                            <td class="text-end fw-bold text-success">$<?php echo number_format((float)$p->monto, 2, ',', '.'); ?></td>
                                            <td class="text-center fw-bold"><?php echo !empty($p->nuevo_vencimiento) ? date('d/m/Y', strtotime($p->nuevo_vencimiento)) : '-'; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4" style="color: #64748b;">Aún no hay pagos registrados.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <script>
                (function () {
                    const sel = document.getElementById('selectPlanPago');
                    const monto = document.getElementById('montoPago');
                    const venc = document.getElementById('nuevoVencCuota');
                    const fp = document.getElementById('fechaPagoCuota');
                    if (!sel) return;
                    sel.addEventListener('change', function () {
                        const opt = sel.options[sel.selectedIndex];
                        const p = opt.getAttribute('data-precio');
                        const d = parseInt(opt.getAttribute('data-dias') || '30', 10);
                        if (p !== null && p !== '') monto.value = p;
                        const base = fp.value ? new Date(fp.value + 'T00:00:00') : new Date();
                        base.setDate(base.getDate() + d);
                        venc.value = base.toISOString().slice(0, 10);
                    });
                })();
            </script>

        <?php elseif ($secActivo === 'asistencias'): 
            $asistencias = AdminModel::obtenerAsistenciasRecientes();
        ?>
            <!-- SECCIÓN ASISTENCIAS -->
            <div class="gym-centered-wrap">
                <div class="text-center mb-3">
                    <h2 class="h4 fw-bold mb-1" style="color: #0f172a;">Registro de Asistencias</h2>
                    <p class="small mb-0" style="color: #475569;">Últimos ingresos y egresos registrados en el tótem por DNI</p>
                </div>

                <div class="gym-light-panel overflow-hidden">
                    <div class="table-responsive">
                        <table class="table gym-light-table table-striped table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Fecha y Hora</th>
                                    <th>DNI</th>
                                    <th>Socio</th>
                                    <th class="text-center">Resultado del Acceso</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($asistencias)): ?>
                                    <?php foreach ($asistencias as $a): ?>
                                        <tr>
                                            <td class="fw-semibold">📅 <?php echo date('d/m/Y H:i:s', strtotime($a->fecha_hora)); ?> hs</td>
                                            <td class="fw-bold" style="color: #0369a1;"><?php echo htmlspecialchars($a->dni); ?></td>
                                            <td class="fw-semibold"><?php echo htmlspecialchars($a->nombre . ' ' . $a->apellido); ?></td>
                                            <td class="text-center">
                                                <?php if ($a->acceso_permitido): ?>
                                                    <span class="badge bg-success px-3 py-1">Permitido</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger px-3 py-1">Denegado</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4" style="color: #64748b;">Aún no hay asistencias registradas.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <?php elseif ($secActivo === 'planes'): 
            $planes = AdminModel::obtenerPlanes();
        ?>
            <!-- SECCIÓN PLANES -->
            <div class="gym-centered-wrap">
                <div class="text-center mb-3">
                    <h2 class="h4 fw-bold mb-1" style="color: #0f172a;">Planes y Membresías</h2>
                    <p class="small mb-0" style="color: #475569;">Administrá los abonos, precios y duración en días</p>
                </div>

                <div class="gym-light-panel p-3 p-md-4 mb-3">
                    <h6 class="fw-bold mb-3 text-center" style="color: #0f172a;">Nuevo Plan</h6>
                    <form action="dashboard.php?sec=planes" method="POST" class="row g-2 g-md-3 align-items-end">
                        <input type="hidden" name="accion" value="crear_plan">
                        <div class="col-md-5">
                            <label class="form-label gym-light-label">Nombre del plan</label>
                            <input type="text" name="nombre_plan" class="form-control gym-light-control" placeholder="Ej: Pase Libre Mensual" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label gym-light-label">Duración (días)</label>
                            <input type="number" name="duracion_dias" class="form-control gym-light-control" value="30" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label gym-light-label">Precio ($)</label>
                            <input type="number" step="0.01" name="precio" class="form-control gym-light-control" placeholder="25000" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn gym-btn-sm-primary w-100" style="height: 38px;">Crear Plan</button>
                        </div>
                    </form>
                </div>

                <div class="gym-light-panel overflow-hidden">
                    <div class="table-responsive">
                        <table class="table gym-light-table table-striped table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Plan</th>
                                    <th class="text-center">Duración</th>
                                    <th class="text-end">Precio</th>
                                    <th class="text-center">Estado</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($planes)): ?>
                                    <?php foreach ($planes as $pl): ?>
                                        <tr>
                                            <td class="fw-bold"><?php echo htmlspecialchars($pl->nombre_plan); ?></td>
                                            <td class="text-center"><?php echo (int)$pl->duracion_dias; ?> días</td>
                                            <td class="text-end fw-bold text-primary">$<?php echo number_format((float)$pl->precio, 2, ',', '.'); ?></td>
                                            <td class="text-center">
                                                <?php if ($pl->activo): ?>
                                                    <span class="badge bg-success">Activo</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactivo</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <form action="dashboard.php?sec=planes" method="POST" class="d-inline">
                                                    <input type="hidden" name="accion" value="toggle_plan">
                                                    <input type="hidden" name="id_plan" value="<?php echo $pl->id_plan; ?>">
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                                                        <?php echo $pl->activo ? 'Desactivar' : 'Activar'; ?>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4" style="color: #64748b;">Aún no hay planes cargados.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <?php elseif ($secActivo === 'rutinas'): 
            $rutinas = AdminModel::obtenerRutinas();
        ?>
            <!-- SECCIÓN RUTINAS -->
            <div class="gym-centered-wrap">
                <div class="text-center mb-3">
                    <h2 class="h4 fw-bold mb-1" style="color: #0f172a;">Rutinas de Socios</h2>
                    <p class="small mb-0" style="color: #475569;">Consultá o asigná planes de entrenamiento a los socios</p>
                </div>

                <div class="gym-light-panel p-3 p-md-4 mb-3">
                    <h6 class="fw-bold mb-3 text-center" style="color: #0f172a;">Asignar / Actualizar Rutina</h6>
                    <form action="dashboard.php?sec=rutinas" method="POST" class="row g-2 g-md-3">
                        <input type="hidden" name="accion" value="guardar_rutina_admin">
                        <div class="col-md-6">
                            <label class="form-label gym-light-label">Socio</label>
                            <select name="id_socio" class="form-select gym-light-control" required>
                                <option value="">Seleccionar socio...</option>
                                <?php foreach ($socios as $s): ?>
                                    <option value="<?php echo $s->id_socio; ?>">
                                        <?php echo htmlspecialchars($s->nombre . ' ' . $s->apellido . ' (DNI ' . $s->dni . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label gym-light-label">Título de la rutina</label>
                            <input type="text" name="titulo" class="form-control gym-light-control" placeholder="Ej: Hipertrofia 4 días" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label gym-light-label">Detalle de ejercicios</label>
                            <textarea name="detalle" rows="3" class="form-control gym-light-control" placeholder="Ej: Lunes: Pecho y Tríceps..." required></textarea>
                        </div>
                        <div class="col-12 text-center mt-3">
                            <button type="submit" class="btn gym-btn-sm-primary px-5 py-2">Guardar Rutina</button>
                        </div>
                    </form>
                </div>

                <div class="row g-3">
                    <?php if (!empty($rutinas)): ?>
                        <?php foreach ($rutinas as $r): ?>
                            <div class="col-md-6">
                                <div class="gym-light-panel p-3 h-100">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="fw-bold mb-0" style="color: #0f172a;"><?php echo htmlspecialchars($r->titulo); ?></h6>
                                            <small class="text-primary fw-semibold"><?php echo htmlspecialchars($r->nombre . ' ' . $r->apellido . ' · DNI ' . $r->dni); ?></small>
                                        </div>
                                        <span class="badge bg-primary-subtle text-primary border border-primary">Rutina</span>
                                    </div>
                                    <div class="gym-light-divider my-2"></div>
                                    <pre class="mb-0 small" style="white-space: pre-wrap; font-family: inherit; color: #334155;"><?php echo htmlspecialchars($r->detalle); ?></pre>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="gym-light-panel p-4 text-center" style="color: #64748b;">
                                Aún no hay rutinas registradas.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer class="gym-admin-footer">
        GymControl | Sistema de Gestión de Gimnasios <?php echo date('Y'); ?>
    </footer>

    <?php
        $toastMensaje = $mensajeError ?: $mensajeExito;
        $toastTipo    = $mensajeError ? 'danger' : 'success';
        require __DIR__ . '/../inc/toast.php';
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
