
<?php
require "connexion.php";

$sql = "SELECT AVG(moyenne) AS moyenne_generale FROM etudiants";

$resultat = mysqli_query($connexion, $sql);

$ligne = mysqli_fetch_array($resultat);
?>

<h2>Moyenne générale des étudiants</h2>

<p>
    Moyenne générale :
    <?php echo $ligne["moyenne_generale"]; ?>
</p>
