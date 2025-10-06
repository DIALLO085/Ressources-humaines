<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Pièce Justificative</title>
</head>
<body>
    <h1>Ajouter une Pièce Justificative</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('piecejustificative/store') ?>" method="post">
        <label for="libelle">libelle:</label>
        <input type="text" name="libelle" id="libelle" value="<?= set_value('libelle') ?>"><br><br>

        <label for="description">Description:</label>
        <textarea name="description" id="description"><?= set_value('description') ?></textarea><br><br>

        <label for="date_upload">Date d'Upload:</label>
        <input type="date" name="date_debut" id="date_upload" value="<?= set_value('date_debut') ?>"><br><br>

        <label for="absence_id">absence:</label>
        <input type="number" name="absence_id" id="absence_id" value="<?= set_value('absence_id') ?>"><br><br>

        <button type="submit">Ajouter</button>
    </form>

    <a href="<?= site_url('piecejustificative') ?>">Retour à la liste</a>
</body>
</html>
