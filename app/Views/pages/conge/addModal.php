
<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">creation de type de conge</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
      <form action=" <?= route_to("conges.store"); ?>" method="post">
             <div class="card-body">
               <div class="row">
               <div class="col-6">
        <label for="libelle">libelle </label>
        <input type="text" id="libelle" name="libelle"  class ="form-control" required>
</div>
      <div class="col-6">
        <label for="date_debut">date_debut</label>
        <input type="date" id="date_debut" name="date_debut"  class ="form-control" required>
</div>
<div class="col-6">
        <label for="date_fin">date_fin</label>
        <input type="date" id="date_fin" name="date_fin"  class ="form-control" required>
       
</div>
  <div class="col-6">
      <label for="type_conge">type_conge </label>
           <select class="form-select" id="type_conge_id" name="type_conge_id" required>
              <option value="">--Choisir--</option>
               <?php foreach($type_conges as $tc): ?>
                  <option value="<?=$tc['id']; ?>">
                <?= $tc['libelle']; ?>
                    </option> 
                  <?php endforeach;?>
                  </select>
    </div>
      <div class="col-6">
      <label for="employe">employe </label>
           <select class="form-select" id="employe_id" name="employe_id" required>
              <option value="">--Choisir--</option>
               <?php foreach($employes as $emp): ?>
                  <option value="<?=$emp['id']; ?>">
                <?= $emp['nom']; ?>
                    </option> 
                  <?php endforeach;?>
                  </select>
    </div>

      <!-- Modal footer -->
      <div class="modal-footer">
          <button type="submit" class="btn btn-success">
  Enregistrer
</button>
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
</form>
    </div>
  </div>
</div>