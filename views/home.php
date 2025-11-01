<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
</head>
<body>
    <h1>LISTE DES CONTACTS</h1>
    <a href="index.php?page=add">Ajouter un contact</a>
    <table border="1" cellpadding="5" width="100%">
    
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prenom</th>
        <th>Email</th>
        <th>Telephone</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($contacts as $contact): ?>
        <tr>
                <td><?= htmlspecialchars($contact->getId()) ?></td>
                <td><?= htmlspecialchars($contact->getNom()) ?></td>
                <td><?= htmlspecialchars($contact->getPrenom()) ?></td>
                <td><?= htmlspecialchars($contact->getEmail()) ?></td>
                <td><?= htmlspecialchars($contact->getTelephone()) ?></td>
                <td>
                    <a href="index.php?page=view&id=<?= $contact->getId() ?>">Voir</a>
                    <a href="index.php?page=edit&id=<?= $contact->getId() ?>"> Modifier</a>
                    <a href="index.php?page=delete&id=<?= $contact->getId() ?>"> Supprimer</a>
                </td>
        </tr>
        
    <?php endforeach; ?>
    </table>

</body>
</html>