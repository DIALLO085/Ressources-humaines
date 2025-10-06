<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4">
    <h2 class="mb-4">Liste des absences</h2>
     <div class="d-flex justify-content-end mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    Ajouter
  </button>
</div>
   <table id="tableAbsence" class="table table-striped table-responsive">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>employe_id</th>
                <th>Date debut</th>
                <th>date fin</th>
                <th>rapports</th>
               
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($absences)): ?>
                <?php foreach ($absences as $abs): ?>
                    <tr>
                        <td><?= esc($abs['id']) ?></td>
                        <td><?= esc($abs['employe_id']) ?></td>
                        <td><?= esc($abs['date_debut']) ?></td>
                          <td><?= esc($abs['date_fin']) ?></td>
                          <td><?= esc($abs['rapports']) ?></td>
                      <td><a href="<?= site_url('absence/edit/'.$abs['id']) ?>">Modifier</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->include("pages/absences/addModal"); ?>
<?= $this->endSection(); ?>
