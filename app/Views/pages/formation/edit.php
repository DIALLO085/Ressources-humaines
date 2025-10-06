<!DOCTYPE html>
<html>
<head>
    <title>Modifier Formation</title>
</head>
<body>
    <h1>Modifier une Formation</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('formation/update/'.$formation['id']) ?>" method="post">
        <label for="intitule">libelle:</label>
        <input type="text" name="intitule" id="intitule" value="<?= set_value('intitule', $formation['intitule']) ?>"><br><br>

        <label for="description">statuts:</label>
        <textarea name="description" id="description"><?= set_value('description', $formation['description']) ?></textarea><br><br>

        <button type="submit">Modifier</button>
    </form>

    <a href="<?= site_url('formation') ?>">Retour à la liste</a>
</body>
</html>
