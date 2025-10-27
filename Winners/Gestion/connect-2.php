<?php

define('ERROR_LOG_FILE', 'errors.log');
try {
  $connect = new PDO('mysql:localhost=127.0.0.1;dbname=my_shop', 'root', 'Koffiz3');
  $connect -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  // echo "Connexion réussie !";
} catch(PDOException $e) {
    $error = $e->getMessage();
    echo "ERROR PDO : ".$error." storage in ". ERROR_LOG_FILE."\n";
    error_log($error, 3,ERROR_LOG_FILE);
    die('Erreur:'. $error);
}