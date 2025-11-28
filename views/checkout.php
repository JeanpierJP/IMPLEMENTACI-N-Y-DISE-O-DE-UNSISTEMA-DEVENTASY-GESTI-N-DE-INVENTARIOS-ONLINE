<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Checkout</title>
    <link rel="stylesheet" href="../Recursos/styles.css">

</head>
<body><br><br>
    <form action="catalogo.php?action=process_checkout" method="post" class="registro-cliente" >
        <h2>Registro Cliente</h2>
        <div class="col-6">
            <label for="nombres">Nombres:</label>
            <input type="text" id="nombres" name="nombres" placeholder="Ingrese sus nombres" required>
        </div>
        <div class="col-6">
            <label for="apellidos">Apellidos:</label>
            <input type="text" id="apellidos" name="apellidos" placeholder="Ingrese sus apellidos" required>
        </div>
        <div class="col-12">
            <label for="direccion_envio">Dirección de Envío:</label>
            <input type="text" id="direccion_envio" name="direccion_envio" placeholder="Ingrese su dirección de envío" required>
        </div>
        <div class="col-6">
            <label for="num_telefono">Número de Teléfono:</label>
            <input type="text" id="num_telefono" name="num_telefono" placeholder="Ingrese su número de teléfono" required>
        </div>
        
        <div class="col-12" text-center>
            <input type="hidden" name="confirmed" value="true">
            <button type="submit" class="custom-button mt-5">Confirmar Compra</button>

        </div>
    </form>
</body>
</html>
