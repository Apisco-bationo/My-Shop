<?php
// Démarrer la session pour accéder aux infos utilisateur
session_start();

// Exemple de variable utilisateur simulée
// À remplacer par l'intégration réelle de votre système d'authentification
$_SESSION['user_name'] = $_SESSION['user_name'] ?? "Invité";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Aide - Winers Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
		<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
		<link href="css/tiny-slider.css" rel="stylesheet">
		<link href="css/style.css" rel="stylesheet">
    <link rel="shortcut icon" href="favicon.png">

    <!-- Meta tags -->
    <meta name="description" content="Centre d'aide de Winers Shop">
    <meta name="keywords" content="aide, support, FAQ, Winers Shop">    

</head>
<body>

<!-- Navigation (Exemple) -->
<?php include 'header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4">Centre d’aide</h2>
    
    <p>Bonjour, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>. Comment pouvons-nous vous aider aujourd’hui ?</p>

    <div class="row">
        <div class="col-md-6">
            <h5>Questions fréquentes</h5>
            <ul>
                <li><a href="#">Comment suivre ma commande ?</a></li>
                <li><a href="#">Comment modifier mon mot de passe ?</a></li>
                <li><a href="#">Quels sont les moyens de paiement acceptés ?</a></li>
            </ul>
        </div>
        <div class="col-md-6">
            <h5>Contactez notre support</h5>
            <p>Si vous ne trouvez pas de réponse, n'hésitez pas à nous écrire.</p>
            <a href="contact.php" class="btn btn-primary">Contacter le support</a>
        </div>
    </div>
</div>

<!-- Footer -->
<?php include 'footer.php'; ?>

<!-- JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
