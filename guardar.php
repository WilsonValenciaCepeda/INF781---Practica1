<?php
// guardar.php - GUARDAR NOTA (VULNERABLE)
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$titulo = $_POST['titulo'];
$contenido = $_POST['contenido'];

// VULNERABILIDAD 2: CONSULTA CONCATENADA (SQL INJECTION)
$query = "INSERT INTO notas (titulo, contenido, user_id) VALUES ('$titulo', '$contenido', $user_id)";
$result = pg_query($conn, $query);

if ($result) {
    header('Location: index.php');
    exit;
} else {
    echo "Error al guardar: " . pg_last_error($conn);
}
?>