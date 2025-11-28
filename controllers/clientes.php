<?php
session_start();
require_once '../controllers/config.php'; // Asegúrate de que este archivo tenga la conexión a la base de datos
require_once '../controllers/CartController.php'; // Asegúrate de que este archivo contenga la lógica de control para la gestión de clientes

$controller = new CartController($pdo); // Aquí se asume que $pdo es tu objeto de conexión PDO configurado correctamente

// Función para insertar un nuevo cliente
function insertarCliente($pdo, $nombres, $apellidos, $direccion, $telefono) {
    $sql = "INSERT INTO cliente (nombres, apellidos, direccion_envio, num_telefono) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombres, $apellidos, $direccion, $telefono]);
    return $stmt->rowCount(); // Retorna el número de filas afectadas (debería ser 1 si se insertó correctamente)
}

// Procesar el envío del formulario para insertar cliente
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btnAgregar'])) {
    $nombres = $_POST['txtnombres'];
    $apellidos = $_POST['txtapellidos'];
    $direccion = $_POST['txtdireccion'];
    $telefono = $_POST['txtnumtelefono'];

    $resultado = insertarCliente($pdo, $nombres, $apellidos, $direccion, $telefono);

    if ($resultado > 0) {
        echo "<div class='alert alert-success'>Cliente agregado correctamente</div>";
    } else {
        echo "<div class='alert alert-danger'>Error al agregar cliente</div>";
    }
}

// Consulta para obtener la lista de clientes
$sql = "SELECT id, nombres, apellidos, direccion_envio, num_telefono FROM cliente";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../Recursos/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Recursos/iconos/fontawesome-free-6.5.2-web/css/all.css">
    <link rel="stylesheet" href="../Recursos/styles.css">
    <title>Mis Clientes</title>
</head>
<body>
    <header>
        <h1>Mis Clientes</h1>
    </header>
    <nav>
        <a href="../views/home.php">Inicio</a>
        <a href="../views/pedidos.php">Pedidos</a>
        <a href="clientes.php">Mis Clientes</a>    
        <a href="../views/inventario.php">Inventario</a>       
        <a href="../models/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i></a>
    </nav>
    <div class="container mt-4">
    <br><br><br>
        <div class="row">
            
            <div class="col-md-4">
                <!-- Formulario para agregar un nuevo cliente -->
                <h2>Nuevo Cliente</h2>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="registro-cliente">
                    <div class="mb-3">
                        <label for='txtnombres' class='form-label'><i class='fas fa-user'></i> Nombres:</label><br>
                        <input type="text" class="form-control" id="txtnombres" name="txtnombres" required>
                    </div>
                    <div class="mb-3">
                        <label for='txtapellidos' class='form-label'><i class='fas fa-user'></i> Apellidos:</label><br>
                        <input type="text" class="form-control" id="txtapellidos" name="txtapellidos" required>
                    </div>
                    <div class="mb-3">
                    <label for='txtdireccion' class='form-label'><i class='fas fa-map-marker-alt'></i> Dirección de Envío:</label><br>
                        <input type="text" class="form-control" id="txtdireccion" name="txtdireccion" required>
                    </div>
                    <div class="mb-3">
                    <label for='txtnumtelefono' class='form-label'><i class='fas fa-phone'></i> Número de Teléfono:</label><br>
                        <input type="tel" class="form-control" id="txtnumtelefono" name="txtnumtelefono" required>
                    </div>
                    <button type="submit" name="btnAgregar" class="btn btn-primary custom-button">Agregar Cliente</button>
                </form>


                
            </div>
            <div class="col-md-8">
                <!-- Tabla de clientes existentes -->
                <h2>Clientes</h2>
                <?php if (!empty($clientes)): ?>
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombres</th>
                                <th>Apellidos</th>
                                <th>Dirección de Envío</th>
                                <th>Número de Teléfono</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clientes as $key => $cliente): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($cliente['id']); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['nombres']); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['apellidos']); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['direccion_envio']); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['num_telefono']); ?></td>
                                    <td>
                                        <a href="../controllers/cliente_form.php?action=update&id=<?php echo $cliente['id']; ?>" class="btn btn-warning btn-sm" title="Editar" ><i class="fas fa-edit"></i></a>
                                        <a href="../controllers/cliente_crud.php?action=delete&id=<?php echo $cliente['id']; ?>" class="btn btn-danger btn-sm" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este cliente?');"><i class="fas fa-trash-alt"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No hay clientes registrados.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="../Recursos/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
