<!DOCTYPE html>
<html>
<head>
    <title>Modifier profil</title>
</head>
<body>
    <h1>Modifier un profil</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('profil/update/'.$profil['id']) ?>" method="post">
        <label for="libelle">libelle:</label>
        <input type="text" name="libelle" id="libelle" value="<?= set_value('libelle', $profil['libelle']) ?>"><br><br>

        <button type="submit">Modifier</button>
    </form>

    <a href="<?= site_url('profil') ?>">Retour le profil</a>
</body>
</html>