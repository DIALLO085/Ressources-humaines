<!DOCTYPE html>
<html>
<head>
    <title>Liste des Formations</title>
</head>
<body>
    <h1>Liste des Formations</h1>

    <a href="<?= site_url('formation/create') ?>">Ajouter une Formation</a><br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>libelle</th>
            <th>statuts</th>
        </tr>

        <?php if (!empty($formations) && is_array($formations)): ?>
            <?php foreach ($formations as $formation): ?>
                <tr>
                    <td><?= $formation['id'] ?></td>
                    <td><?= $formation['libelle'] ?></td>
                    <td><?= $formation['statuts'] ?></td>
                        <a href="<?= site_url('formation/edit/'.$formation['id']) ?>">Modifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">Aucune formation trouvée.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
