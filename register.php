<?php
// register.php - REGISTRO DE USUARIO
require_once 'config.php';

// Si ya está logueado, redirigir
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // VULNERABILIDAD 3: HASH MD5 SIN SALT Y SIN REGLAS DE FORTALEZA
    $hash = md5($password);

    // VULNERABILIDAD 2: CONSULTA SQL CON CONCATENACIÓN DIRECTA
    $query = "INSERT INTO users (nombre, email, password) VALUES ('$nombre', '$email', '$hash')";
    $result = pg_query($conn, $query);

    if ($result) {
        header('Location: login.php');
        exit;
    } else {
        $error = "Error al registrar: " . pg_last_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro - InsecureNotes</title>
    <style>
        body { font-family: Arial; padding: 50px; max-width: 400px; margin: auto; }
        input { display: block; width: 100%; padding: 8px; margin: 8px 0; }
        button { padding: 10px 20px; background: blue; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Registrarse</h1>
    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <button type="submit">Registrarse</button>
    </form>
    <p><a href="login.php">¿Ya tienes cuenta? Inicia sesión</a></p>
</body>
</html>