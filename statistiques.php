
<?php
require "connexion.php";

$sql = "SELECT
        COUNT(*) AS nombre,
        AVG(moyenne) AS moyenne_generale,
        MAX(moyenne) AS meilleure_moyenne,
        MIN(moyenne) AS faible_moyenne
        FROM etudiants";

$resultat = mysqli_query($connexion, $sql);

$ligne = mysqli_fetch_array($resultat);
?>

<h2>Statistiques des étudiants</h2>

<p>Nombre total d'étudiants :
<?php echo $ligne["nombre"]; ?></p>

<p>Moyenne générale :
<?php echo $ligne["moyenne_generale"]; ?></p>

<p>Meilleure moyenne :
<?php echo $ligne["meilleure_moyenne"]; ?></p>

<p>Plus faible moyenne :
<?php echo $ligne["faible_moyenne"]; ?></p>
