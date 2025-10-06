<!DOCTYPE html>
<html>
<head>
    <title>Liste des Événements</title>
</head>
<body>
    <h1>Liste des Événements</h1>

    <a href="<?= site_url('evenement/create') ?>">Ajouter un Événement</a><br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Description</th>
            <th>Date Début</th>
            <th>Date Fin</th>
            <th>Type d'Événement</th>
            <th>Action</th>
        </tr>

        <?php if (!empty($evenements) && is_array($evenements)): ?>
            <?php foreach ($evenements as $ev): ?>
                <tr>
                    <td><?= $ev['id'] ?></td>
                    <td><?= $ev['titre'] ?></td>
                    <td><?= $ev['description'] ?></td>
                    <td><?= $ev['date_debut'] ?></td>
                    <td><?= $ev['date_fin'] ?></td>
                    <td><?= $ev['typeevenement_id'] ?></td>
                    <td>
                        <a href="<?= site_url('evenement/edit/'.$ev['id']) ?>">Modifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Aucun événement trouvé.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
