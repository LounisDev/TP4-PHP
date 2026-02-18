
<div class="container text-primary text-center bg-primary bg-opacity-10 mt-5 p-5 rounded-4">
    <h1>Liste des Continents</h1>
</div>


<div class="container text-center mt-3 mb-3">
    <a href="index.php?uc=continents&action=ajouter" class="btn btn-primary btn-lg me-5"><i class="fa-solid fa-plus"></i> Ajouter un Continent
</a>
</div>

<table class="container table table-hover p-5 mt-5">
  <thead>
    <tr class="table-primary text-center">
      <th scope="col" class="col-md-3">Numéro</th>
      <th scope="col" class="col-md-3">Libellé</th>
      <th scope="col" class="col-md-3">Actions</th> 
    </tr>
  </thead>
    <tbody>
        <?php
        $tableclass = 0;
        foreach($lesContinents as $continent){
            if ($tableclass == 0) {
                echo '<tr class="table-light text-center">';
            }
            else {
                echo '<tr class="table-secondary text-center">';
            }
            echo '<td>'.$continent->getnum().'</td>';
            echo '<td>'.$continent->getlibelle().'</td>';
            echo '<td>
                    <a href="index.php?uc=continents&action=modifier&num='.$continent->getnum().'" class="btn btn-info btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                    <a href="#modalSupp" data-bs-toggle="modal" data-message="Voulez-vous vraiment supprimer ce continent ?" data-supp="index.php?uc=continents&action=supprimer&num='.$continent->getnum().'" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can"></i></a>
                  </td>';
            echo '</tr>';
        
            if ($tableclass == 0) {
                $tableclass++;
            }
            else {
                $tableclass--;
            }
        }
        ?>
  <tbody>

<?php include 'vues/footer.php'; 
?>