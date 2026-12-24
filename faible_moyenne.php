
<?php
require "connexion.php";

$sql = "SELECT MIN(moyenne) AS faible_moyenne FROM etudiants";

$resultat = mysqli_query($connexion, $sql);

$ligne = mysqli_fetch_array($resultat);
?>

<h2>Plus faible moyenne des étudiants</h2>

<p>
    Plus faible moyenne :
    <?php echo $ligne["faible_moyenne"]; ?>
</p>
