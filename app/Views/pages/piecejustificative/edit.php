<!DOCTYPE html>
<html>
<head>
    <title>Modifier Pièce Justificative</title>
</head>
<body>
    <h1>Modifier une Pièce Justificative</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('piecejustificative/update/'.$piece['id']) ?>" method="post">
        <label for="nom">Nom:</label>
        <input type="text" name="nom" id="nom" value="<?= set_value('nom', $piece['nom']) ?>"><br><br>

        <label for="description">Description:</label>
        <textarea name="description" id="description"><?= set_value('description', $piece['description']) ?></textarea><br><br>

        <label for="date_upload">Date d'Upload:</label>
        <input type="date" name="date_upload" id="date_debut" value="<?= set_value('date_debut', $piece['date_debut']) ?>"><br><br>

        <label for="absence_id">absence:</label>
        <input type="number" name="absence_id" id="absence_id" value="<?= set_value('absence_id', $piece['absence_id']) ?>"><br><br>

        <button type="submit">Modifier</button>
    </form>

    <a href="<?= site_url('piecejustificative') ?>">Retour à la liste</a>
</body>
</html>
