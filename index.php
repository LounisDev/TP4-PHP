<?php ob_start();
session_start();
include 'vues/header.php';
include 'modeles/MonPdo.php';
include 'modeles/Continent.php';

$uc = empty($_GET['uc']) ? "acceuil" : $_GET['uc'];
switch($uc) {
    case 'acceuil' :
        include('vues/Accueil.php');
        break;
    case 'continents' :
        include('controllers/ContinentController.php');
        break;
}


include 'vues/footer.php';
?>