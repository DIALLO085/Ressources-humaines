<!DOCTYPE html>
<html>
<head>
    <title>Liste des Types de Congé</title>
</head>
<body>
    <h1>Liste des Types de Congé</h1>

    <a href="<?= site_url('typeconge/create') ?>">Ajouter un Type de Congé</a><br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>libelle</th>
        </tr>

        <?php if (!empty($typeconges) && is_array($typeconges)): ?>
            <?php foreach ($typeconges as $tc): ?>
                <tr>
                    <td><?= $tc['id'] ?></td>
                    <td><?= $tc['libelle'] ?></td>
                    <td>
                        <a href="<?= site_url('typeconge/edit/'.$tc['id']) ?>">Modifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">Aucun type de congé trouvé.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
