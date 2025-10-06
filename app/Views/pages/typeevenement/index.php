<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4">
    <h1>Liste des Types d'Événement</h1>
  <div class="d-flex justify-content-end mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    Ajouter
  </button>
</div>

   <table id="tableTypeevenement" class="table table-striped table-responsive">
        <thead>
        <tr>
            <th>ID</th>
            <th>Libelle du type d'evenement</th>
            <th>Action</th>
        </tr>
</thead>
        <?php if (!empty($typeevenements) && is_array($typeevenements)): ?>
            <?php foreach ($typeevenements as $te): ?>
                <tr>
                    <td><?= $te['id'] ?></td>
                    <td><?= $te['libelle'] ?></td>
                    <td>
                        <a href="<?= site_url('typeevenement/edit/'.$te['id']) ?>">Modifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>
<?= $this->include("pages/typeevenement/addModal"); ?>
<?= $this->endSection(); ?>
