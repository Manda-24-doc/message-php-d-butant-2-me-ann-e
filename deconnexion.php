<?php

session_start();
$id_utilisateur = $_SESSION['id_utilisateur'];

session_destroy();
header('location: conversation.php');

?>