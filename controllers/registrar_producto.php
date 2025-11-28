
<?php
if(!empty($_POST["btnregistrar"])) {
    
    if (!empty($_POST["txtproducto"]) && !empty($_POST["txtdescripcion"]) && !empty($_POST["txtprecio"])) {
        // Obtener los valores del formulario
        $producto = $_POST["txtproducto"];
        $descripcion = $_POST["txtdescripcion"];
        $precio = $_POST["txtprecio"];
        $url = $_POST["txturl"];
        

        // TODO: Validar y limpiar los datos antes de usarlos en la consulta SQL

        // Ejecutar la consulta SQL (se recomienda utilizar consultas preparadas para evitar SQL injection)
        $sql = $conexion->prepare("INSERT INTO products (name, description, price, image_url) VALUES (?, ?, ?, ?)");
        $sql->bind_param("ssss", $producto, $descripcion, $precio, $url);
        $sql->execute();

        // Verificar si la inserción fue exitosa
        if ($sql->affected_rows == 1) {
            echo "<div class='alert alert-success'>Registro correcto</div>";
        } else {
            echo "<div class='alert alert-danger'>Error al registrar</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Debe llenar todos los campos</div>";
    }
}
?>

