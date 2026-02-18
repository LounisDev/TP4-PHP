<div class="container text-primary text-center bg-primary bg-opacity-10 mt-5 p-5 rounded-4">
    <?php if ($mode == 'ajouter') 
        echo "<h1>Ajout d'un continent</h1>";
    else
        echo "<h1>Modification d'un continent</h1>";
    ?>
</div>

<form action="index.php?uc=continents&action=valideForm" method="post">
    <div class="mb-3 container mt-5 col-md-3">
        <label for="libelle" class="form-label">Libellé du continent</label>
        <input type="text" class="form-control" id="libelle" name="libelle" value ="<?php if ($mode == 'modifier') {echo $leContinent->getLibelle();} ?>">
    
    </div>
    <input type="hidden" id="num" name="num" value ="<?php if ($mode == 'modifier') {echo $leContinent->getNum();} ?>"/>
    <div class="container text-center mb-5">
        <button type="submit" class="<?php if ($mode == 'modifier') {echo "btn btn-info btn-lg";} else {echo "btn btn-success btn-lg";} ?>"> <i class="fa-solid fa-plus"></i> <?php if ($mode == 'modifier') {echo "Modifier le continent";} else {echo "Ajouter le continent";} ?></button>
        <a href="index.php?uc=continents&action=liste" class="btn btn-warning btn-lg"> <i class="fa-solid fa-circle-left"></i> Revenir sur la liste</a>
    </div>

</form>

<?php
include 'vues/footer.php';  
?>
