<h2>Ajouter un Congé</h2>

<form action="<?= site_url('conge/store') ?>" method="post">
    <label>Employé :</label>
    <input type="text" name="employe_id" required><br><br>

    <label>Type de congé :</label>
    <input type="text" name="typeconge_id" required><br><br>

    <label>Date début :</label>
    <input type="date" name="date_debut" required><br><br>

    <label>Date fin :</label>
    <input type="date" name="date_fin" required><br><br>

    <button type="submit">Ajouter</button>
</form>
