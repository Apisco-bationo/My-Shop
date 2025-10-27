<?php
// session_start();
$_SESSION = array();

if(isset($_SESSION)){

session_unset();
session_destroy();

session_reset();
session_start();

header("Location: ../index.php");
}

?>