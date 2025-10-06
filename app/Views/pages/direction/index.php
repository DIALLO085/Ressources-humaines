<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4">
    <h1>Liste des Directions</h1>
  <div class="d-flex justify-content-end mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    Ajouter
  </button>
</div>
        <table id="tableDirection" class="table table-striped table-responsive">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Action</th>
        </tr>
          </thead>
        <?php foreach($directions as $direction): ?>
        <tr>
            <td><?= $direction['id'] ?></td>
            <td><?= $direction['nom'] ?></td>
            <td><a href="<?= site_url('direction/edit/'.$direction['id']) ?>">Modifier</a></td>
        </tr>
        <?php endforeach; ?>
         
    </table>
</div>
 <?= $this->include("pages/direction/addModal"); ?>
    <?= $this->endSection(); ?>


