<?php
$host ="localhost";
$dbname="minimarket";
$user="root";
$passwd="";

try {
    $pdo=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8",$user,$passwd);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (\Throwable $th) {
    die("Erreur de connection a la base de donnee". $th->getMessage());
}



?>