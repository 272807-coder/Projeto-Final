<?php
// index.php - página principal
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>LB Games Store</title>

  <!-- Bootstrap CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="" crossorigin="anonymous">

  <!-- CSS local (depois do bootstrap) -->
  <link rel="stylesheet" href="css/default.css">
</head>
<body>

<?php include __DIR__ . '/includes/page-top.php'; ?>

<!-- Slider / Carousel -->
<div id="homeCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="public/img/ham-ico-64.png" class="d-block w-100 carousel-image" alt="Lucius">
      <div class="carousel-caption d-none d-md-block">
        <h5>Boas vindas á nossa loja!</h5>
        <p>A loja n°1 do Brasil, de Gamers pra Gamers!</p>
      </div>
    </div>
    <!-- Exemplo de segundo slide (pode trocar a imagem) -->
    <div class="carousel-item">
      <img src="https://educ.jmu.edu/~mehegaji/assignment-2/Pasted%20Graphic%202.png"
       class="d-block w-100 carousel-image" alt="Lucius 2">
      <div class="carousel-caption d-none d-md-block">
        <h5>Agora com Consoles Desbloqueados!</h5>
        <p>Destrave totalmente o potencial do seu console!</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Anterior</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Próximo</span>
  </button>
</div>

<!-- Conteúdo em cards -->
<section class="container my-5 page-content">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100">
        <img src="public/img/pl3.png" class="card-img-top" alt="Destaque 1">
        <div class="card-body">
          <h5 class="card-title">PS3</h5>
          <p class="card-text">disponivel nos modelos: fat, slim e super slim</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="public/img/pl4.png" class="card-img-top" alt="Destaque 2">
        <div class="card-body">
          <h5 class="card-title">PS4</h5>
          <p class="card-text">Disponivel nos modelos: fat, slim e pro</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="public/img/xbox360.png" class="card-img-top" alt="Destaque 3">
        <div class="card-body">
          <h5 class="card-title">XBOX 360</h5>
          <p class="card-text">Disponivel nos modelos S e E.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/page-bottom.php'; ?>

<!-- Bootstrap JS (CDN) + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="" crossorigin="anonymous"></script>
</body>
</html>