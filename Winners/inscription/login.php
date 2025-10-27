<?php
require("../Gestion/connect-2.php");

if(isset($_POST['connexion'])){
  
            $username = htmlspecialchars($_POST['username']);
	          $passwd = htmlspecialchars($_POST['password']);
           if(!empty($_POST['username']) AND !empty($_POST['password']))
         {
           $password = password_hash($passwd, PASSWORD_BCRYPT);

           $reqUser = $connect->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
           $requUer->execute(array($username, $password));
           $userExist = $reqUser->rowCount();
           if($userExist !== null) {

            header("Location:index_con.php?message:connexion_success");
            
               }else{
                 $erreur = "<div class='alert alert-danger' style='font-size:23px; color:white; background-color:red;'><i class='fas fa-exclamation-triangle' style='color:yellow;'></i> Mauvais USERNAME ou MOT DE PASSE ! <i class='fas fa-exclamation-triangle' style='color:yellow;'></i></div>";
                    }
              }
           else
           {
             $erreur = "<div class='alert alert-danger' style='font-size:23px; color:white; background-color:red;'><i class='fas fa-exclamation-triangle' style='color:yellow;'></i>Tous les champs doivent être complétés <i class='fas fa-exclamation-triangle' style='color:yellow;'></i></div>";
           }
         } 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Connexion</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />

  <!-- Ton CSS personnalisé -->
  <link rel="stylesheet" href="login.css" />
</head>

<body>
  <div class="container">
    <?php
      if(isset($erreur)) { echo $erreur;};
    ?>
    <div class="form-panel">
      <h2 class="page-header">Connexion</h2>
      <form action="" method="post">
        <div class="form-group">
          <label for="username">Nom d'utilisateur</label>
          <input type="text" id="username" name="username" class="form-control" required autofocus />
        </div>
        <div class="form-group">
          <label for="password">Mot de passe</label>
          <input type="password" id="password" name="password" class="form-control" required />
        </div>
        <button type="submit" class="btn btn-action" name="connexion">Se connecter</button>
      </form>
      <p class="text-center" style="margin-top: 15px;">
        Pas encore de compte ? <a href="inscription.php">Inscrivez-vous</a>
      </p>
    </div>
  </div>

  <!-- jQuery + Bootstrap JS -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>
