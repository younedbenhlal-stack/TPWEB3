<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
</head>
<body>
    <h1>VUE SUR LE CONTACT ID :  <?= htmlspecialchars($user->getId()) ?></h1>
    <table border="1" cellpadding="5" width="100%">
    
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prenom</th>
        <th>Email</th>
        <th>Telephone</th>
        <th>Actions</th>
    </tr>
        <tr>
                <td><?= htmlspecialchars($user->getId()) ?></td>
                <td><?= htmlspecialchars($user->getNom()) ?></td>
                <td><?= htmlspecialchars($user->getPrenom()) ?></td>
                <td><?= htmlspecialchars($user->getEmail()) ?></td>
                <td><?= htmlspecialchars($user->getTelephone()) ?></td>
                <td>
                    <a href="index.php?page=edit&id=<?= $user->getId() ?>"> Modifier</a>
                    <a href="index.php?page=delete&id=<?= $user->getId() ?>"> Supprimer</a>
                </td>
        </tr>
    </table>
    <a href="index.php">Retourner a Home</a>
</body>
</html>