<?php
session_start();
require_once 'includes/db.php';
include_once 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM alojamientos ORDER BY id DESC");
$alojamientos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alojamientos Disponibles</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Bienvenido a Nuestra Plataforma de Alojamientos</h1>
        <nav>
            <ul>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li><a href="dashboard.php">Mi Cuenta</a></li>
                    <li><a href="logout.php">Cerrar Sesión</a></li>
                    <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == 'admin'): ?>
                        <li><a href="admin.php">Panel Admin</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="login.php">Iniciar Sesión</a></li>
                    <li><a href="registro.php">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Nuestros Mejores Alojamientos</h2>
        <div class="alojamientos-grid">
            <?php if (count($alojamientos) > 0): ?>
                <?php foreach ($alojamientos as $alojamiento): ?>
                    <div class="alojamiento-card">
                        <img src="<?php echo htmlspecialchars($alojamiento['imagen_url']); ?>" alt="<?php echo htmlspecialchars($alojamiento['nombre']); ?>">
                        <h3><?php echo htmlspecialchars($alojamiento['nombre']); ?></h3>
                        <p><?php echo htmlspecialchars($alojamiento['descripcion']); ?></p>
                        <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($alojamiento['ubicacion']); ?></p>
                        <p class="precio">Precio: $<?php echo htmlspecialchars(number_format($alojamiento['precio'], 2)); ?> /noche</p>
                        <?php if (isset($_SESSION['usuario_id']) && $_SESSION['tipo_usuario'] == 'normal'): ?>
                            <form action="seleccionar_alojamiento.php" method="post">
                                <input type="hidden" name="alojamiento_id" value="<?php echo $alojamiento['id']; ?>">
                                <button type="submit">Seleccionar</button>
                            </form>
                        <?php elseif (!isset($_SESSION['usuario_id'])): ?>
                            <p><small>Inicia sesión para seleccionar este alojamiento.</small></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay alojamientos disponibles en este momento.</p>
            <?php endif; ?>
        </div>
    </main>

    <?php include_once 'includes/footer.php'; ?>
</body>
</html>