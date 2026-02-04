<?php
$DOSSIER_PUBLIC = "http://localhost/PHP_L2GL/Projet3Taches/public/";
include_once 'includes/header.php';
include_once 'includes/navbar.php';
include_once 'includes/sidebar.php';
require_once 'traitement/request.php';
$page= isset($_GET['page']) ? $_GET['page'] : 'acceuil';
if (file_exists("pages/$page.php")){
    include_once("pages/$page.php");
} else {
    include_once 'pages/Erreur404.php';
}
include_once 'includes/footer.php';
?>