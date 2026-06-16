<?php
// perfil.php - PERFIL DE USUARIO
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// VULNERABILIDAD 2: CONSULTA CONCATENADA
$query = "SELECT * FROM users WHERE id = $user_id";
$result = pg_query($conn, $query);
$user = pg_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Perfil - InsecureNotes</title>
    <style>
        body { font-family: Arial; padding: 50px; max-width: 500px; margin: auto; }
    </style>
</head>
<body>
    <h1>Mi Perfil</h1>
    <p><strong>Nombre:</strong> <?php echo $user['nombre']; ?></p>
    <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
    <p><strong>ID:</strong> <?php echo $user['id']; ?></p>
    <p><a href="index.php">← Volver a mis notas</a></p>
</body>
</html>