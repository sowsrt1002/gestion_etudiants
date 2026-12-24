
<?php
require "connexion.php";

$id = $_GET["id"];

$sql = "SELECT * FROM etudiants WHERE id = '$id'";
$resultat = mysqli_query($connexion, $sql);

$ligne = mysqli_fetch_array($resultat);
?>

<h2>Modifier un étudiant</h2>

<form action="modifier_traitement.php" method="post">

    <input type="hidden" name="id" value="<?php echo $ligne['id']; ?>">

    Nom :
    <input type="text" name="nom" value="<?php echo $ligne['nom']; ?>" required>
    <br><br>

    Filière :
    <input type="text" name="filiere" value="<?php echo $ligne['filiere']; ?>" required>
    <br><br>

    Moyenne :
    <input type="number" step="0.01" name="moyenne" value="<?php echo $ligne['moyenne']; ?>">
    <br><br>

    Code :
    <input type="text" name="passe" value="<?php echo $ligne['passe']; ?>" required>
    <br><br>

    <button type="submit">Modifier</button>

</form>
