
<?php
require "connexion.php";

$nom = $_POST["nom"];
$filiere = $_POST["filiere"];
$moyenne = $_POST["moyenne"];
$passe = $_POST["passe"];

$sql = "INSERT INTO etudiants (nom, filiere, moyenne, passe)
        VALUES ('$nom', '$filiere', '$moyenne', '$passe')";

if (mysqli_query($connexion, $sql)) {
    echo "Etudiant ajouté avec succès !";
} else {
    echo "Erreur : " . mysqli_error($connexion);
}
?>
