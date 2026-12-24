<?php
require "connexion.php";

$id = $_GET["id"];

$sql = "DELETE FROM etudiants WHERE id = '$id'";

if (mysqli_query($connexion, $sql)) {
    echo "Etudiant supprimé avec succès !";
} else {
    echo "Erreur : " . mysqli_error($connexion);
}
?>