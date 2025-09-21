<?php
session_start();
require_once 'includes/db.php';

// Redirigir si no está logueado o si no es admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] != 'admin') {
    header('Location: login.php');
    exit();
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $imagen_url = $_POST['imagen_url'];
    $ubicacion = $_POST['ubicacion'];

    if (empty($nombre) || empty($precio) || empty($ubicacion)) {
        $mensaje = "Nombre, precio y ubicación son obligatorios.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO alojamientos (nombre, descripcion, precio, imagen_url, ubicacion) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $descripcion, $precio, $imagen_url, $ubicacion]);
            $mensaje = "Alojamiento agregado exitosamente.";
        } catch (\PDOException $e) {
            $mensaje = "Error al agregar alojamiento: " . $e->getMessage();
        }
    }
}

// Obtener todos los alojamientos para mostrarlos en el panel
$stmt_alojamientos = $pdo->query("SELECT * FROM alojamientos ORDER BY id DESC");
$alojamientos_actuales = $stmt_alojamientos->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Panel de Administración</h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Agregar Nuevo Alojamiento</h2>
        <?php if ($mensaje): ?>
            <p class="mensaje-alerta"><?php echo $mensaje; ?></p>
        <?php endif; ?>
        <form action="admin.php" method="post" class="admin-form">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" rows="4"></textarea>

            <label for="precio">Precio por Noche:</label>
            <input type="number" id="precio" name="precio" step="0.01" required>

            <label for="imagen_url">URL de la Imagen:</label>
            <input type="text" id="imagen_url" name="imagen_url" placeholder="Ej: assets/images/cabana.jpg">

            <label for="ubicacion">Ubicación:</label>
            <input type="text" id="ubicacion" name="ubicacion" required>

            <button type="submit">Agregar Alojamiento</button>
        </form>

        <hr>

        <h2>Alojamientos Actuales</h2>
        <div class="alojamientos-grid">
            <?php if (count($alojamientos_actuales) > 0): ?>
                <?php foreach ($alojamientos_actuales as $alojamiento): ?>
                    <div class="alojamiento-card">
                        <img src="<?php echo htmlspecialchars($alojamiento['imagen_url']); ?>" alt="<?php echo htmlspecialchars($alojamiento['nombre']); ?>">
                        <h3><?php echo htmlspecialchars($alojamiento['nombre']); ?></h3>
                        <p><?php echo htmlspecialchars($alojamiento['descripcion']); ?></p>
                        <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($alojamiento['ubicacion']); ?></p>
                        <p class="precio">Precio: $<?php echo htmlspecialchars(number_format($alojamiento['precio'], 2)); ?> /noche</p>
                        <!-- El administrador no puede eliminar alojamientos desde aquí, según el requisito -->
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay alojamientos agregados aún.</p>
            <?php endif; ?>
        </div>

    </main>

    <?php include_once 'includes/footer.php'; ?>
</body>
</html>