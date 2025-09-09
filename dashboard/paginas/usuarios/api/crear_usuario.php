<?php

/**
 * API para crear usuarios - CopFlow v3.0
 * @author Diomedez98
 * @description API para crear usuarios en la tabla users
 */

// Headers de respuesta
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido. Solo POST',
        'code' => 'METHOD_NOT_ALLOWED'
    ]);
    exit;
}

// Incluir dependencias
require_once __DIR__ . '/../../../../configuracion/bd.php';
require_once __DIR__ . '/../../../../logs/logger.php';

// Función de logging específica
function logCrearUsuario($mensaje, $datos = null)
{
    $logData = [
        'timestamp' => date('Y-m-d H:i:s'),
        'action' => 'crear_usuario',
        'message' => $mensaje,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
    ];

    if ($datos) {
        $logData['data'] = $datos;
    }

    writeLog('crear_usuario.api', json_encode($logData));
}

// Función de respuesta JSON
function respuesta($success, $message, $data = null, $code = null)
{
    $response = [
        'success' => $success,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];

    if ($data) $response['data'] = $data;
    if ($code) $response['code'] = $code;

    echo json_encode($response);
    exit;
}

// Función de validación de contraseña
function validarPassword($password)
{
    $errors = [];

    if (strlen($password) < 8) {
        $errors[] = 'Mínimo 8 caracteres';
    }

    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Debe contener una mayúscula';
    }

    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Debe contener una minúscula';
    }

    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Debe contener un número';
    }

    return empty($errors) ? null : implode(', ', $errors);
}

// Función de sanitización
function sanitizar($data)
{
    if (is_array($data)) {
        return array_map('sanitizar', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

try {
    logCrearUsuario('Iniciando proceso de creación de usuario');

    // Obtener datos del cuerpo de la petición
    $input = file_get_contents('php://input');

    if (empty($input)) {
        throw new Exception('No se recibieron datos');
    }

    $data = json_decode($input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Error en formato JSON: ' . json_last_error_msg());
    }

    logCrearUsuario('Datos recibidos', ['raw_data' => $data]);

    // Validar campos obligatorios
    $required_fields = ['name', 'email', 'password', 'role', 'status'];
    $missing_fields = [];

    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            $missing_fields[] = $field;
        }
    }

    if (!empty($missing_fields)) {
        throw new Exception('Campos obligatorios faltantes: ' . implode(', ', $missing_fields));
    }

    // Sanitizar datos
    $sanitized = sanitizar($data);

    // Validaciones específicas

    // 1. Validar nombre
    if (strlen($sanitized['name']) < 2) {
        throw new Exception('El nombre debe tener al menos 2 caracteres');
    }

    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/', $sanitized['name'])) {
        throw new Exception('El nombre solo puede contener letras y espacios');
    }

    // 2. Validar email
    if (!filter_var($sanitized['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Formato de email no válido');
    }

    // 3. Validar contraseña
    $passwordError = validarPassword($data['password']); // Usar contraseña sin sanitizar
    if ($passwordError) {
        throw new Exception('Contraseña inválida: ' . $passwordError);
    }

    // 4. Validar rol (según tu enum: 'admin','user')
    $roles_validos = ['admin', 'user'];
    if (!in_array($sanitized['role'], $roles_validos)) {
        throw new Exception('Rol no válido. Permitidos: ' . implode(', ', $roles_validos));
    }

    // 5. Validar estado (según tu enum: 'activo','inactivo')
    $estados_validos = ['activo', 'inactivo'];
    if (!in_array($sanitized['status'], $estados_validos)) {
        throw new Exception('Estado no válido. Permitidos: ' . implode(', ', $estados_validos));
    }

    logCrearUsuario('Validaciones completadas exitosamente');

    // Verificar conexión a BD
    if (!isset($conexion) || $conexion->connect_error) {
        throw new Exception('Error de conexión a la base de datos');
    }

    // Iniciar transacción
    $conexion->autocommit(false);

    try {
        // Verificar si el email ya existe
        $stmt_check = $conexion->prepare("SELECT id FROM users WHERE email = ?");
        if (!$stmt_check) {
            throw new Exception('Error preparando consulta de verificación: ' . $conexion->error);
        }

        $stmt_check->bind_param("s", $sanitized['email']);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $stmt_check->close();
            throw new Exception('El email ya está registrado en el sistema');
        }
        $stmt_check->close();

        logCrearUsuario('Email verificado como disponible');

        // Generar hash de contraseña
        $password_hash = password_hash($data['password'], PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,  // 64 MB
            'time_cost' => 4,        // 4 iteraciones
            'threads' => 3           // 3 hilos
        ]);

        if (!$password_hash) {
            throw new Exception('Error generando hash de contraseña');
        }

        logCrearUsuario('Hash de contraseña generado');

        // Insertar usuario (usando estructura exacta de tu tabla)
        $sql = "INSERT INTO users (
            name, 
            email, 
            password, 
            role, 
            status, 
            created_at, 
            updated_at
        ) VALUES (?, ?, ?, ?, ?, NOW(), NOW())";

        $stmt_insert = $conexion->prepare($sql);
        if (!$stmt_insert) {
            throw new Exception('Error preparando consulta de inserción: ' . $conexion->error);
        }

        $stmt_insert->bind_param(
            "sssss",
            $sanitized['name'],
            $sanitized['email'],
            $password_hash,
            $sanitized['role'],
            $sanitized['status']
        );

        if (!$stmt_insert->execute()) {
            throw new Exception('Error ejecutando inserción: ' . $stmt_insert->error);
        }

        $nuevo_id = $conexion->insert_id;
        $stmt_insert->close();

        // Confirmar transacción
        $conexion->commit();
        $conexion->autocommit(true);

        logCrearUsuario('Usuario creado exitosamente', [
            'user_id' => $nuevo_id,
            'email' => $sanitized['email'],
            'role' => $sanitized['role']
        ]);

        // Limpiar cache de estadísticas
        if (file_exists(__DIR__ . '/limpiar_cache_stats.php')) {
            include __DIR__ . '/limpiar_cache_stats.php';
            if (function_exists('limpiarCacheEstadisticas')) {
                limpiarCacheEstadisticas();
            }
        }

        // Respuesta exitosa
        respuesta(true, 'Usuario creado exitosamente', [
            'id' => $nuevo_id,
            'name' => $sanitized['name'],
            'email' => $sanitized['email'],
            'role' => $sanitized['role'],
            'status' => $sanitized['status'],
            'created_at' => date('Y-m-d H:i:s')
        ], 'USER_CREATED');
    } catch (Exception $e) {
        // Rollback de transacción
        $conexion->rollback();
        $conexion->autocommit(true);
        throw $e;
    }
} catch (Exception $e) {
    logCrearUsuario('Error en creación de usuario', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'input_data' => $data ?? null
    ]);

    http_response_code(400);
    respuesta(false, $e->getMessage(), null, 'CREATION_ERROR');
} catch (Throwable $e) {
    logCrearUsuario('Error fatal', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);

    http_response_code(500);
    respuesta(false, 'Error interno del servidor', null, 'INTERNAL_ERROR');
} finally {
    // Cerrar conexión
    if (isset($conexion)) {
        $conexion->close();
    }
}