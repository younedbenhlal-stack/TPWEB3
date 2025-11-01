<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AJOUTER UN CONTACT</title>
</head>
<body>
    <title>AJOUTER UN CONTACT</title>
    <form action="index.php?page=add" method="post">
        <label>Nom :</label>
        <input type="text" name="nom"><br>

        <label>Prénom :</label>
        <input type="text" name="prenom"><br>

        <label>Email :</label>
        <input type="email" name="email"><br>

        <label>Téléphone :</label>
        <input type="text" name="telephone"><br>

        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>