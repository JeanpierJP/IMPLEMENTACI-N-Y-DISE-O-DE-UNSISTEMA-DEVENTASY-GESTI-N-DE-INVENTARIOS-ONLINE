<?php

// Conectar a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "carrito");

// Verificar la conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Consulta SQL para obtener las contraseñas actuales
$sql = "SELECT id, contrasena FROM usuarios";
$resultado = mysqli_query($conexion, $sql);

// Verificar si la consulta fue exitosa
if ($resultado) {
    // Recorrer los resultados
    while ($fila = mysqli_fetch_assoc($resultado)) {
        // Obtener la contraseña actual de la fila
        $contrasena_actual = $fila['contrasena'];
        
        // Generar el hash solo si la contraseña no está vacía (ajustar según tu estructura de datos)
        if (!empty($contrasena_actual)) {
            // Generar el nuevo hash
            $nuevo_hash = password_hash($contrasena_actual, PASSWORD_DEFAULT);
            
            // Actualizar el registro con el nuevo hash en la base de datos
            $id_usuario = $fila['id'];
            $sql_update = "UPDATE usuarios SET contrasena='$nuevo_hash' WHERE id=$id_usuario";
            
            if (mysqli_query($conexion, $sql_update)) {
                echo "Contraseña actualizada para el usuario con ID $id_usuario.<br>";
            } else {
                echo "Error al actualizar contraseña para el usuario con ID $id_usuario: " . mysqli_error($conexion) . "<br>";
            }
        }
    }
} else {
    // Mostrar un mensaje de error si hay un problema con la consulta SQL
    echo "Error en la consulta SQL: " . mysqli_error($conexion);
}

// Liberar el resultado y cerrar la conexión
mysqli_free_result($resultado);
mysqli_close($conexion);

?>
