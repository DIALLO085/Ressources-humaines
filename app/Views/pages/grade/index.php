<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4">
    <h1 class="mb-4">Liste des grades</h1>
<div class="d-flex justify-content-end mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    Ajouter
  </button>
</div>
 
      <table id="tableGrades" class="table table-striped table-responsive">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>action</th>
            
        </tr>
</thead>
        <?php if (!empty($grades) && is_array($grades)): ?>
            <?php foreach ($grades as $g): ?>
                <tr>
                    <td><?= $g['id'] ?></td>
                    <td><?= $g['libelle'] ?></td>
                       
                    <td> <a href="<?= site_url('grade/edit/'.$g['id']) ?>">Modifier</a></td>
                              <a href="<?= base_url('grade/show/'.$g['id']); ?>"class="btn-info btn-sm">afficher</a>
                                  <a href="<?= base_url('grade/delete/'.$g['id']); ?>"class="btn-info btn-sm"
                                  onclick="return confirm('voulez-vous supprimer?');">supprimer</a>
                       
                </tr>
            <?php endforeach; ?> 
        <?php endif; ?>
    </table>
</div>
 <?= $this->include("pages/grade/addModal"); ?>
<?= $this->endSection(); ?>