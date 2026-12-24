<?php
require "connexion.php";

$id = $_POST["id"];
$nom = $_POST["nom"];
$filiere = $_POST["filiere"];
$moyenne = $_POST["moyenne"];
$passe = $_POST["passe"];

$sql = "UPDATE etudiants SET
        nom = '$nom',
        filiere = '$filiere',
        moyenne = '$moyenne',
        passe = '$passe'
        WHERE id = '$id'";

if (mysqli_query($connexion, $sql)) {
    echo "Etudiant modifié avec succès !";
} else {
    echo "Erreur : " . mysqli_error($connexion);
}
?>