<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Formation</title>
</head>
<body>
    <h1>Ajouter une Formation</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('formation/store') ?>" method="post">
        <label for="intitule">libelle:</label>
        <input type="text" name="intitule" id="intitule" value="<?= set_value('intitule') ?>"><br><br>

        <label for="description">statuts:</label>
        <textarea name="description" id="description"><?= set_value('description') ?></textarea><br><br>

        <button type="submit">Ajouter</button>
    </form>

    <a href="<?= site_url('formation') ?>">Retour à la liste</a>
</body>
</html>
