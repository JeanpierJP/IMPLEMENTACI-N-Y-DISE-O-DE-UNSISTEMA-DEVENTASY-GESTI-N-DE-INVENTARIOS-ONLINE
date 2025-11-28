<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="../Recursos/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="../Recursos/iconos/fontawesome-free-6.5.2-web/css/all.css"
    />
    <link rel="stylesheet" href="../Recursos/styles.css" />
    <title>Detalles Personalizados Sara</title>
  </head>
  <body>
    <header>
      <h1>Detalles Personalizados Sara</h1>
    </header>
    <nav>
      <a href="../index.html">Inicio</a>
      <a href="../views/catalogo.php">Catálogo</a>
      <a href="../views/catalogo.php?action=view_cart">Carrito de Compras</a>
      <a href="contacto.php">Contacto</a>
      <a href="login.php" class="login-link"> <i class="fas fa-user"></i></a>
    </nav><br><br><br><br>


    <div class="login-container">
        <h2 class="login-title">Login</h2>
        <form action="validar.php" method="post" class="login-form">
            <div class="form-group">
                <label for="usuario" class="form-label">Usuario:</label>
                <input type="text" id="usuario" name="txtusuario" class="form-input" required>
            </div>
            <div class="form-group">
                <label for="contraseña" class="form-label">Contraseña:</label>
                <input type="password" id="contraseña" name="txtcontra" class="form-input" required>
            </div>
            <div class="custom-button">
                <button type="submit" class="custom-button">Ingresar</button>
            </div>
        </form>
    </div>

    <script src="../Recursos/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

