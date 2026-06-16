<?php
// eliminar.php - ELIMINAR NOTA (VULNERABLE)
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Verificar si el ID viene por GET o POST
if (isset($_GET['id'])) {
    $id = $_GET['id'];
} elseif (isset($_POST['id'])) {
    $id = $_POST['id'];
} else {
    die("No se proporcionó ID.");
}

$user_id = $_SESSION['user_id'];

// VULNERABLE: CONSULTA CONCATENADA (SQL INJECTION)
$query = "DELETE FROM notas WHERE id = $id AND user_id = $user_id";
$result = pg_query($conn, $query);

if ($result) {
    header('Location: index.php');
    exit;
} else {
    echo "Error al eliminar: " . pg_last_error($conn);
}
?>