<?php
// config.php - CONFIGURACIÓN INSEGURA

// 1. MOSTRAR ERRORES EN PANTALLA (VULNERABILIDAD 1)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. CREDENCIALES HARDCODEADAS (VULNERABILIDAD 1)
$db_host = 'localhost';
$db_name = 'prac1781';
$db_user = 'postgres';
$db_pass = 'valencia'; // CAMBIA POR TU CONTRASEÑA

// 3. CONEXIÓN SIN MANEJO DE ERRORES
$conn = pg_connect("host=$db_host dbname=$db_name user=$db_user password=$db_pass");

if (!$conn) {
    die("Error de conexión: " . pg_last_error()); // Revela detalles
}

// 4. SESIONES INSEGURAS (VULNERABILIDAD 4)
ini_set('session.cookie_httponly', 0);   // JS puede leer la cookie
ini_set('session.cookie_samesite', '');  // Sin restricción de origen
ini_set('session.cookie_secure', 0);     // Funciona sin HTTPS
ini_set('session.use_strict_mode', 0);   // Acepta IDs arbitrarios

session_start();
?>