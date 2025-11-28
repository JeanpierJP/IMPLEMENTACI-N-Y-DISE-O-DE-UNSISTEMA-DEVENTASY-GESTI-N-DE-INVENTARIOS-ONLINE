<?php
// Incluir el archivo de configuración u otros archivos necesarios
include 'config.php';

// Recoger los datos del formulario o de donde sea
$usuario = $_POST["txtusuario"];
$contra = $_POST["txtcontra"];

// Iniciar la sesión si es necesario
session_start();
$_SESSION['usuario'] = $usuario;

// Conectar a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "carrito");

// Verificar la conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Escapar los datos para evitar SQL Injection
$usuario = mysqli_real_escape_string($conexion, $usuario);
$contra = mysqli_real_escape_string($conexion, $contra);

// Ejecutar la consulta SQL
$resultado = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuario='$usuario'");

// Verificar si la consulta fue exitosa
if ($resultado) {
    // Obtener la primera fila del resultado
    $fila = mysqli_fetch_assoc($resultado);
    
    // Verificar si se encontró el usuario
    if ($fila) {
        // Verificar la contraseña usando password_verify
        if (password_verify($contra, $fila['contrasena'])) {
            // Inicio de sesión exitoso
            // Redirigir a la página de inicio

            echo "<script>alert('Inicio de sesión exitoso');</script>";
        

            header("Location: ../views/home.php");
            exit();
        } else {
            // Mostrar un mensaje de error si las credenciales son incorrectas
            include("login.php");
            echo "<CENTER><h1 class='bad'>ERROR DE AUTENTICACIÓN</h1></CENTER>";
        }
    } else {
        // Mostrar un mensaje de error si el usuario no existe
        include("login.php");
        echo "<CENTER><h1 class='bad'>ERROR DE AUTENTICACIÓN</h1></CENTER>";
    }
} else {
    // Mostrar un mensaje de error si hay un problema con la consulta SQL
    echo "Error en la consulta SQL: " . mysqli_error($conexion);
}

// Liberar el resultado y cerrar la conexión
if ($resultado) {
    mysqli_free_result($resultado);
}
mysqli_close($conexion);
?>
