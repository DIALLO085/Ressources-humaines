<!DOCTYPE html>
<html>
<head>
    <title>Liste des Types d'Événement</title>
</head>
<body>
    <h1>Liste des Types d'Événement</h1>

    <a href="<?= site_url('typeevenement/create') ?>">Ajouter un Type d'Événement</a><br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>libelle</th>
          
        </tr>

        <?php if (!empty($typeevenements) && is_array($typeevenements)): ?>
            <?php foreach ($typeevenements as $te): ?>
                <tr>
                    <td><?= $te['id'] ?></td>
                    <td><?= $te['libelle'] ?></td>
                    <td>
                        <a href="<?= site_url('typeevenement/edit/'.$te['id']) ?>">Modifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">Aucun type d'événement trouvé.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
