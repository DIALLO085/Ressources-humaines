<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Type d'Événement</title>
</head>
<body>
    <h1>Ajouter un Type d'Événement</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('typeevenement/store') ?>" method="post">
        <label for="libelle">libelle:</label>
        <input type="text" name="libelle" id="libelle" value="<?= set_value('libelle') ?>"><br><br>

        <button type="submit">Ajouter</button>
    </form>

    <a href="<?= site_url('typeevenement') ?>">Retour à la liste</a>
</body>
</html>
