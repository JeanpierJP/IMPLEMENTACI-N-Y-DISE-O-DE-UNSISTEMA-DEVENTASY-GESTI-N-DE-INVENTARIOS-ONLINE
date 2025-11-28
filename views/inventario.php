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
        <h1> Mi Inventario </h1>
    </header>     
      <nav>
    <a href="home.php">Inicio</a>
    <a href="pedidos.php">Pedidos</a>
    <a href="../controllers/clientes.php">Clientes</a>
    <a href="inventario.php">Inventario</a>
    <a href="../models/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i></a>
    </nav>
    <div class="container">
        
        <?php  
        include "../controllers/config.php";
        
        include "../controllers/eliminar_producto.php";
        ?>
        <br><br><br><br>
        <div class="row">
            <div class="col-md-4 p-3">
                <h2>Nuevo Producto</h2>
                <form class= "registro-cliente" method="post">
                    <?php include ("../controllers/registrar_producto.php"); ?>
                    <div class="mb-3">
                        <label for="productName" class="form-label">Nombre del Producto</label>
                        <i class="fa-solid fa-user"></i>
                        <input type="text" class="form-control" id="productName" name="txtproducto">    
                    </div>

                    <div class="mb-3">
                        <label for="productDescription" class="form-label">Descripcion del Producto</label>
                        <i class="fa-solid fa-chalkboard-user"></i>
                        <textarea class="form-control" id="productDescription" name="txtdescripcion" rows="4"></textarea>  
                    </div>

                    <div class="mb-3">
                        <label for="productPrice" class="form-label">Precio del Producto</label>
                        <i class="fa-solid fa-dna"></i>
                        <input type="number" class="form-control" id="productPrice" name="txtprecio">    
                    </div>

                    <div class="mb-3">
                        <label for="productImageUrl" class="form-label">Ubicacion URL de la imagen</label>
                        <i class="fa-solid fa-dna"></i>
                        <input type="text" class="form-control" id="productImageUrl" name="txturl">    
                    </div>

                    <button type="submit" name="btnregistrar" value="ok" class="custom-button mt-5">Registrar</button>
                </form>
            </div>

            <div class="col-md-7 p-2">
                
                <h2>Detalles de Productos</h2>
                <table class="table custom-table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Descripcion</th>
                            <th scope="col">Precio</th>
                            <!-- <th scope="col">URL de imagen</th> -->
                            <th scope="col">Imagen</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                        <?php
                        "../controllers/config.php";
                        /* $conexion = mysqli_connect("localhost", "root", "", "carrito"); */
                        $sql = $conexion->query("select * from products");
                        while($datos = $sql->fetch_object()){ 
                        ?>
                        <tr>
                            <td><?= $datos->id ?></td>
                            <td><?= $datos->name ?></td>
                            <td><?= $datos->description ?></td>
                            <td><?= $datos->price ?></td>
                            <!-- <td><?= $datos->image_url ?></td> -->
                            <td><img src="<?= $datos->image_url ?>" style="max-width: 100px; max-height: 100px;" /></td>
                            <td>
                                <center>
                                    <a href="editar_inventario.php?id=<?= $datos->id ?>" class="btn btn-small btn-warning" ><i class="fa-solid fa-file-pen"></i></a>
                                    <a href="inventario.php?id=<?= $datos->id ?>" class="btn btn-small btn-danger"><i class="fa-solid fa-trash"></i></a>
                                </center>
                            </td>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
