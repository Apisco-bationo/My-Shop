<?php
require "../connect/connect.php";
if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $username = $_POST['username'];
        $email = $_POST['email'];
        $name = $_POST['name'];
        $code = $_POST['code'];

        if (filter_var($email)) {
            $updateAdmin = $connect->prepare("UPDATE admin SET username = :username, email = :email, name = :name, code = :code WHERE id = :identifier");
            $updateAdmin->bindParam(':identifier', $id, PDO::PARAM_INT);
            $updateAdmin->execute();
            echo "Admin update";
            header("location: ./admin.php");
            exit;   
        }else {
            echo "Enter a valid mail address";
        }
    }  