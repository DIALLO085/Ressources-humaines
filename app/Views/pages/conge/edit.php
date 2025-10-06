<?php $errors = session()->getFlashdata('errors'); ?>

<div class="container mt-4">
    <h2>✏ Modifier le congé</h2>

    <form action="<?= site_url('conges/update/'.$conge['id']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="employe_id" class="form-label">Employé</label>
            <select name="employe_id" class="form-select" required>
                <?php foreach($employes as $employe): ?>
                    <option value="<?= $employe['id'] ?>" <?= $employe['id'] == old('employe_id', $conge['employe_id']) ? 'selected' : '' ?>>
                        <?= esc($employe['nom'].' '.$employe['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if(isset($errors['employe_id'])): ?>
                <small class="text-danger"><?= $errors['employe_id'] ?></small>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="typeconge_id" class="form-label">Type de congé</label>
            <select name="typeconge_id" class="form-select" required>
                <?php foreach($types as $type): ?>
                    <option value="<?= $type['id'] ?>" <?= $type['id'] == old('typeconge_id', $conge['typeconge_id']) ? 'selected' : '' ?>>
                        <?= esc($type['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if(isset($errors['typeconge_id'])): ?>
                <small class="text-danger"><?= $errors['typeconge_id'] ?></small>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="date_debut" class="form-label">Date début</label>
            <input type="date" name="date_debut" class="form-control" value="<?= old('date_debut', $conge['date_debut']) ?>" required>
            <?php if(isset($errors['date_debut'])): ?>
                <small class="text-danger"><?= $errors['date_debut'] ?></small>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="date_fin" class="form-label">Date fin</label>
            <input type="date" name="date_fin" class="form-control" value="<?= old('date_fin', $conge['date_fin']) ?>" required>
            <?php if(isset($errors['date_fin'])): ?>
                <small class="text-danger"><?= $errors['date_fin'] ?></small>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-success">💾 Enregistrer</button>
        <a href="<?= site_url('conges') ?>" class="btn btn-secondary">↩ Retour</a>
    </form>
</div>


</form>
