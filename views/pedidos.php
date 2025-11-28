<?php
session_start();
require_once '../controllers/config.php';
require_once '../controllers/CartController.php';

$controller = new CartController($pdo);

// Obtener los últimos pedidos con información del cliente
$sql = "SELECT dp.id AS order_id, dp.fecha_compra AS date, dp.monto AS total, dp.descripcion AS status,
               c.id AS cliente_id, c.nombres, c.apellidos, c.direccion_envio, c.num_telefono
        FROM detalle_pedido dp
        INNER JOIN cliente c ON dp.cliente_id = c.id
        ORDER BY c.id ASC"; // Ordenar por ID de cliente de menor a mayor
$stmt = $pdo->prepare($sql);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../Recursos/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Recursos/iconos/fontawesome-free-6.5.2-web/css/all.css">
    <link rel="stylesheet" href="../Recursos/styles.css">
    
    <title>Mis Pedidos</title>
</head>
<body>
    <header>
        <h1>Mis Pedidos</h1>
    </header>
    <nav>
        <a href="home.php">Inicio</a>
        <a href="pedidos.php">Pedidos</a>
        <a href="../controllers/clientes.php">Clientes</a>    
        <a href="inventario.php">Inventario</a>       
        <a href="../models/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i></a>
    </nav><br><br> <br>
    <div class="container mt-4">
        <?php if (!empty($orders)): ?>
            <div class="row">
                <div class="col-12">
                    <h2>Mis Pedidos</h2>
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>Número de Pedido</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Dirección de Envío</th>
                                <th>Número de Teléfono</th>
                                <th>Productos</th>
                                <th>Total</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                                    <td><?php echo htmlspecialchars($order['date']); ?></td>
                                    <td><?php echo htmlspecialchars($order['nombres'].' '.$order['apellidos']); ?></td>
                                    <td><?php echo htmlspecialchars($order['direccion_envio']); ?></td>
                                    <td><?php echo htmlspecialchars($order['num_telefono']); ?></td>
                                    <td>
                                        <ul>
                                            <?php
                                            // Obtener los productos para este pedido
                                            $sql = "SELECT p.name, od.cantidad
                                                    FROM orden_detalles od
                                                    INNER JOIN products p ON od.producto_id = p.id
                                                    WHERE od.orden_id = ?";
                                            $stmt = $pdo->prepare($sql);
                                            $stmt->execute([$order['order_id']]);
                                            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                            foreach ($items as $item):
                                            ?>
                                                <li><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['cantidad']; ?>)</li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </td>
                                    <td>S/<?php echo htmlspecialchars($order['total']); ?></td>
                                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <p>No tienes pedidos todavía.</p>
        <?php endif; ?>
    </div>

    <script src="../Recursos/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

