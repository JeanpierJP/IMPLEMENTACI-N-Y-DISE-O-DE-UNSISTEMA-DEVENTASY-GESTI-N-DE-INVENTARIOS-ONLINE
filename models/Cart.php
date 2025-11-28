<?php
class Cart {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function addToCart($id, $quantity) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] += $quantity;
        } else {
            $_SESSION['cart'][$id] = $quantity;
        }
    }

    public function removeFromCart($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
    }

    public function updateCart($id, $quantity) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = $quantity;
        }
    }

    public function getCartItems() {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        $items = [];

        foreach ($cart as $id => $quantity) {
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            $product['quantity'] = $quantity;
            $items[] = $product;
        }

        return $items;
    }

    public function getTotal() {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $stmt = $this->pdo->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            $total += $product['price'] * $quantity;
        }

        return $total;
    }

    public function saveOrder($idCliente) {
        $items = $this->getCartItems();
        $total = $this->getTotal();
        $orderDate = date('Y-m-d H:i:s');

        // Comenzar una transacción
        $this->pdo->beginTransaction();

        try {
            // Insertar cliente si no existe
            if ($idCliente === null) {
                $stmt_cliente = $this->pdo->prepare("INSERT INTO cliente (nombres, apellidos, direccion_envio, num_telefono) VALUES (?, ?, ?, ?)");
                $stmt_cliente->execute([
                    $_SESSION['cliente']['nombres'],
                    $_SESSION['cliente']['apellidos'],
                    $_SESSION['cliente']['direccion_envio'],
                    $_SESSION['cliente']['num_telefono']
                ]);

                $idCliente = $this->pdo->lastInsertId();
            }

            // Insertar orden en detalle_pedido
            $stmt_order = $this->pdo->prepare("INSERT INTO detalle_pedido (cliente_id, fecha_compra, monto, descripcion) VALUES (?, ?, ?, ?)");
            $stmt_order->execute([$idCliente, $orderDate, $total, 'Descripción de la compra']);

            $orderId = $this->pdo->lastInsertId();

            // Insertar detalles de la orden en orden_detalles
            $stmt_order_detail = $this->pdo->prepare("INSERT INTO orden_detalles (orden_id, producto_id, cantidad, precio) VALUES (?, ?, ?, ?)");
            foreach ($items as $item) {
                $stmt_order_detail->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);
            }

            // Confirmar transacción
            $this->pdo->commit();

            // Vaciar el carrito
            $_SESSION['cart'] = [];

            return true;
        } catch (Exception $e) {
            // Revertir transacción en caso de error
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
?>
