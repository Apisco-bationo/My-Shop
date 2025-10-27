<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Liste de Souhaits - Winers Shop</title>
 <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/tiny-slider.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Header simplifié -->
<header class="bg-dark text-white p-3">
  <div class="container d-flex justify-content-between">
    <h1 class="h4 m-0">Winers Shop</h1>
    <nav>
      <a href="index.php" class="text-white me-3">Accueil</a>
      <a href="deconnexion" class="text-warning fw-bold">Deconnexion</a>
    </nav>
  </div>
</header>

<!-- Contenu principal -->
<div class="container mt-5">
  <h2 class="mb-4">Ma Liste de Souhaits</h2>

  <div class="row">
    <!-- Produit 1 -->
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="images/casque.jpg" class="card-img-top" alt="Casque Bluetooth" style="max-height: 200px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title">Casque Bluetooth</h5>
          <p class="card-text"><strong>10 000 FCFA</strong></p>
          <a href="commande.html" class="btn btn-primary">Acheter</a>
        </div>
      </div>
    </div>

    <!-- Produit 2 -->
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="images/montre.jpg" class="card-img-top" alt="Montre Connectée" style="max-height: 200px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title">Montre Connectée</h5>
          <p class="card-text"><strong>15 000 FCFA</strong></p>
          <a href="commande.html" class="btn btn-primary">Acheter</a>
        </div>
      </div>
    </div>

    <!-- Produit 3 -->
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="images/enceinte.jpg" class="card-img-top" alt="Enceinte Portable" style="max-height: 200px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title">Enceinte Portable</h5>
          <p class="card-text"><strong>12 000 FCFA</strong></p>
          <a href="commande.html" class="btn btn-primary">Acheter</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
