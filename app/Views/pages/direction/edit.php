<!DOCTYPE html>
<html>
<head>
    <title>Modifier Direction</title>
</head>
<body>
    <h1>Modifier la Direction</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('direction/update/'.$direction['id']) ?>" method="post">
        <label for="name">Nom:</label>
        <input type="text" name="name" id="name" value="<?= set_value('name', $direction['name']) ?>"><br><br>

        <label for="description">Description:</label>
        <textarea name="description" id="description"><?= set_value('description', $direction['description']) ?></textarea><br><br>

        <button type="submit">Modifier</button>
    </form>

    <a href="<?= site_url('direction') ?>">Retour à la liste</a>
</body>
</html>
