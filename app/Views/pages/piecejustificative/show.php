<!DOCTYPE html>
<html>
<head>
    <title>Liste des Pièces Justificatives</title>
</head>
<body>
    <h1>Liste des Pièces Justificatives</h1>

    <a href="<?= site_url('piecejustificative/create') ?>">Ajouter une Pièce Justificative</a><br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Date Upload</th>
            <th>Employé</th>
            <th>Action</th>
        </tr>

        <?php if (!empty($pieces) && is_array($pieces)): ?>
            <?php foreach ($pieces as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= $p['nom'] ?></td>
                    <td><?= $p['description'] ?></td>
                    <td><?= $p['date_debut'] ?></td>
                    <td><?= $p['absence_id'] ?></td>
                    <td>
                        <a href="<?= site_url('piecejustificative/edit/'.$p['id']) ?>">Modifier</a> |
                        <a href="<?= site_url('piecejustificative/delete/'.$p['id']) ?>" 
                           onclick="return confirm('Voulez-vous vraiment supprimer cette pièce justificative ?');">
                           Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">Aucune pièce justificative trouvée.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
