
<?php
$connexion = mysqli_connect(
    "localhost",
    "root",
    "",
    "gestion_etudiants"
);

if (!$connexion) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
?>
