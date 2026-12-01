<?php
require_once __DIR__ . '/../../controllers/AdminAuthController.php';
AdminAuthController::verificarSesionAdmin();

require_once __DIR__ . '/../../controllers/SocioController.php';

// Si hacen clic en eliminar
if (isset($_GET['action']) && $_GET['action'] == 'eliminar') {
    SocioController::borrar();
}

$socios = SocioController::listar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymControl - Panel de Administración</title>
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
                <a href="../index.php" class="btn gym-btn-outline btn-sm px-3">Tótem DNI</a>
                <a href="logout.php" class="btn btn-danger btn-sm fw-semibold px-3" style="border-radius: 10px;">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="color: #0f172a;">Gestión de Socios</h2>
                <p class="small mb-0" style="color: #475569;">Control de membresías, cuotas, pagos y registros de asistencia</p>
            </div>
            <a href="form_socio.php" class="btn gym-btn-sm-primary px-4 py-2">+ Nuevo Socio</a>
        </div>

        <div class="gym-light-panel overflow-hidden">
            <div class="table-responsive">
                <table class="table gym-light-table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>DNI</th>
                            <th>Socio</th>
                            <th>Teléfono</th>
                            <th class="text-center">Fecha de Pago</th>
                            <th class="text-center">Vencimiento</th>
                            <th class="text-center">Días de Saldo</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Último Ingreso Tótem</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($socios)): ?>
                            <?php foreach ($socios as $socio): 
                                $hoy = date('Y-m-d');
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
                                        ? '<span class="badge bg-success-subtle text-success border border-success mt-1">Permitido</span>' 
                                        : '<span class="badge bg-danger-subtle text-danger border border-danger mt-1">Denegado</span>';
                                    $ultimoIngresoFmt = "<div class='small fw-semibold text-dark'>📅 {$horaIngreso} hs</div>{$icono}";
                                }
                            ?>
                                <tr>
                                    <td class="fw-bold" style="color: #0369a1;"><?php echo htmlspecialchars($socio->dni); ?></td>
                                    <td>
                                        <div class="fw-bold" style="color: #0f172a;"><?php echo htmlspecialchars($socio->nombre . ' ' . $socio->apellido); ?></div>
                                        <small style="color: #64748b;"><?php echo htmlspecialchars($socio->email ?? ''); ?></small>
                                    </td>
                                    <td style="color: #334155;"><?php echo htmlspecialchars($socio->telefono ?: '-'); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border border-secondary-subtle px-2 py-1 fw-semibold">
                                            📅 <?php echo $fechaPagoFmt; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-bold <?php echo $alDia ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo $fechaVencFmt; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($alDia): ?>
                                            <?php if ($diasRestantes > 1): ?>
                                                <span class="badge bg-success-subtle text-success border border-success px-2 py-1 fw-semibold"><?php echo $diasRestantes; ?> días</span>
                                            <?php elseif ($diasRestantes == 1): ?>
                                                <span class="badge bg-warning text-dark px-2 py-1 fw-semibold">1 día restante</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark px-2 py-1 fw-semibold">Vence hoy</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1 fw-semibold">
                                                Vencido (<?php echo $diasRestantes < 0 ? abs($diasRestantes) . ' d' : 'hoy'; ?>)
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($alDia): ?>
                                            <span class="badge bg-success px-2 py-1">Al día</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger px-2 py-1">Vencido</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php echo $ultimoIngresoFmt; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="form_socio.php?id=<?php echo $socio->id_socio; ?>" class="btn btn-outline-primary btn-sm fw-semibold px-2" style="border-radius: 8px;" title="Editar socio">✏️ Editar</a>
                                            <a href="dashboard.php?action=eliminar&id=<?php echo $socio->id_socio; ?>" class="btn btn-outline-danger btn-sm px-2" style="border-radius: 8px;" onclick="return confirm('¿Estás seguro de eliminar este socio?');" title="Eliminar socio">🗑️</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-5" style="color: #64748b;">
                                    <div class="display-6 mb-2">👥</div>
                                    No hay socios registrados en el sistema.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
