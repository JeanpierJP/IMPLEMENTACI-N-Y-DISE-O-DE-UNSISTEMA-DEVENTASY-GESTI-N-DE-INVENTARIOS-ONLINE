<?php
session_start();
require_once '../controllers/config.php';

$action = $_GET['action'];
$cliente = [
    'id' => '',
    'nombres' => '',
    'apellidos' => '',
    'direccion_envio' => '',
    'num_telefono' => ''
];

if ($action === 'update' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM cliente WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../Recursos/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Recursos/iconos/fontawesome-free-6.5.2-web/css/all.css">
    <link rel="stylesheet" href="../Recursos/styles.css">
    <title><?php echo $action === 'create' ? 'Agregar Cliente' : 'Editar Cliente'; ?></title>
</head>
<body>
    <header>
        <h1><?php echo $action === 'create' ? 'Agregar Cliente' : 'Editar Cliente'; ?></h1>
    </header>
    <nav>
        <a href="../views/home.php">Inicio</a>
        <a href="../views/pedidos.php">Pedidos</a>
        <a href="clientes.php">Mis Clientes</a>    
        <a href="../views/inventario.php">Inventario</a>       
        <a href="../models/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i></a>
    </nav>
    <br><br><br><br><br>
    <div class="container mt-4">
        <form action="../controllers/cliente_crud.php?action=<?php echo $action; ?>" method="POST" class="registro-cliente">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($cliente['id']); ?>">
            <div class="mb-3">
                <label for="nombres" class="form-label">Nombres</label>
                <input type="text" class="form-control" id="nombres" name="nombres" value="<?php echo htmlspecialchars($cliente['nombres']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="apellidos" class="form-label">Apellidos</label>
                <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo htmlspecialchars($cliente['apellidos']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="direccion_envio" class="form-label">Dirección de Envío</label>
                <input type="text" class="form-control" id="direccion_envio" name="direccion_envio" value="<?php echo htmlspecialchars($cliente['direccion_envio']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="num_telefono" class="form-label">Número de Teléfono</label>
                <input type="text" class="form-control" id="num_telefono" name="num_telefono" value="<?php echo htmlspecialchars($cliente['num_telefono']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary custom-button"><?php echo $action === 'create' ? 'Agregar' : 'Actualizar'; ?></button>
        </form>
    </div>
    <script src="../Recursos/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
