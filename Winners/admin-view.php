<?php
require "./Gestion/connect-2.php";
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Admin-view</title>
</head>

<body>
    <h1>Welcome admin : <?php
                        $_SESSION['username'] = $_GET['username'];
                        $admin = $_SESSION['username'];
                        echo $admin;
                        ?>
    </h1>
    <div class="alert alert-secondary" role="alert">
        <button type="button" class="btn btn-primary"><a href="./Gestion/products-view.php">products</a></button>
        <button type="button" class="btn btn-success"><a href="./admin/users.php">users</a></button>
        <button type="button" class="btn btn-primary"><a href="">admin</a></button>
        <button type="button" class="btn btn-primary"><a href="./Gestion/categories-view.php">categories</a></button>
    </div>
</body>