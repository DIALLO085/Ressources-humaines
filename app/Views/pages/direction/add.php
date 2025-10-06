<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Direction</title>
</head>
<body>
    <h1>Ajouter une nouvelle Direction</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('direction/store') ?>" method="post">
        <label for="name">Nom:</label>
        <input type="text" name="name" id="name" value="<?= set_value('name') ?>"><br><br>

        <button type="submit">Ajouter</button>
    </form>

    <a href="<?= site_url('direction') ?>">Retour à la liste</a>
</body>
</html>
