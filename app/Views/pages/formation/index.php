<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4">
    <h2>Liste des formations</h2>
     <div class="d-flex justify-content-end mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    Ajouter
  </button>
</div>
   <table id="tableFormation" class="table table-striped table-responsive">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>libelle </th>
                <th>statuts</th>
                 <th>Action </th>
                 <th></th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($formations)): ?>
                <?php foreach ($formations as $formation): ?>
                    <tr>
                        <td><?= esc($formation['id']) ?></td>
                        <td><?= esc($formation['libelle']) ?></td>
                        <td><?= esc($formation['statuts']) ?></td>
                        <th></th>
                        <td><a href="<?= site_url('formation/edit/'.$formation['id']) ?>">Modifier</a></td>
                        <td><a href="<?= site_url('formation/show/'.$formation['id']) ?>">afficher</a></td>
                        <td><a href="<?= site_url('formation/delete/'.$formation['id']) ?>">supprimer</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->include("pages/formation/addModal"); ?>
<?= $this->endSection(); ?>

