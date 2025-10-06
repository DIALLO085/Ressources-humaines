<td>
    <a href="<?= site_url('employe/edit/'.$emp['id']) ?>">Modifier</a> |
    <a href="<?= site_url('employe/delete/'.$emp['id']) ?>" 
       onclick="return confirm('Voulez-vous vraiment supprimer cet employé ?');">
       Supprimer
    </a>
</td>
