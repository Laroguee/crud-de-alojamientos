<?php
session_start();
require_once 'includes/db.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre_usuario = $_POST['nombre_usuario'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validación simple
    if (empty($nombre_usuario) || empty($email) || empty($password)) {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre_usuario, email, password, tipo_usuario) VALUES (?, ?, ?, 'normal')");
            $stmt->execute([$nombre_usuario, $email, $hashed_password]);
            $mensaje = "Cuenta creada exitosamente. ¡Ahora puedes iniciar sesión!";
            header('Location: login.php?registro_exitoso=true');
            exit();
        } catch (\PDOException $e) {
            if ($e->getCode() == '23000') { // Código de error para entrada duplicada (UNIQUE constraint)
                $mensaje = "El nombre de usuario o el email ya están registrados.";
            } else {
                $mensaje = "Error al registrar: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Registrarse</h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="login.php">Iniciar Sesión</a></li>
            </ul>
        </nav>
    </header>
    <main class="container">
        <h2>Crear Nueva Cuenta</h2>
        <?php if ($mensaje): ?>
            <p class="mensaje-alerta"><?php echo $mensaje; ?></p>
        <?php endif; ?>
        <form action="registro.php" method="post" class="auth-form">
            <label for="nombre_usuario">Nombre de Usuario:</label>
            <input type="text" id="nombre_usuario" name="nombre_usuario" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Registrarse</button>
        </form>
    </main>
    <?php include_once 'includes/footer.php'; ?>
</body>
</html>