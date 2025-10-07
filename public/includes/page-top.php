<?php
// page-top.php - cabeçalho / navbar
?>
<header>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Lucius Black Games</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
      aria-controls="mainNav" aria-expanded="false" aria-label="Alternar navegação">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="menuDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Catálogo
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="menuDropdown">
            <li><a class="dropdown-item" href="#">Consoles</a></li>
            <li><a class="dropdown-item" href="#">Consoles com Jailbreak</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>
</header>