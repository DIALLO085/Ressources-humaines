<!DOCTYPE html>
<html>
<head>
    <title>Modifier Événement</title>
</head>
<body>
    <h1>Modifier un Événement</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('evenement/update/'.$evenement['id']) ?>" method="post">
        <label for="titre">Titre:</label>
        <input type="text" name="titre" id="titre" value="<?= set_value('titre', $evenement['titre']) ?>"><br><br>

        <label for="description">Description:</label>
        <textarea name="description" id="description"><?= set_value('description', $evenement['description']) ?></textarea><br><br>

        <label for="date_debut">Date Début:</label>
        <input type="date" name="date_debut" id="date_debut" value="<?= set_value('date_debut', $evenement['date_debut']) ?>"><br><br>

        <label for="date_fin">Date Fin:</label>
        <input type="date" name="date_fin" id="date_fin" value="<?= set_value('date_fin', $evenement['date_fin']) ?>"><br><br>

        <label for="typeevenement_id">Type d'Événement:</label>
        <input type="number" name="typeevenement_id" id="typeevenement_id" value="<?= set_value('typeevenement_id', $evenement['typeevenement_id']) ?>"><br><br>

        <button type="submit">Modifier</button>
    </form>

    <a href="<?= site_url('evenement') ?>">Retour à la liste</a>
</body>
</html>
