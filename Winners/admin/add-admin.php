<?php
    //  ini_set('display_errors', 1);  // Active l'affichage des erreurs
    //  ini_set('display_startup_errors', 1); // Active l'affichage des erreurs de démarrage
    //  error_reporting(E_ALL); // Définit le niveau d'erreurs à afficher
require "../connect/connect-2.php";

$username = htmlspecialchars($_POST['username']);
$passwrd = htmlspecialchars($_POST['passwrd']);
$email = htmlspecialchars($_POST['email']);
$name = htmlspecialchars($_POST['f-name']);
$code = htmlspecialchars($_POST['code']);
if(isset($_POST['submit'])) {
	if(!empty($username) && !empty($passwrd) && !empty($email) && !empty($name) && !empty($code)) {
		$reqCode = $connect->prepare("SELECT * FROM admin WHERE code = ?");
		$reqMail = $connect->prepare("SELECT * FROM admin WHERE email = ?");
		$reqCode->execute(array($code));
		$reqMail->execute(array($email));
		$codeExist = $reqCode->rowCount();
        $mailExist = $reqMail->rowCount();
        
		if($mailExist == 0 && $codeExist == 0) {
            $passwrd = password_hash($passwrd, PASSWORD_BCRYPT);
            $insertUser = $connect->prepare("INSERT INTO admin (username, passwrd, email, name, code) VALUES (?, ?, ?, ?, ?)");
            $insertUser->execute(array($username, $passwrd, $email, $name, $code));
            echo "Admin add";
            header("location: admin.php");
	    }
        else
        {
	        echo "This code or mail address is already use !";
	    }    
	}
    else
	{
		echo "All columns don't have empty !";
	}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add-users</title>
</head>
<body>
    <h1>Add admin</h1>
    <form action="" method="post">
        <label for="">Full name</label><br>
        <input type="text" name="f-name" id=""><br>

        <label for="">Username</label><br>
        <input type="text" name="username" id=""><br>

        <label for="">Password</label><br>
        <input type="password" name="passwrd" id=""><br>

        <label for="">email</label><br>
        <input type="email" name="email" id=""><br>

        <label for="">Code</label><br>
        <input type="text" name="code" id=""><br>

        <input type="submit" value="Submit" name="submit">
        <?php if($_POST['submit']){?>
            <button><a href="admin.php">View users</a></button>
        <?php } ?>
    </form>
</body>
</html>