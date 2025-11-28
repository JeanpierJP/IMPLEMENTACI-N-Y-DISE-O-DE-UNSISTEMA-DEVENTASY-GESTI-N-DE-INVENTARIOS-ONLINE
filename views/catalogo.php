<?php
session_start();
require_once '../controllers/config.php';
require_once '../controllers/CartController.php';

$controller = new CartController($pdo);

$action = isset($_GET['action']) ? $_GET['action'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../Recursos/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Recursos/iconos/fontawesome-free-6.5.2-web/css/all.css">
    <link rel="stylesheet" href="../Recursos/styles.css">
    <title>Detalles Personalizados Sara</title>
</head>
<body>
    <header>
        <h1>Detalles Personalizados Sara</h1>
    </header>
    <nav>
        <a href="../index.html">Inicio</a>
        <a href="catalogo.php">Catálogo</a>
        <a href="catalogo.php?action=view_cart">Carrito de Compras</a>
        <!-- <a href="pedidos.php">Pedidos</a> -->
        <a href="contacto.php">Contacto</a>
        <a href="../models/login.php" class="login-link"
        ><i class="fa-solid fa-right-to-bracket"> </i></a
      >
    </nav> <br><br><br><br>
    
    <div class="container mt-3">
    <div class="row">
        <div class="col-md-9 product-container">
            <?php
            switch ($action) {
                case 'add_to_cart':
                    $controller->addToCart($_GET['id']);
                    break;
                case 'remove_from_cart':
                    $controller->removeFromCart($_GET['id']);
                    break;
                case 'update_cart':
                    $controller->updateCart();
                    break;
                case 'view_cart':
                    $controller->viewCart();
                    break;
                case 'checkout':
                    $controller->showCheckoutForm();
                    break;
                case 'process_checkout':
                    $controller->processCheckout();
                    break;
                case 'order_saved':
                    include 'order_saved.php';
                    break;
                default:
                    // Mostrar la página principal con la lista de productos
                    echo '<div class="product-list row">';
                    $stmt = $pdo->query("SELECT * FROM products");
                    while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<div class="product col-md-5">';
                        echo '<img src="' . htmlspecialchars($product['image_url']) . '" class="img-fluid" alt="' . htmlspecialchars($product['name']) . '">';
                        /* echo '<h2>' . htmlspecialchars($product['id']) . '</h2>'; */
                        echo '<h2>' . htmlspecialchars($product['name']) . '</h2>';
                        echo '<p>' . htmlspecialchars($product['description']) . '</p>';
                        echo '<p>Precio: S/' . htmlspecialchars($product['price']) . '</p>';
                        echo '<button class="custom-button" onclick="location.href=\'catalogo.php?action=add_to_cart&id=' . $product['id'] . '\'">Añadir al carrito</button>';
                        echo '</div>';
                    }
                    echo '</div>';
                    break;
            }
            ?>
        </div>

        <div class="col-md-3 text-center">
            <?php if ($action == ''): ?>
                <button class="custom-button mt-5" onclick="location.href='catalogo.php?action=view_cart'">Ver carrito</button>
            <?php endif; ?>
        </div>

    </div>
    </div>


    <script src="../Recursos/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
