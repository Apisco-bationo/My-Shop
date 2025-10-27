<?php
session_start();
    require "./Gestion/connect-2.php";

    if (isset($_POST['submit'])) {
        $username = htmlspecialchars(trim($_POST['username']));
        $code = htmlspecialchars(trim($_POST['code']));
        $passwd = htmlspecialchars(trim($_POST['passwd']));

        if (!empty($username) && !empty($code) && !empty($passwd)) {

                 $insertUser = $connect->prepare("SELECT * FROM admin WHERE code = ?");
                 $insertUser->execute(array($code));
            
                 header("location:admin-view.php");

            } else {
                $erreur = "Connexion failed...";
            }
            
    } else {
            $erreur = 'The columns is empty...';
          }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />

  <!-- Ton CSS personnalisé -->
  <link rel="stylesheet" href="./inscription/login.css" />

    <title>Login-admin</title>
</head>
<body>
    <div class="container">
     <div class="form-panel">
     <h2 class="page-header">Admin login</h2>
    <form action="" method="post">
        <div class="form-group">
        <label for="">Username</label><br>
        <input type="text" name="username"  class="form-control" id=""><br>
        </div>
        <div class="form-group">
        <label for="">Code</label><br>
        <input type="text" name="code"  class="form-control" id=""><br>
        </div>
        <div class="form-group">
        <label for="">Password</label><br>
        <input type="text" name="passwd"  class="form-control" id=""><br>
        </div>
        <input type="submit" class="btn btn-action" value="submit" name="submit">
    </form>
    </div>
</div>
</body>
</html>