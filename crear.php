<?php
// crear.php - FORMULARIO CREAR NOTA
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Crear Nota - InsecureNotes</title>
    <style>
        body { font-family: Arial; padding: 50px; max-width: 600px; margin: auto; }
        input, textarea { display: block; width: 100%; padding: 8px; margin: 8px 0; }
        textarea { height: 200px; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Crear Nueva Nota</h1>
    <!-- VULNERABILIDAD 4: SIN TOKEN CSRF -->
    <form method="POST" action="guardar.php">
        <label>Título:</label>
        <input type="text" name="titulo" required>

        <label>Contenido:</label>
        <textarea name="contenido"></textarea>

        <button type="submit">Guardar Nota</button>
    </form>
    <p><a href="index.php">← Volver a mis notas</a></p>
</body>
</html>