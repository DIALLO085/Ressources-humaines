<!DOCTYPE html>
<html>
<head>
    <title>Liste des Directions</title>
</head>
<body>
    <h1>Liste des Directions</h1>

    <a href="<?= site_url('direction/create') ?>">Ajouter une Direction</a><br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Action</th>
        </tr>

        <?php if (!empty($directions) && is_array($directions)): ?>
            <?php foreach ($directions as $direction): ?>
                <tr>
                    <td><?= $direction['id'] ?></td>
                    <td><?= $direction['name'] ?></td>
                    <td><?= $direction['description'] ?></td>
                    <td>
                        <a href="<?= site_url('direction/edit/'.$direction['id']) ?>">Modifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">Aucune direction trouvée.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
