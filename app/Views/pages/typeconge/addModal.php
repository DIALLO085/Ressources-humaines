<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Création d'un Type Congé</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <form action=" <?= route_to("type_conges.store"); ?>" method="post">
          <div class="form-row">
            <label for="libelle">Libelle :</label>
            <input type="text" id="libelle" name="libelle" placeholder="Enter libelle" required>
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