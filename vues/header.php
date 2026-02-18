
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css">
    <script src="https://kit.fontawesome.com/b2036e060d.js" crossorigin="anonymous"></script> 
    <title>Biliothéque</title>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
  <h1 class="text-white p-3">Biliothéque</h1>
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01" aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarColor01">
      <ul class="navbar-nav me-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"> <i class="fa-solid fa-book"></i>Gestion des genres </a>
          <div class="dropdown-menu"> <!-- Ajouter des icones fontawesome Plus tard  -->
            <a class="dropdown-item" href="liste_Genres.php">Liste des Genres</a>
            <a class="dropdown-item" href="bsdGenres.php">Ajouter Un Genre</a>
        </li>
        <li class="nav-item dropdown"> <!-- Ajouter des icones fontawesome Plus tard  -->
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><i class="fa-solid fa-earth-africa"></i>Gestion des continents </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="index.php?uc=continents&action=liste">Liste des Continents</a>
            <a class="dropdown-item" href="#">Ajouter Un Continent</a>
        </li>
        <li class="nav-item dropdown"> <!-- Ajouter des icones fontawesome Plus tard  -->
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><i class="fa-solid fa-flag"> </i>Gestion des nationalités </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="liste_Nationalites.php">Liste des nationnalité</a>
            <a class="dropdown-item" href="bsdNationalite.php">Ajouter une nationnalité</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<?php   
if (!empty($_SESSION['message'])) {
    $message = $_SESSION['message'];
    foreach ($message as $cle => $message) {
        echo '<div class="alert container alert-dismissible alert-'.$cle.' mt-4 text-center">'. $message .'
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
    $_SESSION['message'] = [];
}

?>