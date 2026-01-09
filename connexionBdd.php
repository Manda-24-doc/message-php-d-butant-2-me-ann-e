<?php

$servername = "localhost";
$username = "root";
$password = "";

try
{
    $pdo_options [PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;
    $bdd = new PDO('mysql:host=localhost;dbname=message_db','root','',$pdo_options);
    //die("test");
    
}
catch (Exception $e)
{
    die('Erreur : '.$e->getMessage());
}
?>