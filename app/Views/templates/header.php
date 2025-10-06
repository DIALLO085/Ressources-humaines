<header>
    <div class="menu" style="background-color:#9C2007;">
        <ul>
            <li class="logo">
                <a href="<?= route_to('home') ?>"><img src="<?= base_url('image/logos.png') ?>"></a>
            </li>
            <li class="menu-toggle">
                <button id="menuToggle">&#9776;</button>
            </li>

            <!-- Employé -->
            <li class="menu-item hidden"><a href="<?= route_to('form.employe') ?>" style="color:#fff;">Ajouter Employé</a></li>
            <li class="menu-item hidden"><a href="<?= route_to('employes.index') ?>" style="color:#fff;">Liste Employés</a></li>

            <!-- Direction -->
            <li class="menu-item hidden"><a href="<?= route_to('directions.index') ?>" style="color:#fff;">Liste Directions</a></li>

            <!-- Grade -->
            <li class="menu-item hidden"><a href="<?= route_to('grades.index') ?>" style="color:#fff;">Liste Grades</a></li>

            <!-- Profil -->
            <li class="menu-item hidden"><a href="<?= route_to('profils.index') ?>" style="color:#fff;">Liste Profils</a></li>

            <!-- Formation -->
            <li class="menu-item hidden"><a href="<?= route_to('formations.index') ?>" style="color:#fff;">Liste Formations</a></li>

            <!-- Employe_Formation -->
            <li class="menu-item hidden"><a href="<?= route_to('employeformation.index') ?>" style="color:#fff;">Employé-Formation</a></li>

            <!-- Absence -->
            <li class="menu-item hidden"><a href="<?= route_to('absences.index') ?>" style="color:#fff;">Liste Absences</a></li>

            <!-- Congé -->
            <li class="menu-item hidden"><a href="<?= route_to('conges.index') ?>" style="color:#fff;">Liste Congés</a></li>

            <!-- Type Congé -->
            <li class="menu-item hidden"><a href="<?= route_to('typeconges.index') ?>" style="color:#fff;">Types de Congés</a></li>

            <!-- Type Événement -->
            <li class="menu-item hidden"><a href="<?= route_to('typeevenements.index') ?>" style="color:#fff;">Types d'Événements</a></li>

            <!-- Pièce justificative -->
            <li class="menu-item hidden"><a href="<?= route_to('piecejustificatives.index') ?>" style="color:#fff;">Pièces Justificatives</a></li>

            <!-- Événement -->
            <li class="menu-item hidden"><a href="<?= route_to('evenements.index') ?>" style="color:#fff;">Événements</a></li>
        </ul>
    </div>
</header>
