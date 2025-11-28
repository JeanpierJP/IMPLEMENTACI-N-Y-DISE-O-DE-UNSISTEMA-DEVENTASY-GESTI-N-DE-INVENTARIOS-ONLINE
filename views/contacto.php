  <!DOCTYPE html> 
  <html lang="es">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Perfil</title>
      <link href="../Recursos/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="../Recursos/iconos/fontawesome-free-6.5.2-web/css/all.css">
      <link rel="stylesheet" href="../Recursos/styles.css">
      <style>
        .container2 {
        
       }
      </style>
  </head>
  <body>
      <header>
          <h1>Detalles Personalizados Sara</h1>
      </header>
      <nav>
          <a href="../index.html">Inicio</a>
          <a href="catalogo.php">Catálogo</a>
          <a href="catalogo.php?action=view_cart">Carrito de Compras</a>
          <a href="contacto.php">Contacto</a>
          <a href="../models/login.php" class="login-link"
          ><i class="fa-solid fa-right-to-bracket"> </i></a
        >
      </nav>

      
      <br><br><br><br><br>


      <main class="container my-4">
        <h2 class="text-center text-dark mb-4"></h2>
        <div class="row g-4">
          <div class="col-md-6">
            <div
              class="bg-white rounded-lg shadow p-4 d-flex flex-column flex-md-row align-items-center"
            >
              <div class="flex-1">
                <h3 class="text-dark">Módulo Puente Piedra</h3>
                <p class="text-muted">
                  Av. Ancon Mza. D LOTE. 21 BELLA AURORA PRIMERA ETAPA
                </p>
            
                <button class="custom-button mt-5" onclick="window.open('https://www.google.com/maps?q=Av.+Ancon+Mza.+D+LOTE.+21+BELLA+AURORA+PRIMERA+ETAPA', '_blank')">Visítanos ahora →</button>

                <p class="mt-4 text-muted d-flex align-items-center">
                  Lunes a Domingo: 10am - 10pm
                </p>
              </div>
              <div class="mt-4 mt-md-0 ms-md-4">
                <img
                  src="../Recursos/imagenes/tienda1.jpg"
                  alt="Módulo Puente Piedra"
                  class="rounded-lg"
                />
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div
              class="bg-white rounded-lg shadow p-4 d-flex flex-column flex-md-row align-items-center"
            >
              <section class="services">
                <h3>INFORMACIÓN DE CONTACTO</h3>
                <ul>
                  <p><strong>Nombre:</strong> Rafael Correa Sanchez</p>
                  <p><strong>Correo Electrónico:</strong> detallespersonalizadossara@gmail.com</p>
                  <p><strong>Dirección:</strong> Av. Ancon Mza. D LOTE. 21 BELLA AURORA PRIMERA ETAPA</p>
                  <p><strong>Número de Teléfono:</strong> 920319987</p> 
                  <div class="social-links">
                  <a href="#"><i class="fab fa-facebook-square"></i></a>
                  <a href="#"><i class="fab fa-instagram-square"></i></a>
                  <a href="#"><i class="fab fa-twitter-square"></i></a>
                  </div>
                </ul>
              </section>
            </div>
          </div>
        </div>
      </main>
      <script src="../Recursos/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
      <div class="text-center">
        <img src="../Recursos/imagenes/delivery.jpg" alt="Entrega" class="rounded-lg">
    </div>
  </body>
  </html>