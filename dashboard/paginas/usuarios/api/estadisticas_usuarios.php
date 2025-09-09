<?php
require_once __DIR__ . "/../../../../configuracion/bd.php";
require_once __DIR__ . '/../../../../logs/logger.php';


// Validar que existe el ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: /public_html/dashboard/paginas/usuarios/usuarios.php');
    exit;
}

$user_id = (int)$_GET['id'];

// Consultar roles disponibles
$roles_sql = "SELECT DISTINCT role FROM users ORDER BY role";
$roles_result = $conexion->query($roles_sql);
$roles = [];
while ($role = $roles_result->fetch_assoc()) {
    $roles[] = $role['role'];
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - COPFLOW</title>
    <link rel="stylesheet" href="/public_html/dashboard/paginas/usuarios/comportamientos/usuarios.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    <!-- Overlay de carga -->
    <div class="user-loading-overlay fixed inset-0 bg-black bg-opacity-30 z-50 flex items-center justify-center">
        <div class="bg-white p-5 rounded-xl shadow-xl flex items-center space-x-4">
            <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <span class="text-lg font-medium text-gray-700">Cargando información del usuario...</span>
        </div>
    </div>

    <div class="container mx-auto py-8 px-4">
        <div class="glass-header rounded-3xl p-8 mb-8 text-white user-header">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1
                        class="text-4xl font-bold mb-2 bg-gradient-to-r from-white to-blue-100 bg-clip-text text-transparent">
                        Editar Usuario: <span class="text-blue-500">Cargando...</span>
                    </h1>
                    <p class="text-blue-100 text-lg">ID: -- | Email: -- | Creado: --</p>
                </div>
                <div class="mt-6 lg:mt-0">
                    <a href="/public_html/dashboard/paginas/usuarios/usuarios.php" class="action-btn btn-return">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Volver a Usuarios
                    </a>
                </div>
            </div>
        </div>

        <div class="form-glass rounded-2xl p-8 shadow-2xl max-w-4xl mx-auto">
            <form id="editarUsuarioForm" method="POST" class="space-y-6">
                <div class="form-section mb-8">
                    <h2 class="text-xl font-semibold text-gray-700 mb-4 pb-2 border-b border-gray-200">
                        Información Personal
                    </h2>

                    <div class="grid grid-cols-1 gap-6">
                        <div class="form-group">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                Nombre Completo <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" required
                                class="form-input w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                placeholder="Ej. Juan Pérez">
                            <p class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <div class="form-group">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                Correo Electrónico <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email" id="email" required
                                class="form-input w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                placeholder="Ej. juan.perez@ejemplo.com">
                            <p class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>
                    </div>
                </div>

                <div class="form-section mb-8">
                    <h2 class="text-xl font-semibold text-gray-700 mb-4 pb-2 border-b border-gray-200">
                        Contraseña
                    </h2>

                    <div class="mb-4">
                        <div class="flex items-center">
                            <input type="checkbox" name="reset_password" id="reset_password"
                                class="form-checkbox h-5 w-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300">
                            <label for="reset_password" class="ml-2 block text-sm text-gray-700">
                                Cambiar contraseña
                            </label>
                        </div>
                    </div>

                    <div id="passwordFields" class="grid grid-cols-1 gap-6 hidden">
                        <div class="form-group">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                Nueva Contraseña <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" name="password" id="password"
                                    class="form-input w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pr-24"
                                    placeholder="Nueva contraseña