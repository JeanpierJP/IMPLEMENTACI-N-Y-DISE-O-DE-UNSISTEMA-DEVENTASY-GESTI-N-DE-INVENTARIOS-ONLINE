<?php
// Incluyendo el modelo Cart.php
require_once __DIR__ . '/../models/Cart.php';

class CartController {
    private $cartModel;

    public function __construct($pdo) {
        $this->cartModel = new Cart($pdo);
    }

    public function addToCart($id) {
        $this->cartModel->addToCart($id, 1);
        header('Location: ../views/catalogo.php');
    }

    public function removeFromCart($id) {
        $this->cartModel->removeFromCart($id);
        header('Location: ../views/catalogo.php?action=view_cart');
    }

    public function updateCart() {
        $id = $_POST['id'];
        $quantity = $_POST['quantity'];
        $this->cartModel->updateCart($id, $quantity);
        header('Location: ../views/catalogo.php?action=view_cart');
    }

    public function viewCart() {
        $items = $this->cartModel->getCartItems();
        $total = $this->cartModel->getTotal();
        include '../views/cart.php';
    }

    public function showCheckoutForm() {
        include '../views/checkout.php';
    }

    public function processCheckout() {
        if ($_POST['confirmed'] !== 'true') {
            die('Error: Confirmación de compra no válida.');
        }

        $_SESSION['cliente'] = [
            'nombres' => $_POST['nombres'],
            'apellidos' => $_POST['apellidos'],
            'direccion_envio' => $_POST['direccion_envio'],
            'num_telefono' => $_POST['num_telefono']
        ];

        $this->saveOrder();
    }

    public function saveOrder() {
        $cliente = $_SESSION['cliente'];

        try {
            $this->cartModel->saveOrder(null);
            header('Location: ../views/catalogo.php?action=order_saved');
        } catch (Exception $e) {
            die('Error al guardar la orden: ' . $e->getMessage());
        }
    }
}
?>
