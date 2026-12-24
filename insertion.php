<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un étudiant</title>
</head>
<body>

    <h2>Ajouter un étudiant</h2>

    <form action="ajouter_traitement.php" method="post">

        <label>Nom :</label>
        <input type="text" name="nom" required>
        <br><br>

        <label>Filière :</label>
        <input type="text" name="filiere" required>
        <br><br>

        <label>Moyenne :</label>
        <input type="number" name="moyenne" step="0.01">
        <br><br>

        <label>Code :</label>
        <input type="text" name="passe" required>
        <br><br>

        <button type="submit">Ajouter</button>

    </form>

</body>
</html>