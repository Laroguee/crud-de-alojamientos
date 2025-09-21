<?php
session_start();
require_once 'includes/db.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre_usuario_o_email = $_POST['nombre_usuario_o_email'];
    $password = $_POST['password'];

    if (empty($nombre_usuario_o_email) || empty($password)) {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nombre_usuario = ? OR email = ?");
        $stmt->execute([$nombre_usuario_o_email, $nombre_usuario_o_email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];
            $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

            if ($usuario['tipo_usuario'] == 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: dashboard.php');
            }
            exit();
        } else {
            $mensaje = "Credenciales incorrectas.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Iniciar Sesión</h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="registro.php">Registrarse</a></li>
            </ul>
        </nav>
    </header>
    <main class="container">
        <h2>Ingresa a tu Cuenta</h2>
        <?php if (isset($_GET['registro_exitoso'])): ?>
            <p class="mensaje-exito">¡Registro exitoso! Por favor, inicia sesión.</p>
        <?php endif; ?>
        <?php if ($mensaje): ?>
            <p class="mensaje-alerta"><?php echo $mensaje; ?></p>
        <?php endif; ?>
        <form action="login.php" method="post" class="auth-form">
            <label for="nombre_usuario_o_email">Nombre de Usuario o Email:</label>
            <input type="text" id="nombre_usuario_o_email" name="nombre_usuario_o_email" required>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Iniciar Sesión</button>
        </form>
    </main>
    <?php include_once 'includes/footer.php'; ?>
</body>
</html>