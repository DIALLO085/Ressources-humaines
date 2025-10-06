<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4">
    <h2>Liste des congés</h2>
    <div class="d-flex justify-content-end mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    Ajouter
  </button>
</div>
  <table id="tableConge" class="table table-striped table-responsive">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>employe_id</th>
                <th>type_conge_id</th>
                <th>Libelle</th>
                <th>Date début</th>
                <th>Date fin</th>
              
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($conges)): ?>
                <?php foreach ($conges as $conge): ?>
                    <tr>
                        <td><?= esc($conge['id']) ?></td>
                        <td><?= esc($conge['employe_id']) ?></td>
                        <td><?= esc($conge['type_conge_id']) ?></td>
                        <td><?= esc($conge['date_debut']) ?></td>
                        <td><?= esc($conge['date_fin']) ?></td>
                        <td><?= esc($conge['libelle']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->include("pages/conge/addModal"); ?>
<?= $this->endSection(); ?>
