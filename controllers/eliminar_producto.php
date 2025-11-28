
<?php
$conexion = mysqli_connect("localhost", "root", "", "carrito");


if(isset($_GET["id"]) && is_numeric($_GET["id"])) {
    $id = $_GET["id"];

    
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conexion->prepare($sql);

    
    if ($stmt === false) {
        die('Error al preparar la consulta: ' . $conexion->error);
    }

    
    $stmt->bind_param("i", $id);

    
    $stmt->execute();

    
    if ($stmt->affected_rows > 0) {
        echo "<div class='alert alert-success'>Eliminado correctamente</div>";
    } 

    
    $stmt->close();

} 

?>
