<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="../Recursos/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../Recursos/iconos/fontawesome-free-6.5.2-web/css/all.css"/>
    <link rel="stylesheet" href="../Recursos/styles.css" />
    <title>Detalles Personalizados Sara</title>
<body>
    <header>
        <h1> Mi Inicio </h1>
    </header>
    <nav>
    <a href="home.php">Inicio</a>
    <a href="pedidos.php">Pedidos</a>
    <a href="../controllers/clientes.php">Clientes</a>
    <a href="inventario.php">Inventario</a>
    <a href="../models/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i></a>
    </nav>



    <div class="image-container">
    <img
        src="../Recursos/imagenes/detalles.jpg"
        alt="Descripción de la imagen"
      />
    </div>

    <section class="welcome" id="welcome1">
      <h2>Bienvenido a Detalles Personalizados Sara</h2>

      <p class="bienvenida">
        ¡Bienvenido a Detalles Personalizados Sara! Descubre nuestra colección
        única de peluches, hermosas flores frescas y elegantes joyerías para
        cada ocasión especial.<br />

        Déjanos ser parte de tus momentos memorables con nuestros regalos
        personalizados y exclusivos. ¡Haz que cada detalle cuente con Detalles
        Personalizados Sara!
      </p>
    </section>

    <div class="container-fluid row">
      <!-- contenedor productos  -->
      <div class="col-6 p-6">
        <div
          id="carouselExample"
          class="carousel slide"
          data-bs-ride="carousel"
          data-bs-interval="3000"
        >
          <div class="carousel-inner">
            <div class="carousel-item active">
              <a href="inventario.php">
                <img
                  src="../Recursos/imagenes/detalle1.jpg"
                  class="d-block w-100"
                  alt="Ramo de Rosas"
                />
              </a>
              <div class="carousel-caption d-none d-md-block">
                <h5>Ramo de Rosas</h5>
                <p>Un hermoso ramo de rosas frescas.</p>
              </div>
            </div>
            <div class="carousel-item">
              <a href="inventario.php">
                <img
                  src="../Recursos/imagenes/detalle2.jpg"
                  class="d-block w-100"
                  alt="Peluche Grande"
                />
              </a>
              <div class="carousel-caption d-none d-md-block">
                <h5>Peluche Grande</h5>
                <p>Un tierno peluche de gran tamaño.</p>
              </div>
            </div>
            <div class="carousel-item">
              <a href="inventario.php">
                <img
                  src="../Recursos/imagenes/detalle3.jpg"
                  class="d-block w-100"
                  alt="Anillos con Grabados"
                />
              </a>
              <div class="carousel-caption d-none d-md-block">
                <h5>Anillos con Grabados</h5>
                <p>Elegantes anillos personalizados con grabados.</p>
              </div>
            </div>
            <div class="carousel-item">
              <a href="inventario.php">
                <img
                  src="../Recursos/imagenes/articulo.jpg"
                  class="d-block w-100"
                  alt="Artículos para Mujer"
                />
              </a>
              <div class="carousel-caption d-none d-md-block">
                <h5>Artículos para Mujer</h5>
                <p>Artículos variados para mujer como lentes y relojes.</p>
              </div>
            </div>
            <div class="carousel-item">
              <a href="inventario.php">
                <img
                  src="../Recursos/imagenes/cuadro.jpg"
                  class="d-block w-100"
                  alt="Cuadro con Fotos Personalizadas"
                />
              </a>
              <div class="carousel-caption d-none d-md-block">
                <h5>Cuadro con Fotos Personalizadas</h5>
                <p>Un hermoso cuadro con fotos personalizadas.</p>
              </div>
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
      <!-- contenedor productos  -->

      <!-- contenedor test  -->
      <div class="col-6 p-6">
        <section class="testimonial" id="testimonial">
          <br /><br /><br /><br />
          <h3>Lo que dicen nuestros clientes</h3>
          <p id="testimonial-text">
            "Excelente servicio. Siempre encuentro lo que necesito para mis
            eventos. ¡Gracias Detalles Personalizados Sara!"
          </p>
          <p class="testimonial-author">- María López Herrera</p>
          <br /><br /><br /><br />
        </section>
      </div>
    </div>
    <!-- contenedor test  -->

    <main class="container my-4">
      <h2 class="text-center text-dark mb-4">Visítanos en</h2>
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

              <button
                class="btn btn-secondary mt-4"
                onclick="window.location.href='home.php';"
              >
                Visítanos ahora →
              </button>

              <p class="mt-4 text-muted d-flex align-items-center">
                Lunes a Domingo: 10am - 10pm
              </p>
            </div>
            <div class="mt-4 mt-md-0 ms-md-4">
              <img
                src="../Recursos/imagenes/tienda1.jpg"
                alt="Puente Piedra"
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
              <h3>Nuestros Servicios</h3>
              <ul>
                <li>Servicio de entrega a domicilio con horario flexible</li>
                <li>
                  Arreglos florales personalizados para eventos especiales,
                  incluyendo bodas, cumpleaños, aniversarios y más
                </li>
                <li>Decoración floral para eventos corporativos y sociales</li>
                <li>
                  Asesoramiento experto en selección de flores y arreglos según
                  la ocasión y preferencias del cliente
                </li>
                <li>
                  Programas de suscripción floral para entregas regulares de
                  arreglos frescos
                </li>
              </ul>
            </section>
          </div>
        </div>
      </div>
    </main>

    <div class="social-links">
      <a href="#">Facebook</a>
      <a href="#">Instagram</a>
      <a href="#">Twitter</a>
    </div>
    <footer>
      <p>
        &copy; 2024 Detalles Personalizados Sara. Todos los derechos reservados.
      </p>
    </footer>

    <script>
      var testimonials = [
        {
          text: "El mejor lugar para encontrar regalos únicos. Siempre satisfecho con mis compras.",
          author: "Javier González Pérez",
        },
        {
          text: "Los productos personalizados son perfectos para cualquier ocasión. ¡Los recomiendo!",
          author: "Claudia Ramírez López",
        },
        {
          text: "La atención al cliente es inigualable. Siempre vuelvo por más.",
          author: "Fernando Silva Martínez",
        },
        {
          text: "Los peluches y flores siempre superan mis expectativas. Excelente calidad.",
          author: "Gabriela Torres Gutiérrez",
        },
        {
          text: "Gran variedad y productos hermosos. Detalles Personalizados Sara nunca decepciona.",
          author: "Miguel Castro Hernández",
        },
      ];
      var index = 0;
      var testimonialText = document.getElementById("testimonial-text");
      var testimonialAuthor = document.querySelector(".testimonial-author");
      function changeTestimonial() {
        testimonialText.textContent = testimonials[index].text;
        testimonialAuthor.textContent = "-" + testimonials[index].author;
        index++;
        if (index === testimonials.length) {
          index = 0;
        }
      }
      setInterval(changeTestimonial, 5000);
    </script>

<script src="../Recursos/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
