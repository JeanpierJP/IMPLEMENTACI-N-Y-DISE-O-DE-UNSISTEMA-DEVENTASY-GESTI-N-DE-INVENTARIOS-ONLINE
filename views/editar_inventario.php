<?php
$conexion = mysqli_connect("localhost", "root", "", "carrito");
$id=$_GET["id"];
$sql=$conexion->query("select*from products where id=$id ");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../Recursos/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Recursos/iconos/fontawesome-free-6.5.2-web/css/all.css">
    <link rel="stylesheet" href="../Recursos/styles.css"> 
    <title>Inventario</title>
</head>

<body>
<header>
        <h1> Actualizar Producto </h1>
    </header>     
      <nav>
    <a href="home.php">Inicio</a>
    <a href="pedidos.php">Pedidos</a>
    <a href="../controllers/clientes.php">Mis clientes</a>
    <a href="inventario.php">Inventario</a>
    <a href="../models/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i></a>
    </nav>


<form  class="registro-cliente" method="post" >
    <!-- <h5 class="text-center alert alert-secondary">Modificar Producto</h5> -->
    <input type="hidden" name="id" value="<?=$_GET["id"] ?>">
    <?php
        include "../controllers/editar_producto.php";
        while($datos=$sql->fetch_object()) { 
    ?>
    <div class="mb-1">
        <label for="exampleInputEmail1" class="form-label">Nombre del Producto</label>
        <i class="fa-solid fa-user"></i>
        <input type="text" class="form-control" name="txtproducto" value="<?=$datos->name ?>">    
        </div>

        <div class="mb-1">
        <label for="exampleInputEmail1" class="form-label">Descripcion del Producto</label>
        <i class="fa-solid fa-chalkboard-user"></i>
        <input type="text" class="form-control" name="txtdescripcion"value="<?=$datos->description ?>">   
        </div>

        <div class="mb-1">
        <label for="exampleInputEmail1" class="form-label">Precio</label>
        <i class="fa-solid fa-dna"></i>
        <input type="number" class="form-control" name="txtprecio"value="<?=$datos->price ?>">    
        </div>

        <div class="mb-1">
        <label for="exampleInputEmail1" class="form-label">Ubicacion URL</label>
        <i class="fa-solid fa-dna"></i>
        <input type="text" class="form-control" name="txturl"value="<?=$datos->image_url ?>">    
        </div>

    <?php } 
    ?>
    


    <button type="submit" name ="btnmodificar" value="ok" class="btn btn-primary custom-button">Modificar</button>
    </form>
</body>
</html>