<?php
$host = '127.0.0.1';
$port = 3306;
$db_name = 'gestion_taches';
$username = 'root';
$password = '22022007';

try{
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db_name",$username,$password);
    
} catch (Exception $e){
    die("error: ".$e -> getMessage());
}


?>