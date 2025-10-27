<?php
session_start();

// Exemple de données simulées (à remplacer par la vraie récupération en base de données)
$_SESSION['user_name'] = $_SESSION['user_name'] ?? "Invité";
$_SESSION['user_email'] = $_SESSION['user_email'] ?? "email@exemple.com";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Paramètres du compte</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
	<link href="css/tiny-slider.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet"> 
  <link rel="shortcut icon" href="favicon.png">

  <!-- Meta tags -->
  <meta name="description" content="Gérez vos paramètres de compte sur Winers Shop">
  <meta name="keywords" content="paramètres, compte, utilisateur, Winers Shop">
</head>
<body>

<!-- Header -->
<?php include 'header.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">Paramètres du compte</h2>

  <form action="traitement_parametres.php" method="POST">
    <div class="mb-3">
      <label for="nom" class="form-label">Nom complet</label>
      <input type="text" name="nom" id="nom" class="form-control" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Adresse email</label>
      <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($_SESSION['user_email']) ?>" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Nouveau mot de passe</label>
      <input type="password" name="password" id="password" class="form-control" placeholder="Laisser vide pour ne pas changer">
    </div>

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
  </form>
</div>

<!-- Footer -->
<?php include 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
