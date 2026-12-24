
<?php
require "connexion.php";

$sql = "SELECT COUNT(*) AS nombre FROM etudiants";

$resultat = mysqli_query($connexion, $sql);

$ligne = mysqli_fetch_array($resultat);
?>

<h2>Nombre total d'étudiants</h2>

<p>
    Nombre d'étudiants :
    <?php echo $ligne["nombre"]; ?>
</p>
