<?php
$secActivo = $secActivo ?? 'inicio';
$adminNombre = $_SESSION['admin_nombre'] ?? 'Administrador';

$navItems = [
    'inicio' => [
        'label' => 'Inicio',
        'icon'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
    ],
    'socios' => [
        'label' => 'Socios',
        'icon'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    ],
    'cuotas' => [
        'label' => 'Cuotas',
        'icon'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>',
    ],
    'asistencias' => [
        'label' => 'Asistencias',
        'icon'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><path d="m9 14 2 2 4-4"/></svg>',
    ],
    'planes' => [
        'label' => 'Planes',
        'icon'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
    ],
    'rutinas' => [
        'label' => 'Rutinas',
        'icon'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 6.5v11"/><path d="M17.5 6.5v11"/><path d="M3.5 8.5v7"/><path d="M20.5 8.5v7"/><path d="M6.5 12h11"/></svg>',
    ],
];
?>
<header>
    <div class="gym-admin-topbar">
        <div class="gym-admin-container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a class="gym-nav-brand" href="dashboard.php?sec=inicio">
                <span class="gym-nav-logo" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6.5 6.5v11"/>
                        <path d="M17.5 6.5v11"/>
                        <path d="M3.5 8.5v7"/>
                        <path d="M20.5 8.5v7"/>
                        <path d="M6.5 12h11"/>
                    </svg>
                </span>
                <span class="gym-nav-title">
                    <span class="brand-white">Gym</span><span style="color:#1d9bf0;">Control</span>
                </span>
            </a>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="gym-admin-user">
                    <span class="gym-admin-user-icon" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <span><?php echo htmlspecialchars($adminNombre); ?> | Administrador</span>
                </span>
                <a href="logout.php" class="gym-btn-logout">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>Cerrar Sesión</span>
                </a>
            </div>
        </div>
    </div>

    <nav class="gym-admin-subnav" aria-label="Navegación principal del administrador">
        <div class="gym-admin-container">
            <ul class="gym-admin-navlist">
                <?php foreach ($navItems as $slug => $item): ?>
                    <li>
                        <a
                            href="dashboard.php?sec=<?php echo $slug; ?>"
                            class="gym-admin-navlink <?php echo ($secActivo === $slug) ? 'active' : ''; ?>"
                        >
                            <?php echo $item['icon']; ?>
                            <span><?php echo $item['label']; ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
</header>
