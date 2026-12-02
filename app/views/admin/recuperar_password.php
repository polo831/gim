<?php
require_once __DIR__ . '/../../controllers/AdminAuthController.php';

if (AdminAuthController::estaAutenticadoAdmin()) {
    header("Location: dashboard.php");
    exit();
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $res = AdminAuthController::solicitarRecuperacion($usuario);

    if ($res['status']) {
        header("Location: verificar_codigo.php");
        exit();
    } else {
        $error = $res['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymControl - Recuperar Contraseña</title>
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
            <p class="gym-brand-subtitle">Sistema de Gestión del Gimnasio</p>

            <div class="gym-role-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <span>Recuperar Contraseña</span>
            </div>
        </header>

        <div class="gym-divider"></div>

        <h2 class="gym-welcome-title">¿Olvidaste tu contraseña?</h2>
        <p class="gym-helper-text">Ingresá tu usuario o correo de administrador para generar un código de verificación.</p>

        <?php if ($error): ?>
            <div class="gym-alert-error alert-dismissible fade show" role="alert">
                <span>⚠️ <?php echo htmlspecialchars($error); ?></span>
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <form action="recuperar_password.php" method="POST">
            <div class="gym-field-group">
                <label for="usuario" class="gym-field-label">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span>Usuario o Correo</span>
                </label>
                <div class="gym-input-wrap">
                    <span class="gym-input-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input
                        id="usuario"
                        type="text"
                        name="usuario"
                        class="gym-input"
                        placeholder="admin@gym.com"
                        required
                        autofocus
                        autocomplete="username"
                        value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>"
                    >
                </div>
            </div>

            <button type="submit" class="gym-btn-primary">
                <span>Generar Código</span>
            </button>
        </form>

        <div class="gym-link-row">
            <a href="login.php" class="gym-link">
                <span>← Volver al Login</span>
            </a>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
