<?php
// editar.php - FORMULARIO EDITAR NOTA
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];

// VULNERABILIDAD 2: CONSULTA CONCATENADA
$query = "SELECT * FROM notas WHERE id = $id AND user_id = " . $_SESSION['user_id'];
$result = pg_query($conn, $query);

if (pg_num_rows($result) == 0) {
    die("Nota no encontrada.");
}

$nota = pg_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Nota - InsecureNotes</title>
    <style>
        body { font-family: Arial; padding: 50px; max-width: 600px; margin: auto; }
        input, textarea { display: block; width: 100%; padding: 8px; margin: 8px 0; }
        textarea { height: 200px; }
        button { padding: 10px 20px; background: #ffc107; color: #000; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Editar Nota</h1>
    <form method="POST" action="actualizar.php">
        <input type="hidden" name="id" value="<?php echo $nota['id']; ?>">
        <label>Título:</label>
        <input type="text" name="titulo" value="<?php echo $nota['titulo']; ?>" required>

        <label>Contenido:</label>
        <textarea name="contenido"><?php echo $nota['contenido']; ?></textarea>

        <button type="submit">Actualizar Nota</button>
    </form>
    <p><a href="index.php">← Volver a mis notas</a></p>
</body>
</html>