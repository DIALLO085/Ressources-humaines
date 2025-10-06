      <div class="sidebar">
        <h4 class="text-center text-white">LOGO</h4>
        <a href="<?= url_to("/") ?>">🏠 Tableau de bord</a>
        <a href="<?= route_to("profils.index") ?>">🏠 Profils</a>
        <a href="<?= route_to("employes.index") ?>">👨‍💼 Employés</a>
        <a href="<?= route_to("formations.index") ?>">📚 Formations</a>
        <a href="<?= route_to("conges.index")  ?>">📅 Congés</a>
         <a href="<?= route_to("absences.index")  ?>">Absences</a> 
     
       
        <button class="btn btn-toggle align-items-center rounded collapsed" data-bs-toggle="collapse" data-bs-target="#home-collapse" aria-expanded="true">
          ⚙ Paramètres
        </button>
        <div class="collapse show" id="home-collapse">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
            <li><a href="#" class="link-dark rounded">Roles</a></li>
            <li><a href="#" class="link-dark rounded">Permissions</a></li>
            <li><a href=" <?= route_to("grades.index")  ?>">Grades</a></li>
            <li><a href="<?= route_to("directions.index")  ?>">Directions</a></li>
            <li> <a href="<?= route_to("type_conges.index")  ?>">Type Congés</a> 
            <li><a href=" <?= route_to("type_evenements.index")  ?>">Type evenements</a></li>
          </ul>
        </div>
       
      </div>