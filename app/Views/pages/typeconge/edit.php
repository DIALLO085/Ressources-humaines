<!DOCTYPE html>
<html>
<head>
    <title>Modifier Type de Congé</title>
</head>
<body>
    <h1>Modifier un Type de Congé</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('typeconge/update/'.$typeconge['id']) ?>" method="post">
        <label for="libelle">libelle:</label>
        <input type="text" name="libelle" id="libelle" value="<?= set_value('libelle', $typeconge['libelle']) ?>"><br><br>

        <button type="submit">Modifier</button>
    </form>

    <a href="<?= site_url('typeconge') ?>">Retour à la liste</a>
</body>
</html>
