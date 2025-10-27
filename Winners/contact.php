<!doctype html>
<html lang="fr">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="Winers Shop">
	<link rel="shortcut icon" href="favicon.png">

	<meta name="description" content="Contactez Winers Shop pour vos besoins en produits de qualité !" />
	<meta name="keywords" content="ecommerce, boutique, winers shop, contact" />

	<!-- Bootstrap CSS -->
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
	<link href="css/tiny-slider.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
	<title>Contact | Winers Shop</title>
</head>

<body>

	<?php include 'header.php'; ?>

	<!-- Section Héros -->
	<div class="hero">
		<div class="container">
			<div class="row justify-content-between">
				<div class="col-lg-5">
					<div class="intro-excerpt">
						<h1>Contact</h1>
						<p class="mb-4">Besoin d'informations ou d'assistance ? N'hésitez pas à nous contacter via ce formulaire ou les moyens indiqués.</p>
						<p><a href="cart.php" class="btn btn-secondary me-2">Commander maintenant</a><a href="shop.php" class="btn btn-white-outline">Explorer</a></p>
					</div>
				</div>

				<div class="col-lg-5">
					<div class="img-wrap">
						<img src="images/slider-3.jpg" alt="Image qualité" class="img-fluid">
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Formulaire de contact -->
	<div class="untree_co-section">
		<div class="container">

			<div class="block">
				<div class="row justify-content-center">

					<div class="col-md-8 col-lg-8 pb-4">
						<div class="row mb-5">

							<div class="col-lg-4">
								<div class="service no-shadow align-items-center link horizontal d-flex active">
									<div class="service-icon color-1 mb-4">
										<i class="fas fa-map-marker-alt"></i>
									</div>
									<div class="service-contents">
										<p>Yopougon, Abidjan, Côte d'Ivoire</p>
									</div>
								</div>
							</div>

							<div class="col-lg-4">
								<div class="service no-shadow align-items-center link horizontal d-flex active">
									<div class="service-icon color-1 mb-4">
										<i class="fas fa-envelope"></i>
									</div>
									<div class="service-contents">
										<p>contact@winersshop.ci</p>
									</div>
								</div>
							</div>

							<div class="col-lg-4">
								<div class="service no-shadow align-items-center link horizontal d-flex active">
									<div class="service-icon color-1 mb-4">
										<i class="fas fa-phone-alt"></i>
									</div>
									<div class="service-contents">
										<p>+225 07 68 74 47 68</p>
									</div>
								</div>
							</div>
						</div>

						<form>
							<div class="row">
								<div class="col-6">
									<div class="form-group">
										<label class="text-black" for="fname">Prénom</label>
										<input type="text" class="form-control" id="fname" placeholder="Votre prénom">
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label class="text-black" for="lname">Nom</label>
										<input type="text" class="form-control" id="lname" placeholder="Votre nom">
									</div>
								</div>
							</div>

							<div class="form-group">
								<label class="text-black" for="email">Adresse e-mail</label>
								<input type="email" class="form-control" id="email" placeholder="votreadresse@mail.com">
							</div>

							<div class="form-group mb-5">
								<label class="text-black" for="message">Message</label>
								<textarea class="form-control" id="message" cols="30" rows="5" placeholder="Votre message ici..."></textarea>
							</div>

							<button type="submit" class="btn btn-primary-hover-outline">Envoyer le message</button>
						</form>

					</div>

				</div>

			</div>

		</div>
	</div>

	<?php include 'footer.php'; ?>

	<script src="js/bootstrap.bundle.min.js"></script>
	<script src="js/tiny-slider.js"></script>
	<script src="js/custom.js"></script>
</body>

</html>