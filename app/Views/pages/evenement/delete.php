<td>
    <a href="<?= site_url('evenement/edit/'.$ev['id']) ?>">Modifier</a> |
    <a href="<?= site_url('evenement/delete/'.$ev['id']) ?>" 
       onclick="return confirm('Voulez-vous vraiment supprimer cet événement ?');">
       Supprimer
    </a>
</td>
