<?php
session_start();

include '../connect/connect-2.php';
$id = $_GET['id'];
$sql = $connect->prepare("DELETE FROM admin WHERE id=:identifier;");
$sql -> bindParam(':identifier', $id, PDO::PARAM_INT);
$result = $sql->execute();
header("location: ./users.php");
exit;
?>