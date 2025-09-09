<?php

/**
 * ===============================================================
 * 📄 SISTEMA DE LOGGING CENTRALIZADO - COPFLOW v3.0
 * ===============================================================
 * 
 * 🎯 PROPÓSITO:
 * Centraliza el sistema de logs en archivos .log diarios organizados
 * por fecha para facilitar el debugging y monitoreo del sistema.
 * 
 * 👨‍💻 DESARROLLADO POR: Diomedez98
 * 📅 FECHA CREACIÓN: 2025-01-09
 * 🔗 REPOSITORIO: https://github.com/Diomedez98/copflows
 * 🏢 EMPRESA: JCCODE-SAS
 * 
 * ===============================================================
 * 📋 CARACTERÍSTICAS:
 * ===============================================================
 * 
 * ✅ LOGS DIARIOS: Cada archivo se genera con formato YYYY-MM-DD.log
 * ✅ TIMESTAMPS: Incluye hora exacta [HH:MM:SS]
 * ✅ CONTEXTO: Identifica el archivo origen del log
 * ✅ ORGANIZACIÓN: Logs ordenados cronológicamente
 * ✅ PERFORMANCE: Escritura optimizada con FILE_APPEND
 * ✅ DEBUGGING: Facilita la depuración de errores
 * 
 * ===============================================================
 * 🚀 EJEMPLOS DE USO:
 * ===============================================================
 * 
 * // 1. USO BÁSICO:
 * require_once __DIR__ . "/../logs/logger.php";
 * writeLog("usuarios.php", "Usuario iniciado sesión correctamente");
 * 
 * // 2. LOGGING DE ERRORES:
 * writeLog("crear_usuario.php", "ERROR: Email duplicado - " . $email);
 * 
 * // 3. DEBUGGING DE APIs:
 * writeLog("api_usuarios.php", "REQUEST: " . json_encode($_POST));
 * 
 * // 4. MONITOREO DE PROCESOS:
 * writeLog("dashboard.php", "Dashboard cargado - Usuario: " . $_SESSION['user_name']);
 * 
 * ===============================================================
 * 📁 ESTRUCTURA DE ARCHIVOS GENERADOS:
 * ===============================================================
 * 
 * /logs/
 * ├── 2025-01-09.log    ← Logs del día 9 de enero
 * ├── 2025-01-10.log    ← Logs del día 10 de enero
 * ├── 2025-01-11.log    ← Logs del día 11 de enero
 * └── logger.php        ← Este archivo (sistema)
 * 
 * ===============================================================
 * 📄 FORMATO DE SALIDA:
 * ===============================================================
 * 
 * [15:30:45] [usuarios.php] Usuario Juan Pérez inició sesión
 * [15:31:12] [crear_usuario.api] Creando usuario: test@email.com
 * [15:31:13] [crear_usuario.api] ✅ Usuario creado exitosamente ID: 123
 * [15:32:01] [dashboard.php] Cargando sección usuarios
 * 
 * ===============================================================
 */

/**
 * 📝 FUNCIÓN PRINCIPAL DE LOGGING
 * 
 * Escribe un mensaje en el archivo de log diario correspondiente.
 * Crea automáticamente el directorio y archivo si no existen.
 * 
 * @param string $archivo - Nombre del archivo que genera el log (ej: "usuarios.php")
 * @param string $mensaje - Mensaje a registrar en el log
 * @param string $nivel   - Nivel de log: INFO, ERROR, DEBUG, WARNING (opcional)
 * 
 * @return bool - true si se escribió correctamente, false en caso de error
 * 
 * @example
 * writeLog("login.php", "Usuario autenticado correctamente", "INFO");
 * writeLog("api.php", "Error en conexión BD", "ERROR");
 */
function writeLog($archivo, $mensaje, $nivel = "INFO")
{
    try {
        // 📁 Configuración de directorios
        $logDir = __DIR__;
        $fechaHoy = date("Y-m-d");
        $logFile = $logDir . "/" . $fechaHoy . ".log";

        // 🔒 Crear directorio si no existe (con permisos seguros)
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        // ⏰ Timestamp completo con milisegundos
        $timestamp = date("H:i:s");
        $microseconds = sprintf("%03d", (microtime(true) - floor(microtime(true))) * 1000);
        $fullTimestamp = $timestamp . "." . $microseconds;

        // 🎯 Formatear mensaje con contexto
        $nivelFormatted = str_pad($nivel, 7, " ", STR_PAD_RIGHT);
        $archivoFormatted = str_pad($archivo, 20, " ", STR_PAD_RIGHT);

        // 📝 Construir entrada del log
        $entry = sprintf(
            "[%s] [%s] [%s] %s%s",
            $fullTimestamp,
            $nivelFormatted,
            $archivoFormatted,
            $mensaje,
            PHP_EOL
        );

        // 💾 Escribir al archivo (con bloqueo para concurrencia)
        $result = file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);

        // 🔒 Establecer permisos seguros del archivo
        if (file_exists($logFile)) {
            chmod($logFile, 0644);
        }

        return $result !== false;
    } catch (Exception $e) {
        // 🚨 Fallback: escribir error en error_log de PHP
        error_log("CopFlow Logger Error: " . $e->getMessage());
        return false;
    }
}

