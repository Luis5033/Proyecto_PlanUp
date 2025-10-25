<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PlanUp</title>
  <link rel="stylesheet" href="styles/globalStyles.css">
  <link rel="stylesheet" href="styles/feedStyles.css">
</head>

<body>
  <!-- Header -->
  <nav id="header">
    <div class="logo">
      <img src="assets/svg/menu/menu.svg" alt="Menu icon" id="menuIcon">
      <img src="assets/svg/planup.svg" alt="PlanUp logo">
    </div>
    <ul>
      <li><a href="/login.php">Log out</a></li>
    </ul>
  </nav>
  <!-- Contenido principal -->
  <main>
    <img src="assets/img/bogota.png" alt="">
    <input type="text" id="searchBar" placeholder="Buscar...">
    <h2>Categorías</h2>
    <div class="categories">
      <div class="category-card">
        <img src="assets/svg/categorias/museos.svg" alt="Museos">
        <h3>Lugares</h3>
      </div>
      <div class="category-card">
        <img src="assets/svg/categorias/parques.svg" alt="Parques">
        <h3>Parques</h3>
      </div>
      <div class="category-card">
        <img src="assets/svg/categorias/restaurantes.svg" alt="Restaurantes">
        <h3>Restaurantes</h3>
      </div>
      <div class="category-card">
        <img src="assets/svg/categorias/hoteles.svg" alt="Hoteles">
        <h3>Hoteles</h3>
      </div>
    </div>
    <h2>Mejores sitios</h2>
    <div class="mejoresLugares">
      <div class="lugar-card" tabindex="0">
        <div class="lugar-img-container">
          <img src="assets/img/lugares/Museo del oro.jpg" alt="Museo del oro">
        </div>
        <div class="lugar-info" onclick="window.location.href='detail.php';" style="cursor: pointer;">
          <h3>Museo del oro</h3>
          <p class="lugar-desc">Uno de los museos más importantes de Colombia, con una gran colección de piezas de oro precolombinas. Además, ofrece exposiciones temporales, visitas guiadas y actividades educativas para todas las edades. Ubicado en el centro histórico de Bogotá, es un punto de referencia cultural y turístico.</p>
          <span class="lugar-arrow" aria-label="Ver más">
            <!-- Flecha SVG -->
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="14" cy="14" r="13" stroke="#1F6FF0" stroke-width="2"/>
              <path d="M10 14H18M18 14L15 11M18 14L15 17" stroke="#1F6FF0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
        </div>
      </div>
      <div class="lugar-card" tabindex="0">
        <div class="lugar-img-container">
          <img src="assets/img/lugares/Monserrate.jpg" alt="Monserrate">
        </div>
        <div class="lugar-info">
          <h3>Monserrate</h3>
          <p class="lugar-desc">Cerro icónico de Bogotá con vistas panorámicas espectaculares de la ciudad. Cuenta con un santuario religioso, restaurantes de alta cocina, senderos ecológicos y acceso por teleférico o funicular. Es ideal para turismo, fotografía y actividades al aire libre.</p>
          <span class="lugar-arrow" aria-label="Ver más">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="14" cy="14" r="13" stroke="#1F6FF0" stroke-width="2"/>
              <path d="M10 14H18M18 14L15 11M18 14L15 17" stroke="#1F6FF0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
        </div>
      </div>
      <div class="lugar-card" tabindex="0">
        <div class="lugar-img-container">
          <img src="assets/img/lugares/Parque simon bolivar.jpeg" alt="Parque simón bolivar">
        </div>
        <div class="lugar-info">
          <h3>Parque simón bolivar</h3>
          <p class="lugar-desc">El parque urbano más grande de Bogotá, perfecto para deportes, picnics y eventos masivos. Dispone de lagos, ciclovías, zonas verdes y espacios para conciertos. Es el pulmón de la ciudad y un lugar de encuentro para familias y amigos.</p>
          <span class="lugar-arrow" aria-label="Ver más">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="14" cy="14" r="13" stroke="#1F6FF0" stroke-width="2"/>
              <path d="M10 14H18M18 14L15 11M18 14L15 17" stroke="#1F6FF0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
        </div>
      </div>
      <div class="lugar-card" tabindex="0">
        <div class="lugar-img-container">
          <img src="assets/img/lugares/T bone.jpg" alt="Restaurante T bone">
        </div>
        <div class="lugar-info">
          <h3>Restaurante T bone</h3>
          <p class="lugar-desc">Restaurante reconocido por sus cortes de carne premium, ambiente moderno y excelente servicio. Ofrece una carta variada, opciones vegetarianas y una experiencia gastronómica ideal para compartir en familia o con amigos.</p>
          <span class="lugar-arrow" aria-label="Ver más">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="14" cy="14" r="13" stroke="#1F6FF0" stroke-width="2"/>
              <path d="M10 14H18M18 14L15 11M18 14L15 17" stroke="#1F6FF0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
        </div>
      </div>
    </div>
  </main>
</body>

</html>