<!DOCTYPE html>
<html>
<head>
    <title>Liste des profils</title>
</head>
<body>
    <h1>Liste des profils</h1>

    <a href="<?= site_url('profil/create') ?>">Ajouter un profil</a><br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>libelle</th>
        </tr>

        <?php if (!empty($profils) && is_array($$profils)): ?>
            <?php foreach ($$profils as $tc): ?>
                <tr>
                    <td><?= $tc['id'] ?></td>
                    <td><?= $tc['libelle'] ?></td>
                    <td>
                        <a href="<?= site_url('profil/edit/'.$tc['id']) ?>">Modifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">Aucun profil trouvé.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>