<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Absences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Liste des Absences</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Employé</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Type</th>
                <th>rapports</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($absences as $absence): ?>
            <tr>
                <td><?= $absence['id'] ?></td>
                <td><?= $absence['employe_id'] ?></td>
                <td><?= $absence['date_debut'] ?></td>
                <td><?= $absence['date_fin'] ?></td>
                <td><?= $absence['type'] ?></td>
                <td><?= $absence['rapports'] ? 'Oui' : 'Non' ?></td>
                <td>
                    <!-- Bouton Modifier -->
                    <a href="<?= site_url('absence/edit/'.$absence['id']) ?>" class="btn btn-primary btn-sm">
                        Modifier
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
