
<?php
require "connexion.php";

$filiere = $_POST["filiere"];

$sql = "SELECT * FROM etudiants WHERE filiere = '$filiere'";

$resultat = mysqli_query($connexion, $sql);
?>

<h2>Résultat de la recherche par filière</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Filière</th>
        <th>Moyenne</th>
        <th>Code</th>
    </tr>

    <?php
    while ($ligne = mysqli_fetch_array($resultat)) {
    ?>
    <tr>
        <td><?php echo $ligne["id"]; ?></td>
        <td><?php echo $ligne["nom"]; ?></td>
        <td><?php echo $ligne["filiere"]; ?></td>
        <td><?php echo $ligne["moyenne"]; ?></td>
        <td><?php echo $ligne["passe"]; ?></td>
    </tr>
    <?php
    }
    ?>
</table>
