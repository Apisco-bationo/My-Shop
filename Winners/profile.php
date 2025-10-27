
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Mon Profil - Winers Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/tiny-slider.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="profile-card text-center">
        <img src="" alt="Photo de profil" class="profile-image mb-3">
        <h2 class="profile-name">Bienvenue, </h2>
        <p class="text-muted">Client fidèle chez Winers Shop</p>

        <hr class="my-4" style="border-top: 1px solid #e0e0e0;">

        <h3 class="mb-4">Mes Informations</h3>
        <p><strong>Email :</strong> <span class="text-muted">   </span></p>
        <p><strong>Téléphone :</strong> <span class="text-muted">   </span></p>
        <p><strong>Adresse :</strong> <span class="text-muted">   </span></p>
        <p><strong>Date d'inscription :</strong> <span class="text-muted">   </span></p>
        <p><strong>Dernière connexion :</strong> <span class="text-muted">   </span></p>


        <div class="mt-4 d-flex justify-content-center gap-3">
          <a href="modifier_profil.php" class="btn btn-outline-primary"><i class="fa fa-edit me-1"></i> Modifier</a>
          <a href="deconnexion.php" class="btn btn-danger"><i class="fa fa-sign-out-alt me-1"></i> Déconnexion</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
