<?php
require_once __DIR__ . '/../../controllers/AdminAuthController.php';

// Si ya está logueado como admin, va directo al dashboard
if (AdminAuthController::estaAutenticadoAdmin()) {
    header("Location: dashboard.php");
    exit();
}

$error = null;
$exito = (isset($_GET['msg']) && $_GET['msg'] === 'password_actualizada')
    ? 'Contraseña actualizada correctamente. Ya podés iniciar sesión.'
    : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    $res = AdminAuthController::login($usuario, $password);

    if ($res['status']) {
        header("Location: dashboard.php");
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
    <title>GymControl - Acceso Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/gim/public/css/gym-auth.css?v=<?php echo @filemtime(__DIR__ . '/../../../public/css/gym-auth.css'); ?>" rel="stylesheet">
</head>
<body class="gym-auth-body">

    <main class="gym-card">
        <header class="gym-brand">
            <div class="gym-logo-box" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6.5 6.5v11"/>
                    <path d="M17.5 6.5v11"/>
                    <path d="M3.5 8.5v7"/>
                    <path d="M20.5 8.5v7"/>
                    <path d="M6.5 12h11"/>
                    <rect x="2" y="9.5" width="1.5" height="5" rx="0.5" fill="currentColor" stroke="none"/>
                    <rect x="20.5" y="9.5" width="1.5" height="5" rx="0.5" fill="currentColor" stroke="none"/>
                </svg>
            </div>
            <h1 class="gym-brand-title">
                <span class="brand-white">Gym</span><span class="brand-blue">Control</span>
            </h1>
            <p class="gym-brand-subtitle">Sistema de Gestión del Gimnasio</p>

            <div class="gym-role-pill">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                <span>Acceso Administrativo</span>
            </div>
        </header>

        <div class="gym-divider"></div>

        <h2 class="gym-welcome-title">Bienvenido</h2>
        <p class="gym-helper-text">Ingresá tus credenciales para continuar.</p>

        <?php if ($exito): ?>
            <div class="gym-alert-success alert-dismissible fade show" role="alert">
                <span>✅ <?php echo htmlspecialchars($exito); ?></span>
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="gym-alert-error alert-dismissible fade show" role="alert">
                <span>⚠️ <?php echo htmlspecialchars($error); ?></span>
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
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
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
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

            <div class="gym-field-group">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="gym-field-label mb-0">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <span>Contraseña</span>
                    </label>
                    <a href="recuperar_password.php" class="gym-forgot-link">¿Olvidaste tu contraseña?</a>
                </div>
                <div class="gym-input-wrap">
                    <span class="gym-input-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="gym-input gym-input--has-toggle"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                    <button
                        type="button"
                        class="gym-toggle-pass"
                        id="togglePassword"
                        aria-label="Mostrar u ocultar contraseña"
                        title="Mostrar u ocultar contraseña"
                    >
                        <svg id="eyeOpen" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eyeClosed" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="gym-btn-primary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <polyline points="10 17 15 12 10 7"/>
                    <line x1="15" y1="12" x2="3" y2="12"/>
                </svg>
                <span>Iniciar Sesión</span>
            </button>
        </form>

        <div class="gym-link-row">
            <a href="/gim/app/views/index.php" class="gym-link">
                <span>← Volver al Tótem de Entrada (DNI)</span>
            </a>
        </div>

        <div class="gym-divider"></div>

        <div class="gym-footer-note">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
            <span>Área exclusiva para personal autorizado</span>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const toggleBtn = document.getElementById('togglePassword');
            const passInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');

            if (toggleBtn && passInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passInput.type === 'password';
                    passInput.type = isPassword ? 'text' : 'password';
                    eyeOpen.style.display = isPassword ? 'none' : 'block';
                    eyeClosed.style.display = isPassword ? 'block' : 'none';
                });
            }
        })();
    </script>
</body>
</html>
