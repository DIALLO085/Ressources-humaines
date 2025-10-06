<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un Profil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2>Ajouter un Profil</h2>

  <?php if(session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
      <?php foreach(session()->getFlashdata('errors') as $error): ?>
        <p><?= esc($error) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form action="<?= site_url('profil/storeProfil') ?>" method="post">
    <div class="mb-3">
      <label for="nom" class="form-label">Nom du profil</label>
      <input type="text" name="nom" id="nom" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea name="description" id="description" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="<?= site_url('profil') ?>" class="btn btn-secondary">Annuler</a>
  </form>
</div>
</body>
</html>
