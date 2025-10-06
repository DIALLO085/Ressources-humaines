<!-- The Modal -->
<div class="modal" id="myModal">
        <div class="modal-dialog modal-lg">
                <div class="modal-content">

                        <!-- Modal Header -->
                        <div class="modal-header">
                                <h4 class="modal-title">Création d'un employé</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <!-- Modal body -->
                        <div class="modal-body">
                                <form action=" <?= route_to("employes.store"); ?>" method="post" >

                                        <div class="card-body">
                                                <div class="row">
                                                        <div class="col-6">
                                                                <label for="nom">Nom </label>
                                                                <input type="text" id="nom" name="nom" class="form-control" required>
                                                        </div>
                                                        <div class="col-6">
                                                                <label for="prenom">Prénom </label>
                                                                <input type="text" id="prenom" name="prenom" class="form-control" required>
                                                        </div>
                                                        <div class="col-6">
                                                                <label for="date_naissance">Date de naissance </label>
                                                                <input type="date" id="date_naissance" name="date_naissance" class="form-control" required>
                                                        </div>
                                                        <div class="col-6">
                                                                <label for="email">Email </label>
                                                                <input type="email" id="email" name="email" class="form-control" required>
                                                        </div>
                                                        <div class="col-6">
                                                                <label for="telephone">Téléphone </label>
                                                                <input type="text" id="telephone" name="telephone" class="form-control" required>
                                                        </div>
                                                        <div class="col-6">
                                                                <label for="poste">Poste </label>
                                                                <input type="text" id="poste" name="poste" class="form-control" required>
                                                        </div>
                                                        <div class="col-6">
                                                                <label for="adresse">Adresse </label>
                                                                <input type="text" id="adresse" name="adresse" class="form-control" required>
                                                        </div>
                                                        <div class="col-6">
                                                                <label for="date_embauche">Date d'embauche </label>
                                                                <input type="date" id="date_embauche" name="date_embauche" class="form-control" required>
                                                        </div>
                                                       

                                                        <div class="col-6">
                                                                  <label for="direction">Direction </label>
                                                                  <select class="form-select" id="direction_id" name="direction_id" required>
                                                                        <option value="">--Choisir--</option>
                                                                        <?php foreach($directions as $direction): ?>
                                                                  <option value="<?=$direction['id']; ?>">
                                                                        <?= $direction['nom']; ?>
                                                                  </option> 
                                                                  <?php endforeach;?>
                                                                  </select>
                                                        </div>

                                                        <div class="col-6">
                                                                <label for="profil">Profil </label> 
                                                            <select class="form-select" id="profil_id" name="profil_id" required>
                                                                <option value="">--Choisir--</option>
                                                                <?php foreach($profils as $profil): ?>
                                                                  <option value="<?=$profil['id']; ?>">
                                                                        <?= $profil['libelle']; ?>
                                                                  </option> 
                                                                  <?php endforeach;?>
                                                                  </select>
                                                        </div>

                                                        <div class="col-6">
                                                                 <label for="grade">Grade </label> 
                                                            <select class="form-select" id="grade_id" name="grade_id" required>
                                                                <option value="">--Choisir--</option>
                                                                  <?php foreach($grades as $grade): ?>
                                                                  <option value="<?=$grade['id']; ?>">
                                                                        <?= $grade['libelle']; ?>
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
                                                        </div>
                                                </div>
                                        </div>

                                </form>
                        </div>

                </div>
        </div>
</div> 