<?php
session_start();
require_once 'includes/db.php';

// Redirigir si no está logueado o si es admin (los admin tienen su propio panel)
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] == 'admin') {
    header('Location: login.php');
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$mensaje = '';

// Lógica para seleccionar un alojamiento (desde index.php )
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['alojamiento_id_seleccionar'])) {
    $alojamiento_id = $_POST['alojamiento_id_seleccionar'];
    try {
        $stmt = $pdo->prepare("INSERT INTO usuario_alojamientos (usuario_id, alojamiento_id) VALUES (?, ?)");
        $stmt->execute([$usuario_id, $alojamiento_id]);
        $mensaje = "Alojamiento seleccionado exitosamente.";
    } catch (\PDOException $e) {
        if ($e->getCode() == '23000') { // UNIQUE constraint violation
            $mensaje = "Ya has seleccionado este alojamiento.";
        } else {
            $mensaje = "Error al seleccionar el alojamiento: " . $e->getMessage();
        }
    }
}


// Lógica para eliminar un alojamiento seleccionado
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['alojamiento_id_eliminar'])) {
    $alojamiento_id = $_POST['alojamiento_id_eliminar'];

    $stmt = $pdo->prepare("DELETE FROM usuario_alojamientos WHERE usuario_id = ? AND alojamiento_id = ?");
    if ($stmt->execute([$usuario_id, $alojamiento_id])) {
        $mensaje = "Alojamiento eliminado de tu cuenta.";
    } else {
        $mensaje = "Error al eliminar el alojamiento.";
    }
}

// Obtener alojamientos seleccionados por el usuario
$stmt_seleccionados = $pdo->prepare("
    SELECT a.*
    FROM alojamientos a
    JOIN usuario_alojamientos ua ON a.id = ua.alojamiento_id
    WHERE ua.usuario_id = ?
");
$stmt_seleccionados->execute([$usuario_id]);
$alojamientos_seleccionados = $stmt_seleccionados->fetchAll();

// Obtener todos los alojamientos para que el usuario pueda seleccionar más (si aún no los tiene)
$stmt_disponibles = $pdo->prepare("
    SELECT a.*
    FROM alojamientos a
    LEFT JOIN usuario_alojamientos ua ON a.id = ua.alojamiento_id AND ua.usuario_id = ?
    WHERE ua.alojamiento_id IS NULL
");
$stmt_disponibles->execute([$usuario_id]);
$alojamientos_disponibles = $stmt_disponibles->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta - <?php echo $_SESSION['nombre_usuario']; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Mis Alojamientos Seleccionados</h2>
        <?php if ($mensaje): ?>
            <p class="mensaje-alerta"><?php echo $mensaje; ?></p>
        <?php endif; ?>

        <div class="alojamientos-grid">
            <?php if (count($alojamientos_seleccionados) > 0): ?>
                <?php foreach ($alojamientos_seleccionados as $alojamiento): ?>
                    <div class="alojamiento-card">
                        <img src="<?php echo htmlspecialchars($alojamiento['imagen_url']); ?>" alt="<?php echo htmlspecialchars($alojamiento['nombre']); ?>">
                        <h3><?php echo htmlspecialchars($alojamiento['nombre']); ?></h3>
                        <p><?php echo htmlspecialchars($alojamiento['descripcion']); ?></p>
                        <p class="precio">Precio: $<?php echo htmlspecialchars(number_format($alojamiento['precio'], 2)); ?> /noche</p>
                        <form action="dashboard.php" method="post">
                            <input type="hidden" name="alojamiento_id_eliminar" value="<?php echo $alojamiento['id']; ?>">
                            <button type="submit" class="btn-eliminar">Eliminar de Mi Cuenta</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No has seleccionado ningún alojamiento aún.</p>
            <?php endif; ?>
        </div>

        <hr>

        <h2>Explora Más Alojamientos</h2>
        <div class="alojamientos-grid">
            <?php if (count($alojamientos_disponibles) > 0): ?>
                <?php foreach ($alojamientos_disponibles as $alojamiento): ?>
                    <div class="alojamiento-card">
                        <img src="<?php echo htmlspecialchars($alojamiento['imagen_url']); ?>" alt="<?php echo htmlspecialchars($alojamiento['nombre']); ?>">
                        <h3><?php echo htmlspecialchars($alojamiento['nombre']); ?></h3>
                        <p><?php echo htmlspecialchars($alojamiento['descripcion']); ?></p>
                        <p class="precio">Precio: $<?php echo htmlspecialchars(number_format($alojamiento['precio'], 2)); ?> /noche</p>
                        <form action="dashboard.php" method="post">
                            <input type="hidden" name="alojamiento_id_seleccionar" value="<?php echo $alojamiento['id']; ?>">
                            <button type="submit">Seleccionar Alojamiento</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay más alojamientos disponibles para seleccionar.</p>
            <?php endif; ?>
        </div>

    </main>

    <?php include_once 'includes/footer.php'; ?>
</body>
</html>