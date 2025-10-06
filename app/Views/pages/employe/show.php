<!DOCTYPE html>
<html>
<head>
    <title>Liste des Employés</title>
</head>
<body>
    <h1>Liste des Employés</h1>

    <a href="<?= site_url('employe/create') ?>">Ajouter un Employé</a><br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Direction</th>
            <th>Grade</th>
            <th>Actions</th>
        </tr>

        <?php if (!empty($employes)): ?>
            <?php foreach ($employes as $emp): ?>
                <tr>
                    <td><?= $emp['id'] ?></td>
                    <td><?= $emp['nom'] ?></td>
                    <td><?= $emp['prenom'] ?></td>
                    <td><?= $emp['email'] ?></td>
                    <td><?= $emp['direction_id'] ?></td>
                    <td><?= $emp['grade'] ?></td>
                    <td>
                        <a href="<?= site_url('employe/edit/'.$emp['id']) ?>">Modifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Aucun employé trouvé.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
