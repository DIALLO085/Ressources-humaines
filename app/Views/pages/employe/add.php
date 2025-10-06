<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Employé</title>
</head>
<body>
    <h1>Ajouter un Employé</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('employe/store') ?>" method="post">
        <label for="nom">Nom:</label>
        <input type="text" name="nom" id="nom" value="<?= set_value('nom') ?>"><br><br>

        <label for="prenom">Prénom:</label>
        <input type="text" name="prenom" id="prenom" value="<?= set_value('prenom') ?>"><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?= set_value('email') ?>"><br><br>

        <label for="direction_id">Direction (ID):</label>
        <input type="number" name="direction_id" id="direction_id" value="<?= set_value('direction_id') ?>"><br><br>

        <label for="grade">Grade:</label>
        <input type="text" name="grade" id="grade" value="<?= set_value('grade') ?>"><br><br>

        <button type="submit">Ajouter</button>
    </form>

    <a href="<?= site_url('employe') ?>">Retour à la liste</a>
</body>
</html>
