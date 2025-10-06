<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4"></div>
   
    <h1 class="mb-4">Liste des Types de Congé</h1>
<div class="d-flex justify-content-end mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    Ajouter
  </button>
</div>
       <table id="tableTypeconge" class="table table-striped table-responsive">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nom du type conge</th>
            <th>Action</th>
        </tr>
</thead>
        <?php if (!empty($typeconges) && is_array($typeconges)): ?>
            <?php foreach ($typeconges as $tc): ?>
                <tr>
                    <td><?= $tc['id'] ?></td>
                    <td><?= $tc['libelle'] ?></td>
                    <td>
                        <a href="<?= site_url('typeconge/edit/'.$tc['id']) ?>">Modifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>
 <?= $this->include("pages/typeconge/addModal"); ?>
<?= $this->endSection(); ?>
 

 