/**
 * 🆘 FUNCIÓN DE LOGGING DE ERRORES
 * 
 * Especializada para registrar errores críticos con más contexto.
 * 
 * @param string $archivo - Archivo origen del error
 * @param string $error   - Mensaje de error
 * @param array  $context - Contexto adicional (opcional)
 */
function writeError($archivo, $error, $context = [])
{
    $mensaje = "❌ ERROR: " . $error;

    if (!empty($context)) {
        $mensaje .= " | Context: " . json_encode($context, JSON_UNESCAPED_UNICODE);
    }

    return writeLog($archivo, $mensaje, "ERROR");
}

/**
 * 🐛 FUNCIÓN DE LOGGING DE DEBUG
 * 
 * Para mensajes de depuración durante desarrollo.
 * 
 * @param string $archivo - Archivo origen
 * @param string $mensaje - Mensaje de debug
 * @param mixed  $data    - Datos a incluir (opcional)
 */
function writeDebug($archivo, $mensaje, $data = null)
{
    $logMessage = "🐛 DEBUG: " . $mensaje;

    if ($data !== null) {
        $logMessage .= " | Data: " . json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    return writeLog($archivo, $logMessage, "DEBUG");
}

/**
 * ✅ FUNCIÓN DE LOGGING DE ÉXITO
 * 
 * Para registrar operaciones exitosas importantes.
 * 
 * @param string $archivo - Archivo origen
 * @param string $mensaje - Mensaje de éxito
 * @param array  $details - Detalles adicionales (opcional)
 */
function writeSuccess($archivo, $mensaje, $details = [])
{
    $logMessage = "✅ SUCCESS: " . $mensaje;

    if (!empty($details)) {
        $logMessage .= " | Details: " . json_encode($details, JSON_UNESCAPED_UNICODE);
    }

    return writeLog($archivo, $logMessage, "SUCCESS");
}

/**
 * ⚠️ FUNCIÓN DE LOGGING DE ADVERTENCIAS
 * 
 * Para situaciones que requieren atención pero no son errores críticos.
 * 
 * @param string $archivo - Archivo origen
 * @param string $mensaje - Mensaje de advertencia
 */
function writeWarning($archivo, $mensaje)
{
    return writeLog($archivo, "⚠️ WARNING: " . $mensaje, "WARNING");
}

/**
 * 📊 FUNCIÓN DE LOGGING DE ESTADÍSTICAS
 * 
 * Para registrar métricas y estadísticas del sistema.
 * 
 * @param string $metrica - Nombre de la métrica
 * @param mixed  $valor   - Valor de la métrica
 * @param array  $context - Contexto adicional
 */
function writeStats($metrica, $valor, $context = [])
{
    $mensaje = "📊 STATS: {$metrica} = {$valor}";

    if (!empty($context)) {
        $mensaje .= " | Context: " . json_encode($context, JSON_UNESCAPED_UNICODE);
    }

    return writeLog("stats.system", $mensaje, "STATS");
}

/**
 * 🔐 FUNCIÓN DE LOGGING DE SEGURIDAD
 * 
 * Para eventos relacionados con seguridad y autenticación.
 * 
 * @param string $evento  - Tipo de evento de seguridad
 * @param string $mensaje - Descripción del evento
 * @param array  $details - Detalles del evento (IP, usuario, etc.)
 */
function writeSecurity($evento, $mensaje, $details = [])
{
    $logMessage = "🔐 SECURITY [{$evento}]: " . $mensaje;

    // Agregar IP automáticamente
    $details['ip'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $details['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $details['timestamp'] = date('Y-m-d H:i:s');

    $logMessage .= " | Details: " . json_encode($details, JSON_UNESCAPED_UNICODE);

    return writeLog("security.log", $logMessage, "SECURITY");
}

/**
 * 🧹 FUNCIÓN DE LIMPIEZA DE LOGS ANTIGUOS
 * 
 * Elimina archivos de log más antiguos que X días para mantener el sistema limpio.
 * 
 * @param int $diasRetener - Número de días a retener (default: 30)
 * @return int - Número de archivos eliminados
 */
function cleanOldLogs($diasRetener = 30)
{
    $logDir = __DIR__;
    $archivosEliminados = 0;
    $fechaLimite = time() - ($diasRetener * 24 * 60 * 60);

    try {
        $files = glob($logDir . "/*.log");

        foreach ($files as $file) {
            if (filemtime($file) < $fechaLimite) {
                if (unlink($file)) {
                    $archivosEliminados++;
                    writeLog("logger.cleanup", "Archivo log eliminado: " . basename($file));
                }
            }
        }

        if ($archivosEliminados > 0) {
            writeLog("logger.cleanup", "Limpieza completada: {$archivosEliminados} archivos eliminados");
        }
    } catch (Exception $e) {
        writeError("logger.cleanup", "Error en limpieza de logs: " . $e->getMessage());
    }

    return $archivosEliminados;
}

/**
 * 📈 FUNCIÓN DE ANÁLISIS DE LOGS
 * 
 * Genera estadísticas básicas de los logs del día.
 * 
 * @param string $fecha - Fecha a analizar (Y-m-d), null para hoy
 * @return array - Estadísticas del log
 */
function analyzeLog($fecha = null)
{
    $fecha = $fecha ?: date("Y-m-d");
    $logFile = __DIR__ . "/" . $fecha . ".log";

    $stats = [
        'total_entries' => 0,
        'by_level' => [
            'INFO' => 0,
            'ERROR' => 0,
            'DEBUG' => 0,
            'WARNING' => 0,
            'SUCCESS' => 0,
            'SECURITY' => 0,
            'STATS' => 0
        ],
        'by_file' => [],
        'file_size' => 0,
        'fecha' => $fecha
    ];

    if (!file_exists($logFile)) {
        return $stats;
    }

    $stats['file_size'] = filesize($logFile);
    $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $stats['total_entries']++;

        // Extraer nivel
        if (preg_match('/\[([A-Z]+)\s*\]/', $line, $matches)) {
            $nivel = trim($matches[1]);
            if (isset($stats['by_level'][$nivel])) {
                $stats['by_level'][$nivel]++;
            }
        }

        // Extraer archivo
        if (preg_match('/\[([A-Z]+\s*)\]\s*\[([^\]]+)\]/', $line, $matches)) {
            $archivo = trim($matches[2]);
            $stats['by_file'][$archivo] = ($stats['by_file'][$archivo] ?? 0) + 1;
        }
    }

    return $stats;
}

// ===============================================================
// 🔧 CONFIGURACIÓN Y CONSTANTES
// ===============================================================

// Definir constantes para niveles de log
define('LOG_LEVEL_INFO', 'INFO');
define('LOG_LEVEL_ERROR', 'ERROR');
define('LOG_LEVEL_DEBUG', 'DEBUG');
define('LOG_LEVEL_WARNING', 'WARNING');
define('LOG_LEVEL_SUCCESS', 'SUCCESS');
define('LOG_LEVEL_SECURITY', 'SECURITY');
define('LOG_LEVEL_STATS', 'STATS');

// ===============================================================
// 🚀 INICIALIZACIÓN DEL SISTEMA
// ===============================================================

// Log de inicialización del sistema de logging
if (!defined('LOGGER_INITIALIZED')) {
    define('LOGGER_INITIALIZED', true);
    writeLog("logger.system", "🚀 Sistema de logging CopFlow v3.0 inicializado - by Diomedez98", "SYSTEM");
}

/**
 * ===============================================================
 * 📋 EJEMPLOS DE USO AVANZADO
 * ===============================================================
 * 
 * // 1. LOGGING BÁSICO
 * writeLog("usuarios.php", "Usuario cargado correctamente");
 * 
 * // 2. LOGGING CON NIVEL
 * writeLog("api.php", "Conectando a la base de datos", "DEBUG");
 * 
 * // 3. LOGGING DE ERRORES
 * writeError("crear_usuario.php", "Email duplicado", ['email' => $email]);
 * 
 * // 4. LOGGING DE ÉXITO
 * writeSuccess("login.php", "Autenticación exitosa", ['user_id' => $user_id]);
 * 
 * // 5. LOGGING DE SEGURIDAD
 * writeSecurity("LOGIN_ATTEMPT", "Intento de login fallido", ['email' => $email]);
 * 
 * // 6. LOGGING DE ESTADÍSTICAS
 * writeStats("usuarios_activos", count($usuarios), ['timestamp' => time()]);
 * 
 * // 7. ANÁLISIS DE LOGS
 * $stats = analyzeLog(); // Analizar logs de hoy
 * $stats = analyzeLog('2025-01-08'); // Analizar logs de fecha específica
 * 
 * // 8. LIMPIEZA DE LOGS
 * cleanOldLogs(30); // Eliminar logs de más de 30 días
 * 
 * ===============================================================
 * 🎯 MEJORES PRÁCTICAS
 * ===============================================================
 * 
 * ✅ Usar mensajes descriptivos y concisos
 * ✅ Incluir contexto relevante (IDs, emails, etc.)
 * ✅ Usar los niveles apropiados (ERROR para errores, INFO para información)
 * ✅ No loggear información sensible (contraseñas, tokens)
 * ✅ Usar las funciones especializadas (writeError, writeSuccess, etc.)
 * ✅ Implementar rotación de logs para evitar archivos muy grandes
 * 
 * ❌ No loggear en bucles intensivos sin control
 * ❌ No incluir información personal sensible
 * ❌ No usar writeLog para todo, usar las funciones específicas
 * 
 * ===============================================================
 * 🔗 INTEGRACIÓN CON COPFLOW
 * ===============================================================
 * 
 * Este sistema de logging está integrado con:
 * - Sistema de usuarios (login, registro, edición)
 * - APIs (crear_usuario.php, cambiar_estado_usuario.php, etc.)
 * - Dashboard (navegación, carga de secciones)
 * - Sistema de seguridad (intentos de login, accesos)
 * - Estadísticas (métricas de uso del sistema)
 * 
 * ===============================================================
 */