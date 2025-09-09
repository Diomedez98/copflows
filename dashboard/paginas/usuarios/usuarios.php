<?php
require_once __DIR__ . '/../../../configuracion/bd.php';
require_once __DIR__ . '/../../../logs/logger.php';
?>
<link rel="stylesheet" href="/public_html/dashboard/paginas/usuarios/comportamientos/usuarios.css">
<?php

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$role_filter = isset($_GET['role']) ? $_GET['role'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

writeLog("usuarios.php", "Filtros recibidos: search='$search', role='$role_filter', status='$status_filter', page=$page");

// Construir consulta con filtros
$where_conditions = [];
$params = [];
$types = '';

if (!empty($search)) {
    $where_conditions[] = "(name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'ss';
}
if (!empty($role_filter)) {
    $where_conditions[] = "role = ?";
    $params[] = $role_filter;
    $types .= 's';
}
if (!empty($status_filter)) {
    $where_conditions[] = "status = ?";
    $params[] = $status_filter;
    $types .= 's';
}
$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Consulta para contar total de registros
$count_sql = "SELECT COUNT(*) as total FROM users $where_clause";
$count_stmt = $conexion->prepare($count_sql);
if (!empty($params)) {
    $count_stmt->bind_param($types, ...$params);
}
$count_stmt->execute();
$total_records = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Consulta principal con paginación
$sql = "SELECT id, name, email, role, status, created_at FROM users $where_clause ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conexion->prepare($sql);
if (!empty($params)) {
    $params[] = $records_per_page;
    $params[] = $offset;
    $types .= 'ii';
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param('ii', $records_per_page, $offset);
}
$stmt->execute();
$result = $stmt->get_result();

$roles_sql = "SELECT DISTINCT role FROM users ORDER BY role";
$roles_result = $conexion->query($roles_sql);
$roles = [];
while ($role = $roles_result->fetch_assoc()) {
    $roles[] = $role['role'];
}

?>
<div class="users-module min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 p-6">
    <div class="glass-header rounded-3xl p-8 mb-8 text-white">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1
                    class="text-4xl font-bold mb-2 bg-gradient-to-r from-white to-blue-100 bg-clip-text text-transparent">
                    Gestión de Usuarios
                </h1>
                <p class="text-blue-100 text-lg">Administra y controla los usuarios del sistema COPFLOW</p>
            </div>
            <div class="mt-6 lg:mt-0">
                <button onclick="mostrarModalNuevoUsuario()" class="action-btn btn-add">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Nuevo Usuario
                </button>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <?php
        $stats_queries = [
            'total' => "SELECT COUNT(*) as count FROM users",
            'active' => "SELECT COUNT(*) as count FROM users WHERE status = 'activo'",
            'inactive' => "SELECT COUNT(*) as count FROM users WHERE status = 'inactivo'",
            'admins' => "SELECT COUNT(*) as count FROM users WHERE role = 'admin'"
        ];
        $stats = [];
        foreach ($stats_queries as $key => $query) {
            $stmt = $conexion->prepare($query);
            $stmt->execute();
            $stats[$key] = $stmt->get_result()->fetch_assoc()['count'];
        }
        ?>
        <div class="stats-card rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Usuarios</p>
                    <p class="text-3xl font-bold text-gray-800" id="stats-total"><?= $stats['total'] ?></p>
                </div>
                <div
                    class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="stats-card rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Usuarios Activos</p>
                    <p class="text-3xl font-bold text-green-600" id="stats-active"><?= $stats['active'] ?></p>
                </div>
                <div
                    class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="stats-card rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Usuarios Inactivos</p>
                    <p class="text-3xl font-bold text-red-500" id="stats-inactive"><?= $stats['inactive'] ?></p>
                </div>
                <div
                    class="w-12 h-12 bg-gradient-to-r from-red-500 to-pink-500 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="stats-card rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Administradores</p>
                    <p class="text-3xl font-bold text-purple-600" id="stats-admins"><?= $stats['admins'] ?></p>
                </div>
                <div
                    class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <div class="filter-glass rounded-2xl p-6 mb-8">
        <form id="filtroUsuariosForm" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Usuario</label>
                <div class="relative">
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                        placeholder="Nombre o email..."
                        class="search-input w-full pl-10 pr-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filtrar por Rol</label>
                <select name="role"
                    class="filter-select w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Todos los roles</option>
                    <?php foreach ($roles as $role): ?>
                    <option value="<?= htmlspecialchars($role) ?>" <?= $role_filter === $role ? 'selected' : '' ?>>
                        <?= ucfirst(htmlspecialchars($role)) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filtrar por Estado</label>
                <select name="status"
                    class="filter-select w-full px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Todos los estados</option>
                    <option value="activo" <?= $status_filter === 'activo' ? 'selected' : '' ?>>Activo</option>
                    <option value="inactivo" <?= $status_filter === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
            <div class="md:col-span-1 flex justify-end">
                <button type="button" id="limpiarFiltrosBtn" class="action-btn btn-clear w-full lg:w-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Limpiar Filtros
                </button>
            </div>
        </form>
    </div>
    <div class="table-glass rounded-2xl overflow-hidden shadow-2xl">
        <?php if ($result->num_rows === 0): ?>
        <div class="empty-state p-12 text-center rounded-2xl">
            <div
                class="w-20 h-20 bg-gradient-to-br from-yellow-400/20 to-orange-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No se encontraron usuarios</h3>
            <p class="text-gray-500 mb-6">No hay usuarios que coincidan con los criterios de búsqueda.</p>
            <a href="?" class="action-btn btn-edit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Limpiar filtros
            </a>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">ID
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                            Usuario</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Rol
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                            Estado</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                            Fecha</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700 uppercase tracking-wider">
                            Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php while ($u = $result->fetch_assoc()): ?>
                    <tr data-user-id="<?= $u['id'] ?>"
                        class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-purple-50/50 transition-all duration-300">
                        <td class="px-6 py-4 text-sm text-gray-500"><?= $u['id'] ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($u['name']) ?></td>
                        <td class="px-6 py-4"><?= ucfirst(htmlspecialchars($u['role'])) ?></td>
                        <td class="px-6 py-4 user-status"><?= ucfirst(htmlspecialchars($u['status'])) ?></td>
                        <td class="px-6 py-4 text-sm text-gray-500"><?= date('d/m/Y', strtotime($u['created_at'])) ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="acciones-btn-group">
                                <a href="#" onclick="verUsuario(<?= $u['id'] ?>)" class="action-btn btn-view text-xs">
                                    Ver
                                </a>
                                <a href="#" onclick="editarUsuario(<?= $u['id'] ?>)"
                                    class="action-btn btn-edit text-xs">
                                    Editar
                                </a>
                                <form method="POST"
                                    action="/public_html/dashboard/paginas/usuarios/api/cambiar_estado_usuario.php"
                                    style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                    <input type="hidden" name="status"
                                        value="<?= $u['status'] === 'activo' ? 'inactivo' : 'activo' ?>">
                                    <button type="button" class="action-btn btn-toggle text-xs"
                                        onclick="toggleEstado(<?= $u['id'] ?>, '<?= $u['status'] ?>', '<?= htmlspecialchars($u['name']) ?>')">
                                        <?= $u['status'] === 'activo' ? 'Desactivar' : 'Activar' ?>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
    <?php if ($total_pages > 1): ?>
    <div class="flex items-center justify-between mt-8">
        <div class="text-sm text-gray-600">
            Mostrando <?= (($page - 1) * $records_per_page) + 1 ?> -
            <?= min($page * $records_per_page, $total_records) ?> de <?= $total_records ?> usuarios
        </div>
        <div class="flex items-center space-x-2">
            <?php if ($page > 1): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="pagination-btn">
                Anterior
            </a>
            <?php endif; ?>
            <?php
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                if ($start_page > 1): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => 1])) ?>" class="pagination-btn">1</a>
            <?php if ($start_page > 2): ?>
            <span class="px-3 py-1 text-gray-400">...</span>
            <?php endif;
                endif;
                for ($i = $start_page; $i <= $end_page; $i++): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
                class="pagination-btn <?= $i === $page ? 'pagination-active' : '' ?>"><?= $i ?></a>
            <?php endfor;
                if ($end_page < $total_pages):
                    if ($end_page < $total_pages - 1): ?>
            <span class="px-3 py-1 text-gray-400">...</span>
            <?php endif; ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $total_pages])) ?>"
                class="pagination-btn"><?= $total_pages ?></a>
            <?php endif; ?>
            <?php if ($page < $total_pages): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="pagination-btn">
                Siguiente
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php
$result->free();
$conexion->close();
?>