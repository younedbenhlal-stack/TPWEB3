<?php 

$dsn="mysql:host=localhost:8889/;dbname=contacts;charset=utf8";
$user="root";
$password="root";
$options=[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];

/*
try {
    $pdo = new PDO($dsn, $user, $password, $options);
}
catch (PDOException $e){
    echo "ERREUR DE CONNEXION :" + $e->getMessage();
}
*/




?>