
<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">création d'une formation</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
       <form action=" <?= route_to("formations.store"); ?>" method="post">
            
           <div class="card-body">
              <div class="row">
             <div class="col-6">
        <label for="libelle">libelle</label>
        <input type="text" id="nom" name="libelle"  placeholder="Enter libelle" required>
</div>
      <div class="col-6">
        <label for="statuts">statuts</label>
        <input type="text" id="statuts" name="statuts"  placeholder="Enter statuts" required>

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