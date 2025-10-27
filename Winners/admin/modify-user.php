<?php
 
require "../connect/connect-2.php";

if(isset($_GET['id'])) {
    $modify_id = $_GET['id'];
    $editdata = $connect->prepare("SELECT * FROM admin WHERE id=$modify_id");
    $editdata->execute(array());
    $row = $editdata->fetch();

    $id = $row['id'];
    $name = $row['name'];
    $username = $row['username'];
    $email = $row['email'];
 }else{
    header("Location: users.php");
 }

    if(isset($_POST['submit'])) {

    $modify_name = $_POST['name'];
    $modify_username = $_POST['username'];
    $modify_email = $_POST['email'];
  
if(!empty($modify_name) AND !empty($modify_username) AND !empty($modify_email))
    {

    $updatedata = $connect->prepare("UPDATE admin SET name='$modify_name', username='$modify_username', email='$modify_email' WHERE id=$modify_id");

    $updatedata->execute(array());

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
    <h1>Modify admin</h1>
    <form action="" method="post">
        <label for="">Full name</label><br>
        <input type="text" name="name" id=""><br>

        <label for="">Username</label><br>
        <input type="text" name="username" id=""><br>

        <label for="">email</label><br>
        <input type="email" name="email" id=""><br>

        <input type="submit" value="Submit" name="submit">
        <?php if($_POST['submit']){?>
            <button><a href="users.php">View users</a></button>
        <?php } ?>
    </form>
</body>
</html>