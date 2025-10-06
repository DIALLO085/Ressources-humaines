<td>
    <a href="<?= site_url('formation/edit/'.$f['id']) ?>">Modifier</a> |
    <a href="<?= site_url('formation/delete/'.$f['id']) ?>" 
       onclick="return confirm('Voulez-vous vraiment supprimer cette formation ?');">
       Supprimer
    </a>
</td>
