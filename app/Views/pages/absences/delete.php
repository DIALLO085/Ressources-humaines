<td>
    <a href="<?= site_url('absence/edit/'.$a['id']) ?>">Modifier</a> |
    <a href="<?= site_url('absence/delete/'.$a['id']) ?>" 
       onclick="return confirm('Voulez-vous vraiment supprimer cette absence ?');">
       Supprimer
    </a>
</td>
