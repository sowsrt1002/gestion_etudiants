
<?php
require "connexion.php";

$sql = "SELECT MAX(moyenne) AS meilleure_moyenne FROM etudiants";

$resultat = mysqli_query($connexion, $sql);

$ligne = mysqli_fetch_array($resultat);
?>

<h2>Meilleure moyenne des étudiants</h2>

<p>
    Meilleure moyenne :
    <?php echo $ligne["meilleure_moyenne"]; ?>
</p>
