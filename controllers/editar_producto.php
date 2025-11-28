<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../Recursos/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Recursos/iconos/fontawesome-free-6.5.2-web/css/all.css">
    <link rel="stylesheet" href="../Recursos/styles.css"> 
    <title>Modificar Producto</title>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
<?php
if(!empty($_POST["btnmodificar"])) {
    if (!empty($_POST["txtproducto"]) && !empty($_POST["txtdescripcion"]) && !empty($_POST["txtprecio"])) {
      
        $producto = htmlspecialchars($_POST["txtproducto"]);
        $descripcion = htmlspecialchars($_POST["txtdescripcion"]);
        $precio = floatval($_POST["txtprecio"]);  
        $url = htmlspecialchars($_POST["txturl"]);
        $id = $_POST["id"];  
        
        
        $stmt = $conexion->prepare("UPDATE products SET name=?, description=?, price=?, image_url=? WHERE id=?");
        $stmt->bind_param("ssdsi", $producto, $descripcion, $precio, $url, $id);
        
        if ($stmt->execute()) {
            header("location:../views/inventario.php");
            exit();  
        } else {
            echo "<div class='alert alert-danger'>Error al modificar producto</div>";
        }
        
        $stmt->close(); 
    } else {
        echo "<div class='alert alert-danger'>Debe llenar todos los campos</div>";
    }
}
?>
</body>
</html>
