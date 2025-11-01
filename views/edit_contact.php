<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDITER LE CONTACT NUMERO <?= htmlspecialchars($idDuContactaModifier) ?></title>
</head>
<body>
    <title>EDITER LE CONTACT NUMERO <?= htmlspecialchars($idDuContactaModifier) ?></title>
    <h1>EDITER LE CONTACT NUMERO <?= htmlspecialchars($idDuContactaModifier) ?></h1>
    <form action="index.php?page=edit" method="post">
        
    <!-- Ca c'est du bricolage cette ligne j'ai pas eu de meilleure idée pour pouvoir recuperer l'id qui est a la base dans le get dans le if du POST -->
    <input type="hidden" name="id" value="<?= htmlspecialchars($idDuContactaModifier) ?>">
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