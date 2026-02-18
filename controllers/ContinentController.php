<?php
$action = $_GET['action'];
switch ($action){
    case 'liste':
        $lesContinents=Continent::findall();
        include 'vues/listeContinents.php';
    break;
    case 'ajouter' :
        $mode = "ajouter";
        include 'vues/formContinent.php';
    break;
    case 'modifier' :
        $mode = "modifier";
        $leContinent=Continent::findByNum($_GET['num']);
        include 'vues/formContinent.php';
    break; 
    case 'supprimer' :
        $continent=Continent::findByNum($_GET['num']);
        $nb=Continent::delete($continent);
        if ($nb==1){
            $_SESSION['message']= ["success"=>"Continent supprimé avec succès"];
        }
        else {
            $_SESSION['message']= ["danger"=>"Continent ne peut pas être supprimé"];
        }
        header('Location: index.php?uc=continents&action=liste');
        exit();
    break; 
    case 'valideForm' :
        $continent = new Continent();
        if (empty($_POST['num'])) { // cas de l'ajout
            $continent->setlibelle($_POST['libelle']);
            $nb=Continent::add($continent);
            $message = "ajouté avec succès";
        }
        else { // cas de la modification
            $continent->setlibelle($_POST['libelle']);
            $continent->setnum($_POST['num']);
            $nb=Continent::update($continent);
            $message = "modifié avec succès";
        }

        if ($nb==1){
            $_SESSION['message']= ["success"=>"Continent $message"];
        }
        else {
            $_SESSION['message']= ["danger"=>"Continent $message"];
        }
    header('Location: index.php?uc=continents&action=liste');
}
?>