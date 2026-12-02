<?php
require_once __DIR__ . '/../controllers/SocioController.php';
$res = SocioController::verificarIngreso();

if (!$res) {
    header("Location: index.php");
    exit();
}

$permitido = ($res['encontrado'] && $res['permitido']);
$diasRestantes = isset($res['dias_restantes']) ? (int)$res['dias_restantes'] : 0;
$fechaVenc = isset($res['vencimiento']) ? date('d/m/Y', strtotime($res['vencimiento'])) : '-';
$cardClass = $permitido ? 'gym-card--success' : 'gym-card--danger';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymControl - Resultado de Acceso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/gim/public/css/gym-auth.css?v=<?php echo @filemtime(__DIR__ . '/../../public/css/gym-auth.css'); ?>" rel="stylesheet">
    <?php if (!$res['encontrado']): ?>
        <meta http-equiv="refresh" content="5;url=index.php">
    <?php endif; ?>
</head>
<body class="gym-auth-body">

    <main class="gym-card gym-card--wide text-center <?php echo $cardClass; ?>">
        <header class="gym-brand">
            <div class="gym-logo-box" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6.5 6.5v11"/>
                    <path d="M17.5 6.5v11"/>
                    <path d="M3.5 8.5v7"/>
                    <path d="M20.5 8.5v7"/>
                    <path d="M6.5 12h11"/>
                </svg>
            </div>
            <div class="gym-brand-title">
                <span class="brand-white">Gym</span><span class="brand-blue">Control</span>
            </div>
        </header>

        <div class="gym-divider gym-divider--glow"></div>

        <?php if ($res['encontrado']): ?>
            <?php if ($res['permitido']): ?>
                <div class="mb-2" style="color: #4ade80;">
                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
                <h1 class="h4 fw-bold mb-1 text-white">¡ACCESO PERMITIDO!</h1>
                <h2 class="h6 fw-bold mb-2" style="color: #38bdf8;"><?php echo htmlspecialchars($res['nombre']); ?></h2>
                <p class="small mb-2" style="color: #cbd5e1;">Tu cuota está al día.</p>

                <div class="gym-status-box my-2 p-3">
                    <div class="text-uppercase fw-bold mb-1" style="color: #94a3b8; font-size: 0.72rem; letter-spacing: 0.06em;">
                        Estado de tu membresía
                    </div>

                    <?php if ($diasRestantes > 1): ?>
                        <div class="fs-5 fw-bold mb-1" style="color: #4ade80;">
                            Te quedan <span class="badge bg-success px-2 py-1 fs-6"><?php echo $diasRestantes; ?> días</span> de saldo
                        </div>
                    <?php elseif ($diasRestantes == 1): ?>
                        <div class="fs-5 fw-bold text-warning mb-1">
                            ⚠️ ¡Te queda <span class="badge bg-warning text-dark px-2 py-1 fs-6">1 solo día</span> de saldo!
                        </div>
                    <?php else: ?>
                        <div class="fs-5 fw-bold text-warning mb-1">
                            ⚠️ ¡Tu cuota vence hoy!
                        </div>
                    <?php endif; ?>

                    <div class="gym-divider my-2"></div>
                    <div class="small" style="color: #cbd5e1;">
                        Fecha de vencimiento: <strong class="text-white"><?php echo $fechaVenc; ?></strong>
                    </div>
                </div>

            <?php else: ?>
                <div class="mb-2" style="color: #f87171;">
                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="15" y1="9" x2="9" y2="15"/>
                        <line x1="9" y1="9" x2="15" y2="15"/>
                    </svg>
                </div>
                <h1 class="h4 fw-bold mb-1 text-white">ACCESO DENEGADO</h1>
                <h2 class="h6 fw-bold mb-2" style="color: #f87171;"><?php echo htmlspecialchars($res['nombre']); ?></h2>
                <p class="small mb-2" style="color: #cbd5e1;">Tu cuota se encuentra vencida.</p>

                <div class="gym-status-box my-2 p-3" style="border-color: rgba(248, 113, 113, 0.35);">
                    <div class="text-uppercase fw-bold mb-1" style="color: #f87171; font-size: 0.72rem; letter-spacing: 0.06em;">
                        Sin saldo disponible
                    </div>

                    <div class="fs-6 fw-bold mb-1" style="color: #fca5a5;">
                        <?php if ($diasRestantes < 0): ?>
                            Cuota vencida hace <?php echo abs($diasRestantes); ?> día(s)
                        <?php else: ?>
                            Cuota vencida
                        <?php endif; ?>
                    </div>

                    <div class="gym-divider my-2"></div>
                    <div class="small" style="color: #cbd5e1;">
                        Venció el: <strong class="text-white"><?php echo $fechaVenc; ?></strong>
                    </div>

                    <div class="gym-alert gym-alert--warning mt-2 mb-0 py-2 px-3 small fw-semibold">
                        Por favor, acércate a recepción para renovar tu cuota.
                    </div>
                </div>
            <?php endif; ?>

            <div class="mt-3 d-flex flex-wrap justify-content-center gap-2">
                <a href="perfil.php?dni=<?php echo urlencode($res['dni']); ?>" class="gym-btn-primary text-decoration-none px-3 py-2" style="width: auto; font-size: 0.88rem;">
                    Ver mi perfil
                </a>
                <a href="index.php" class="btn gym-btn-outline btn-sm px-3 py-2 d-inline-flex align-items-center">
                    Volver al Inicio
                </a>
            </div>

        <?php else: ?>
            <div class="mb-2" style="color: #f87171;">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <h1 class="h4 fw-bold mb-2 text-white">DNI NO REGISTRADO</h1>
            <p class="small mb-2" style="color: #e2e8f0;">El documento ingresado no figura en nuestra base de datos.</p>
            <p class="small mb-3" style="color: #94a3b8;">Por favor, acércate a administración para registrarte.</p>

            <div class="mt-2">
                <a href="index.php" class="gym-btn-primary text-decoration-none px-4 py-2" style="width: auto; font-size: 0.9rem;">
                    Volver al Inicio
                </a>
            </div>
            <p class="small mt-3 mb-0" style="color: #94a3b8; font-size: 0.76rem;">Esta pantalla volverá al inicio automáticamente en 5 segundos...</p>
        <?php endif; ?>
    </main>

</body>
</html>
