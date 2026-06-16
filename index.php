<?php
// index.php - LISTADO DE NOTAS
require_once 'config.php';

// Verificar que el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// VULNERABILIDAD 2: CONSULTA CONCATENADA
$query = "SELECT * FROM notas WHERE user_id = $user_id ORDER BY id DESC";
$result = pg_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mis Notas - InsecureNotes</title>
    <style>
        body { font-family: Arial; padding: 20px; max-width: 800px; margin: auto; }
        .nota { border: 1px solid #ccc; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .nota h3 { margin: 0; }
        .btn { display: inline-block; padding: 5px 10px; margin: 2px; text-decoration: none; border-radius: 3px; }
        .btn-editar { background: #ffc107; color: #000; }
        .btn-eliminar { background: #dc3545; color: #fff; }
        .btn-crear { background: #28a745; color: #fff; padding: 10px 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Mis Notas</h1>
        <div>
            <span>👋 <?php echo $_SESSION['user_name']; ?></span>
            <a href="perfil.php" style="margin-left:10px;">Perfil</a>
            <a href="login.php?logout" style="margin-left:10px; color:red;">Cerrar sesión</a>
        </div>
    </div>

    <a href="crear.php" class="btn btn-crear">+ Crear nueva nota</a>

    <?php if (pg_num_rows($result) > 0): ?>
        <?php while ($nota = pg_fetch_assoc($result)): ?>
            <div class="nota">
                <h3><?php echo $nota['titulo']; ?></h3>
                <p><?php echo $nota['contenido']; ?></p>
                <small>ID: <?php echo $nota['id']; ?></small>
                <div style="margin-top:10px;">
                    <a href="editar.php?id=<?php echo $nota['id']; ?>" class="btn btn-editar">Editar</a>
                    <a href="eliminar.php?id=<?php echo $nota['id']; ?>" class="btn btn-eliminar" onclick="return confirm('¿Eliminar?')">Eliminar</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No tienes notas. ¡Crea la primera!</p>
    <?php endif; ?>
</body>
</html>