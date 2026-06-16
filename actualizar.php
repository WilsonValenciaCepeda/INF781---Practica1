<?php
// actualizar.php - ACTUALIZAR NOTA (VULNERABLE)
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = $_POST['id'];
$titulo = $_POST['titulo'];
$contenido = $_POST['contenido'];
$user_id = $_SESSION['user_id'];

// VULNERABILIDAD 2: CONSULTA CONCATENADA (SQL INJECTION)
$query = "UPDATE notas SET titulo = '$titulo', contenido = '$contenido' WHERE id = $id AND user_id = $user_id";
$result = pg_query($conn, $query);

if ($result) {
    header('Location: index.php');
    exit;
} else {
    echo "Error al actualizar: " . pg_last_error($conn);
}
?>