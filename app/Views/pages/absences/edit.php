<h2>Modifier une Absence</h2>

<form action="<?= site_url('absence/update/'.$absence['id']) ?>" method="post">
    <label>Employé :</label>
    <input type="text" name="employe_id" value="<?= $absence['employe_id'] ?>" required><br><br>

    <label>Date :</label>
    <input type="date" name="date_debut" value="<?= $absence['date_debut'] ?>" required><br><br>

    <label>Date :</label>
     <input type="date" name="date_fin" value="<?= $absence['date_fin'] ?>" required><br><br>

    <label>rapports :</label>
    <select name="rapports">
        <option value="1" <?= $absence['rapports'] ? 'selected' : '' ?>>Oui</option>
        <option value="0" <?= !$absence['apports'] ? 'selected' : '' ?>>Non</option>
    </select><br><br>

    <button type="submit">Enregistrer</button>
</form>
