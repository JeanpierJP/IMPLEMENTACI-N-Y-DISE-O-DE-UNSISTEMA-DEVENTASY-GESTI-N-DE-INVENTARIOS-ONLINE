<?php
session_start();
require_once '../controllers/config.php';

try {
    $action = $_GET['action'] ?? '';

    if ($action === 'delete' && isset($_GET['id'])) {
        $id = $_GET['id'];

        
        $sql_delete_order_details = "DELETE od FROM orden_detalles od
                                     INNER JOIN detalle_pedido dp ON od.orden_id = dp.id
                                     WHERE dp.cliente_id = ?";
        $stmt_delete_order_details = $pdo->prepare($sql_delete_order_details);
        $stmt_delete_order_details->execute([$id]);

        
        $sql_delete_orders = "DELETE FROM detalle_pedido WHERE cliente_id = ?";
        $stmt_delete_orders = $pdo->prepare($sql_delete_orders);
        $stmt_delete_orders->execute([$id]);

        
        $sql_delete_cliente = "DELETE FROM cliente WHERE id = ?";
        $stmt_delete_cliente = $pdo->prepare($sql_delete_cliente);
        $stmt_delete_cliente->execute([$id]);

        header('Location: clientes.php');
        exit();
    } elseif ($action === 'update' && isset($_POST['id'])) {
        $id = $_POST['id'];
        $nombres = $_POST['nombres'];
        $apellidos = $_POST['apellidos'];
        $direccion_envio = $_POST['direccion_envio'];
        $num_telefono = $_POST['num_telefono'];

        $sql_update = "UPDATE cliente SET nombres = ?, apellidos = ?, direccion_envio = ?, num_telefono = ? WHERE id = ?";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute([$nombres, $apellidos, $direccion_envio, $num_telefono, $id]);

        header('Location: clientes.php');
        exit();
    } else {
        echo "Acción no válida.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>





