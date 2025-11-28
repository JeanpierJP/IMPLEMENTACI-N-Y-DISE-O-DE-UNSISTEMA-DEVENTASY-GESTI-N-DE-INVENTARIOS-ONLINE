<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras</title>
    <link href="../Recursos/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Recursos/iconos/fontawesome-free-6.5.2-web/css/all.css">
    <link rel="stylesheet" href="../Recursos/styles.css">
</head>

<body>
    <div class="cart-container">
        <h2>Carrito de Compras</h2>
        <?php if (empty($items)): ?>
            <p class="empty-cart-message">Tu carrito está vacío.</p>
        <?php else: ?>
            <table class="table custom-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Total</th>
                        <th>  </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo htmlspecialchars($item['description']); ?></td>
                            <td>S/<?php echo htmlspecialchars($item['price']); ?></td>
                            <td>
                                <form action="catalogo.php?action=update_cart" method="post">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1">
                                    <button type="submit" class="custom-button">
                                        <i class="fa-solid fa-pen-to-square"></i> 
                                    </button>
                                </form>
                            </td>
                            <td>S/<?php echo htmlspecialchars($item['price'] * $item['quantity']); ?></td>
                            <td>
                                <form action="catalogo.php?action=remove_from_cart&id=<?php echo $item['id']; ?>" method="post">
                                     <button type="submit" class="custom-button">
                                     <i class="fa-solid fa-trash-alt"></i> 
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="total-price">Total: S/<?php echo $total; ?></p>
            <button class="custom-button" onclick="location.href='catalogo.php?action=checkout'">Continuar con la compra</button>
        <?php endif; ?>
    </div>
    <script src="../Recursos/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
