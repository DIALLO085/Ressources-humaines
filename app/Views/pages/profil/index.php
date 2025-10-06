<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4">
  <h2>Liste des Profils</h2>
 <div class="d-flex justify-content-end mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    Ajouter
  </button>
 </div>
  
    <table id="tableProfil" class="table table-striped table-responsive">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if(!empty($profils)&& is_array($profils)): ?>
        <?php foreach($profils as $profil): ?>
          <tr>
            <td><?= $profil['id'];?></td>
            <td><?= $profil['libelle'];?></td>
             <td><a href="<?= site_url('profil/edit/'.$profil['id']) ?>">Modifier</a></td>
             <td><a href="<?= site_url('profil/show/'.$profil['id']) ?>">afficher</a></td>
             <td><a href="<?= site_url('profil/delete/'.$profil['id']) ?>">supprime</a></td>
          </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
  </table>
</div>
<?= $this->include("pages/profil/addModal"); ?>
<?= $this->endSection(); ?>