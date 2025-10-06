<h2>Détails du Congé</h2>

<p><strong>ID :</strong> <?= $conge['id'] ?></p>
<p><strong>Employé :</strong> <?= $conge['employe_id'] ?></p>
<p><strong>Type de congé :</strong> <?= $conge['typeconge_id'] ?></p>
<p><strong>Date début :</strong> <?= $conge['date_debut'] ?></p>
<p><strong>Date fin :</strong> <?= $conge['date_fin'] ?></p>

<a href="<?= site_url('conge') ?>">⬅ Retour à la liste</a>
