<h2>Ajouter une Absence</h2>

<form action="<?= site_url('absence/store') ?>" method="post">
    <label>Employé :</label>
    <input type="text" name="employe_id" required><br><br>

    <label>Date debut :</label>
    <input type="date" name="date_debut" required><br><br>
     <label>Date fin :</label>
    <input type="date" name="date_fin" required><br><br>

    <label>rapports :</label>
    <select name="rapports">
        <option value="1">Oui</option>
        <option value="0">Non</option>
    </select><br><br>

    <button type="submit">Ajouter</button>
</form>
