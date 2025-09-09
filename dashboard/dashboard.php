<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - COPFLOW</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../activos/css/output.css" />
    <link rel="stylesheet" href="../activos/css/dashboard.css" />
    <link rel="stylesheet" href="../activos/css/modales_copflow.css" />
    <!-- Iconos y fuentes -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet" />
</head>

<body>
    <div class="app-layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">C</div>
                    <div class="logo-text">COPFLOW</div>
                </div>
            </div>

            <div class="user-section">
                <div class="user-card">
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
                    <div class="user-name">
                        <?php echo "Bienvenido, " . htmlspecialchars($_SESSION['user_name']); ?>
                    </div>
                </div>
            </div>

            <nav class="nav-section">
                <div class="nav-group">
                    <h3 class="nav-group-title">Gestión</h3>
                    <ul class="nav-menu">
                        <li class="nav-item">
                            <button class="nav-link active" data-section="usuariosSection">
                                <i class="nav-icon ri-user-settings-line"></i>
                                <span class="nav-text">Usuarios</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-section="operariosSection">
                                <i class="nav-icon ri-team-line"></i>
                                <span class="nav-text">Operarios</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-section="reportesSection">
                                <i class="nav-icon ri-bar-chart-line"></i>
                                <span class="nav-text">Reportes</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="nav-group">
                    <h3 class="nav-group-title">Configuración</h3>
                    <ul class="nav-menu">
                        <li class="nav-item">
                            <button class="nav-link" data-section="perfilSection">
                                <i class="nav-icon ri-user-line"></i>
                                <span class="nav-text">Mi Perfil</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-section="configuracionSection">
                                <i class="nav-icon ri-settings-line"></i>
                                <span class="nav-text">Configuración</span>
                            </button>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="sidebar-footer">
                <button class="logout-btn" id="logoutBtn">
                    <i class="ri-logout-box-line"></i>
                    <span class="logout-btn-text">Cerrar sesión</span>
                </button>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="main-wrapper">
            <!-- Botón Toggle Sidebar -->
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="ri-menu-line"></i>
            </button>

            <!-- Header -->
            <header class="main-header">
                <div class="header-content">
                    <h1 class="page-title">Dashboard de Gestión</h1>
                </div>
            </header>

            <!-- Main Content -->
            <main class="main-content">
                <section id="usuariosSection" class="content-section"></section>
                <section id="operariosSection" class="content-section"></section>
                <section id="reportesSection" class="content-section"></section>
                <section id="perfilSection" class="content-section"></section>
                <section id="configuracionSection" class="content-section"></section>
            </main>
        </div>

        <!-- Mobile Overlay -->
        <div class="mobile-overlay" id="mobileOverlay"></div>
    </div>

    <!-- Modales -->
    <?php include __DIR__ . '/../modales/notificacion_confirmacion.php'; ?>
    <?php include __DIR__ . '/../modales/notificacion_error.php'; ?>
    <?php include __DIR__ . '/../modales/notificacion_exito.php'; ?>

    <!-- JavaScript - ORDEN SIMPLE -->
    <script src="/public_html/dashboard/paginas/usuarios/comportamientos/usuarios.js"></script>
    <script src="../activos/js/dashboard.js"></script>
</body>

</html>