<?php
require ("../Gestion/connect-2.php");

if(isset($_POST["inscription"])) {
      $name = htmlspecialchars($_POST['name']);
	    $username = htmlspecialchars($_POST['username']);
	    $passwd = htmlspecialchars($_POST['passwd']);
      $confirm_passwd = htmlspecialchars($_POST['confirm_passwd']);
	    $email = htmlspecialchars($_POST['email']);

	if(!empty($_POST['username']) AND !empty($_POST['passwd']) AND !empty($_POST['email'])) {

      $password = password_hash($passwd, PASSWORD_BCRYPT);

		$reqMail = $connect->prepare("SELECT * FROM users WHERE email = ?");
		$reqMail->execute(array($email));
		$emailExist = $reqMail->rowCount();
		if($emailExist == 0) {

                 $insertUser = $connect->prepare("INSERT INTO users (username, password, email, name) VALUES (?, ?, ?, ?)");
                 $insertUser->execute(array($username, $password, $email, $name));
                 header("location :index_con.php?inscription=success");
	        
	    } else {
	        	$erreur = "Adresse mail déjà utilisée !";
	           }
	            
	}
	else
	{
		$erreur = "Tous les champs doivent être complétés !";
	}
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Inscription</title>

  <!-- Bootstrap 3 (si tu préfères Bootstrap 5, je peux te le mettre aussi) -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

  <!-- Ton fichier CSS personnalisé -->
  <link rel="stylesheet" href="inscription.css">
</head>
<body>
  <article class="container maincontent">
    <header class="page-header text-center">
      <h1>Inscription</h1>
    </header>

    <div class="form-container">
      <div class="panel form-panel">
        <div class="panel-body">

          <h3 class="thin text-center">Créer un nouveau compte</h3>
          <p class="text-center text-muted">Déjà un compte ? <a href="login.php">Connectez-vous</a></p>

          <form action="" method="post">
            <div class="form-group">
              <label for="name">Nom et Prénoms</label>
              <input type="text" id="name" name="name" class="form-control">
            </div>

            <div class="form-group">
              <label for="username">Username</label>
              <input type="text" name="username" id="username" class="form-control">
            </div>

            <div class="form-group">
              <label for="email">E-mail</label>
              <input type="email" name="email" id="email" class="form-control">
            </div>

            <div class="form-group">
              <label for="passwd">Password</label>
              <input type="password" name="passwd" id="passwd" class="form-control">
            </div>

            <div class="form-group">
              <label for="confirm_passwd">Confirm Password</label>
              <input type="password" name="confirm_passwd" id="confirm_passwd" class="form-control">
            </div>

            <div class="checkbox">
              <label>
                <input type="checkbox" required>
                J'ai lu et j'accepte les <a href="page_terms.html">Termes et Conditions</a>
              </label>
            </div>

            <div class="text-right">
              <button class="btn btn-action" type="submit" name="inscription">S'inscrire</button>
            </div>
          </form>

          <?php if (isset($erreur)) { echo '<p class="text-danger">'.$erreur.'</p>'; } ?>

        </div>
      </div>
    </div>
  </article>
   <script src="js/bootstrap.bundle.min.js"></script>
		<script src="js/tiny-slider.js"></script>
		<script src="js/custom.js"></script>
</body>
</html>
