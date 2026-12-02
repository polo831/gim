<?php
require_once __DIR__ . '/../../controllers/AdminAuthController.php';

if (AdminAuthController::estaAutenticadoAdmin()) {
    header("Location: dashboard.php");
    exit();
}

AdminAuthController::iniciarSesion();

if (empty($_SESSION['admin_reset'])) {
    header("Location: recuperar_password.php");
    exit();
}

$reset = $_SESSION['admin_reset'];
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = $_POST['codigo'] ?? '';
    $nueva  = $_POST['nueva_password'] ?? '';
    $conf   = $_POST['confirmar_password'] ?? '';

    $res = AdminAuthController::restablecerPassword($codigo, $nueva, $conf);

    if ($res['status']) {
        header("Location: login.php?msg=password_actualizada");
        exit();
    } else {
        $error = $res['error'];
        if (empty($_SESSION['admin_reset'])) {
            $reset = null;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymControl - Verificar Código</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/gim/public/css/gym-auth.css?v=<?php echo @filemtime(__DIR__ . '/../../../public/css/gym-auth.css'); ?>" rel="stylesheet">
</head>
<body class="gym-auth-body">

    <main class="gym-card">
        <header class="gym-brand">
            <div class="gym-logo-box" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6.5 6.5v11"/>
                    <path d="M17.5 6.5v11"/>
                    <path d="M3.5 8.5v7"/>
                    <path d="M20.5 8.5v7"/>
                    <path d="M6.5 12h11"/>
                </svg>
            </div>
            <h1 class="gym-brand-title">
                <span class="brand-white">Gym</span><span class="brand-blue">Control</span>
            </h1>

            <div class="gym-role-pill">
                <span>Nueva Contraseña</span>
            </div>
        </header>

        <div class="gym-divider"></div>

        <?php if ($reset): ?>
            <div class="gym-alert-info">
                <div>
                    <?php if (!empty($reset['enviado_email'])): ?>
                        Enviamos un código de 6 dígitos a <strong><?php echo htmlspecialchars($reset['email_enmascarado'] ?? $reset['usuario']); ?></strong>. Revisá tu bandeja de entrada o spam.
                    <?php elseif (!empty($reset['email_error'])): ?>
                        No se pudo enviar el correo (<?php echo htmlspecialchars($reset['email_error']); ?>).
                        <?php if (!empty($reset['es_local'])): ?>
                            <div class="mt-1">Código local: <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($reset['codigo']); ?></span></div>
                        <?php endif; ?>
                    <?php elseif (!empty($reset['es_local'])): ?>
                        SMTP aún no está configurado en <code>.env</code>. Código temporal para <strong><?php echo htmlspecialchars($reset['usuario']); ?></strong>:
                        <span class="badge bg-primary ms-1 fs-6"><?php echo htmlspecialchars($reset['codigo']); ?></span>
                    <?php else: ?>
                        Ingresá el código de verificación generado para <strong><?php echo htmlspecialchars($reset['usuario']); ?></strong>.
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="gym-alert-error alert-dismissible fade show" role="alert">
                <span>⚠️ <?php echo htmlspecialchars($error); ?></span>
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <form action="verificar_codigo.php" method="POST">
            <div class="gym-field-group">
                <label for="codigo" class="gym-field-label">
                    <span>Código de verificación (6 dígitos)</span>
                </label>
                <div class="gym-input-wrap">
                    <span class="gym-input-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </span>
                    <input
                        id="codigo"
                        type="text"
                        name="codigo"
                        inputmode="numeric"
                        maxlength="6"
                        class="gym-input"
                        placeholder="Ej: 123456"
                        required
                        autofocus
                        autocomplete="one-time-code"
                    >
                </div>
            </div>

            <div class="gym-field-group">
                <label for="nueva_password" class="gym-field-label">
                    <span>Nueva contraseña</span>
                </label>
                <div class="gym-input-wrap">
                    <span class="gym-input-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input
                        id="nueva_password"
                        type="password"
                        name="nueva_password"
                        class="gym-input gym-input--has-toggle"
                        placeholder="Mínimo 4 caracteres"
                        required
                        autocomplete="new-password"
                    >
                    <button type="button" class="gym-toggle-pass" data-target="nueva_password" aria-label="Mostrar u ocultar contraseña">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="gym-field-group">
                <label for="confirmar_password" class="gym-field-label">
                    <span>Confirmar contraseña</span>
                </label>
                <div class="gym-input-wrap">
                    <span class="gym-input-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input
                        id="confirmar_password"
                        type="password"
                        name="confirmar_password"
                        class="gym-input gym-input--has-toggle"
                        placeholder="Repetí tu contraseña"
                        required
                        autocomplete="new-password"
                    >
                    <button type="button" class="gym-toggle-pass" data-target="confirmar_password" aria-label="Mostrar u ocultar contraseña">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="gym-btn-primary">
                <span>Restablecer Contraseña</span>
            </button>
        </form>

        <div class="gym-link-row d-flex justify-content-between align-items-center">
            <a href="recuperar_password.php" class="gym-link">Solicitar otro código</a>
            <a href="login.php" class="gym-link">Volver al Login</a>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.gym-toggle-pass[data-target]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.getAttribute('data-target'));
                if (input) input.type = (input.type === 'password') ? 'text' : 'password';
            });
        });
    </script>
</body>
</html>
