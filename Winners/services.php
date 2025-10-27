<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="Winers Shop">
  <link rel="shortcut icon" href="favicon.png">
  <meta name="description" content="Nos services chez Winers Shop">
  <meta name="keywords" content="ecommerce, services, livraison, support, retour">

  <title>Nos Services | Winers Shop</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="css/tiny-slider.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>
<!-- Hero Section -->
<div class="hero py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
      <h1 class="mb-3 text-dark">Nos Services</h1>
        <p class="mb-4">Chez Winers Shop, nous offrons bien plus que des produits : nous vous offrons une expérience client fluide, rapide et rassurante. Découvrez nos principaux services ci-dessous.</p>
        <a href="shop.php" class="btn btn-primary me-2">Voir la Boutique</a>
        <a href="#services" class="btn btn-outline-dark">En savoir plus</a>
      </div>
      <div class="col-lg-6 text-center">
        <img src="images/360_F_124287393_A0wFwh47hLLddSoeJB5j1K17k5GyQTwR.jpg" alt="Nos services" class="img-fluid" style="max-height: 320px;">
      </div>
    </div>
  </div>
</div>

<!-- Services Cards -->
<div class="container py-5" id="services">
  <div class="row text-center mb-4">
    <div class="col">
      <h2 class="section-title">Ce que nous offrons</h2>
      <p class="text-muted">Nos services pour améliorer votre expérience d'achat</p>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-6 col-lg-3">
      <div class="card h-100 text-center">
        <div class="card-body">
          <img src="images/truck.svg" class="mb-3" alt="Livraison" style="height: 50px;">
          <h5 class="card-title">Livraison Rapide</h5>
          <p class="card-text">Recevez vos produits partout en 24 à 72h. Livraison gratuite à partir de 25.000 FCFA.</p>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="card h-100 text-center">
        <div class="card-body">
          <img src="images/support.svg" class="mb-3" alt="Support client" style="height: 50px;">
          <h5 class="card-title">Assistance 24/7</h5>
          <p class="card-text">Notre équipe est disponible par téléphone, WhatsApp ou email à toute heure.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card h-100 text-center">
        <div class="card-body">
          <img src="images/return.svg" class="mb-3" alt="Retours faciles" style="height: 50px;">
          <h5 class="card-title">Retours Simples</h5>
          <p class="card-text">Vous avez 7 jours pour retourner un article non utilisé et obtenir un échange ou remboursement.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card h-100 text-center">
        <div class="card-body">
          <img src="images/ORAC.ci_cbe7af31-9b55-4c36-8338-0625734b05b5_b.jpg" class="mb-3" alt="Paiement sécurisé" style="height: 50px;">
          <h5 class="card-title">Paiement Sécurisé</h5>
          <p class="card-text">Payez en toute confiance via Mobile Money ou carte bancaire.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Call to Action -->
<div class="bg-dark text-white text-center py-5">
  <h2 class="mb-3">Vous avez des questions ou un besoin spécifique ?</h2>
  <p class="mb-4">Notre service client est là pour vous accompagner à chaque étape.</p>
  <a href="contact.php" class="btn btn-outline-light">Contactez-nous</a>
</div>

<?php include 'footer.php'; ?>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/tiny-slider.js"></script>
<script src="js/custom.js"></script>
</body>
</html>
