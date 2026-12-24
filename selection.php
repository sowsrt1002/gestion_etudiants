
<?php
require "connexion.php";

$sql = "SELECT * FROM etudiants";
$resultat = mysqli_query($connexion, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des étudiants</title>
</head>
<body>

<h2>Liste des étudiants</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Filière</th>
        <th>Moyenne</th>
        <th>Code</th>
        <th>Actions</th>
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

        <td>
            <a href="modifier.php?id=<?php echo $ligne['id']; ?>">
                Modifier
            </a>

            |

            <a href="supprimer.php?id=<?php echo $ligne['id']; ?>"
               onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">
                Supprimer
            </a>
        </td>
    </tr>
    <?php
    }
    ?>

</table>

</body>
</html>
