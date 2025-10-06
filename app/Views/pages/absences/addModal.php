
<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">creation d'absence </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
        <div class="card-body">
          <form action=" <?= route_to("absences.store"); ?>" method="post">
           <div class="row">
           <div class="col-6">
        <label for="date_debut">date debut </label>
        <input type="date" id="date_debut" name="date_debut"  placeholder="Enter date_debut">


</div>
       <div class="row">
           <div class="col-6">
        <label for="date_fin">date fin </label>
        <input type="date" id="date_fin" name="date_fin"  placeholder="Enter date_fin">



</div>
   <div class="row">
           <div class="col-6">
       <label for="rapport">rapport </label>
        <input type="text" id="rapport" name="rapport"  placeholder="Enter rapport">
         "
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