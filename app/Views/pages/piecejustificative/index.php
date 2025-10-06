<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4">
    <h1 class="mb-4">Liste des Pièces Justificatives</h1>

    <table class="table table-striped table-bordered">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>ficher</th>
            <th>action</th>
            
        </tr>

        <?php if (!empty($pieces) && is_array($pieces)): ?>
            <?php foreach ($pieces as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= $p['nom'] ?></td>
                    <td><?= $p['description'] ?></td>
                    <td><?= $p['date_debut'] ?></td>
                    <td><?= $p['absence_id'] ?></td>
                    <td>
                       
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">Aucune pièce justificative trouvée.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>
<?= $this->endSection(); ?>
