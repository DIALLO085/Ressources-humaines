<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4">
    <h2>Liste des employés</h2>
    <div class="d-flex justify-content-end mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    Ajouter
  </button>
</div>
      
        <table id="tableEmploye" class="table table-striped table-responsive">
        <thead class="table-dark">
                  <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                 <th>Email</th>
                 <th>Adresse</th>
                 <th>Téléphone</th>
                 <th>Poste</th>
                 <th>Date_embauche</th>
                 <th>Date_naissance</th>
                  <th>Direction</th>
                   <th>Grade</th>
                   <th>Profil</th>
                   <th>Action</th>
             
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($employes)): ?>
                <?php foreach ($employes as $emp): ?>
                    <tr>
                        <td><?= esc($emp['id']) ?></td>
                        <td><?= esc($emp['nom']) ?></td>
                        <td><?= esc($emp['prenom']) ?></td>
                        <td><?= esc($emp['email']) ?></td>
                        <td><?= esc($emp['adresse']) ?></td>
                        <td><?= esc($emp['telephone']) ?></td>
                        <td><?= esc($emp['poste']) ?></td>
                        <td><?= esc($emp['date_embauche']) ?></td>
                        <td><?= esc($emp['date_naissance']) ?></td>
                        <td><?= esc($emp['direction_id']) ?></td>
                        <td><?= esc($emp['grade_id']) ?></td>
                        <td><?= esc($emp['profil_id']) ?></td>                
                    </tr>
                <?php endforeach; ?> 
            <?php endif; ?>
        </tbody>
    </table>
    </div>
</div> 
<?= $this->include("pages/employe/addModal"); ?>
<?= $this->endSection(); ?>
