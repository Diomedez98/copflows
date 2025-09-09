<?php

/**
 * ===============================================================
 * 📄 destruir_sesion.php
 * ---------------------------------------------------------------
 * Cierra la sesión del usuario (user u operador).
 * ===============================================================
 */
session_start();
require_once __DIR__ . "/../logs/logger.php";

header("Content-Type: application/json");

try {
    if (isset($_SESSION["user_id"])) {
        $userId   = $_SESSION["user_id"];
        $username = $_SESSION["user_name"];
        $role     = $_SESSION["role"];

        session_unset();
        session_destroy();

        writeLog("destruir_sesion.php", "Sesión cerrada: ID=$userId ($username, rol=$role)");
        echo json_encode(["success" => true, "message" => "Sesión cerrada"]);
    } else {
        writeLog("destruir_sesion.php", "Intento de logout sin sesión activa");
        echo json_encode(["success" => false, "message" => "No había sesión activa"]);
    }
} catch (Exception $e) {
    writeLog("destruir_sesion.php", "Error: " . $e->getMessage());
    echo json_encode(["success" => false, "message" => "Error interno"]);
}