<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymControl - Control de Acceso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/gim/public/css/gym-auth.css?v=<?php echo @filemtime(__DIR__ . '/../../public/css/gym-auth.css'); ?>" rel="stylesheet">
</head>
<body class="gym-auth-body">

    <main class="gym-card">
        <header class="gym-brand">
            <div class="gym-logo-box" aria-hidden="true">
                <!-- Icono de mancuerna / pesa -->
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
        </header>

        <div class="gym-divider gym-divider--glow"></div>

        <h2 class="gym-section-title">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                <polyline points="10 17 15 12 10 7"/>
                <line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
            <span>CONTROL DE ACCESO</span>
        </h2>

        <p class="gym-helper-text">
            Por favor, ingresá tu número de DNI<br>
            para registrar tu ingreso o egreso.
        </p>

        <form action="/gim/app/views/resultado_dni.php" method="POST">
            <div class="gym-field-group">
                <div class="gym-input-wrap">
                    <span class="gym-input-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <circle cx="8" cy="11" r="2"/>
                            <path d="M5.5 16c.6-1.4 1.8-2 2.5-2s1.9.6 2.5 2"/>
                            <line x1="14" y1="10" x2="19" y2="10"/>
                            <line x1="14" y1="14" x2="18" y2="14"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        name="dni"
                        inputmode="numeric"
                        class="gym-input"
                        placeholder="Ej: 35123456"
                        required
                        autofocus
                        autocomplete="off"
                    >
                </div>
            </div>

            <button type="submit" class="gym-btn-primary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                <span>Verificar Ingreso</span>
            </button>
        </form>

        <div class="gym-divider gym-divider--glow"></div>

        <div class="gym-link-row" style="margin-top: 0;">
            <a href="/gim/app/views/admin/dashboard.php" class="gym-link">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.79 1 1.51 1H21a2 2 0 1 1 0 4h-.09c-.72 0-1.25.4-1.51 1Z"/>
                </svg>
                <span>Panel de Administración</span>
            </a>
        </div>
    </main>

</body>
</html>
