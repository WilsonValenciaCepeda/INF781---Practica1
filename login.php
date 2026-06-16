<?php
// login.php - LOGIN Y LOGOUT
require_once 'config.php';

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Si ya está logueado, redirigir
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // VULNERABILIDAD 2 Y 3: CONSULTA CONCATENADA Y MD5
    $query = "SELECT * FROM users WHERE email = '$email' AND password = '" . md5($password) . "'";
    $result = pg_query($conn, $query);

    if (pg_num_rows($result) > 0) {
        $user = pg_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nombre'];
        // VULNERABILIDAD 4: NO SE REGENERA EL SESSION ID
        header('Location: index.php');
        exit;
    } else {
        $error = "Credenciales inválidas.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - InsecureNotes</title>
    <style>
        body { font-family: Arial; padding: 50px; max-width: 400px; margin: auto; }
        input { display: block; width: 100%; padding: 8px; margin: 8px 0; }
        button { padding: 10px 20px; background: green; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Iniciar Sesión</h1>
    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <button type="submit">Iniciar Sesión</button>
    </form>
    <p><a href="register.php">¿No tienes cuenta? Regístrate</a></p>
</body>
</html>