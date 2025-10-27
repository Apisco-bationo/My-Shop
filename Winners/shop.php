<!doctype html>
<html lang="fr">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Winers Shop</title>
	<link rel="shortcut icon" href="favicon.png">
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
	<link href="css/tiny-slider.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
</head>

<body>
	<?php include 'header.php'; ?>

	<div id="carouselExampleFade" class="carousel slide carousel-fade mb-5" data-bs-ride="carousel" style="max-height: 400px; overflow: hidden; border-radius: 10px;">
  <div class="carousel-inner">
    <div class="carousel-item active position-relative">
      <img src="images/thumbnail_1000x600px-120822.jpg" class="d-block w-100 carousel-img" alt="Montre Connectée">
      <div class="carousel-caption">
        <a href="#" class="btn btn-success btn-lg">Achetez maintenant</a>
      </div>
    </div>
    <!-- autres items... -->
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

	<!-- Start Categories Section -->
	<div class="container mb-5">
		<h2 class="text-center mb-4">Nos Catégories</h2>
		<div class="row justify-content-center">

			<!-- Catégorie 1 -->
			<div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
				<a class="product-item text-center" href="baskets.php">
					<img src="images/509d5b626b181ea55afec09638975688.jpg" class="img-fluid product-thumbnail mb-2" alt="Paires de Baskets">
					<h5 class="product-title">Paires de Baskets</h5>
					<strong class="product-price d-block">25 000 FCFA</strong>
				</a>
			</div>

			<!-- Catégorie 2 -->
			<div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
				<a class="product-item text-center" href="chaises.php">
					<img src="images/product-2.png" class="img-fluid product-thumbnail mb-2" alt="Chaise">
					<h5 class="product-title">Chaise</h5>
					<strong class="product-price d-block">40 000 FCFA</strong>
				</a>
			</div>

			<!-- Catégorie 3 -->
			<div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
				<a class="product-item text-center" href="ensemble-dames.php">
					<img src="images/téléchargement.png" class="img-fluid product-thumbnail mb-2" alt="Ensemble Dames">
					<h5 class="product-title">Ensemble Dames</h5>
					<strong class="product-price d-block">20 000 FCFA</strong>
				</a>
			</div>

		</div>
	</div>
	<!-- End Categories -->

	<?php include 'footer.php'; ?>
	<script src="js/bootstrap.bundle.min.js"></script>
	<script src="js/tiny-slider.js"></script>
	<script src="js/custom.js"></script>
</body>

</html>