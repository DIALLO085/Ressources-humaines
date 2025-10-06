<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>Sidebars · Bootstrap v5.0</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/sidebars/">

    

    <!-- Bootstrap core CSS -->
<link href="<?= base_url(); ?>assets/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>

    
    <!-- Custom styles for this template -->
    <link href="<?= base_url(); ?>sidebars.css" rel="stylesheet">
  </head>
  <body>
 <div class="row">
  <div class="col-lg-2  bg-success "  >
     <div class="flex-shrink-0 p-3" style="width: 260px;">
    <a href="/" class="d-flex align-items-center pb-3 mb-3 link-dark text-decoration-none border-bottom">
      <svg class="bi me-2" width="30" height="24"><use xlink:href="#bootstrap"/></svg>
      <span class="fs-5 fw-semibold">RH</span>
    </a>
    <ul class="list-unstyled ps-0">
      <li class="mb-1">
        <button class="btn btn-toggle align-items-center rounded collapsed" data-bs-toggle="collapse" data-bs-target="#home-collapse" aria-expanded="true">
          Parametres
        </button>
        <div class="collapse show" id="home-collapse">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
            <li><a href="#" class="link-dark rounded">Roles</a></li>
            <li><a href="#" class="link-dark rounded">Permissions</a></li>
            <li><a href="<?= route_to("index.employe") ?>" class="link-dark rounded">Employe</a></li>
            <li><a href="#" class="link-dark rounded">profil</a></li>
            <li><a href="#" class="link-dark rounded">garde</a></li>
            <li><a href="#" class="link-dark rounded">Direction</a></li>
            <li><a href="#" class="link-dark rounded">type_conge</a></li>
            <li><a href="#" class="link-dark rounded">type_evenement</a></li>
          </ul>
        </div>
      </li>
      <li class="mb-1">
        <button class="btn btn-toggle align-items-center rounded collapsed" data-bs-toggle="collapse" data-bs-target="#dashboard-collapse" aria-expanded="false">
          Conge
        </button>
        <div class="collapse" id="dashboard-collapse">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
            <li><a href="#" class="link-dark rounded">demande de conge</a></li>
            <li><a href="#" class="link-dark rounded">liste de conge</a></li>
          </ul>
        </div>
      </li>
      <li class="mb-1">
        <button class="btn btn-toggle align-items-center rounded collapsed" data-bs-toggle="collapse" data-bs-target="#orders-collapse" aria-expanded="false">
          Absence
        </button>
        <div class="collapse" id="orders-collapse">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
            <li><a href="#" class="link-dark rounded">demande d'absence</a></li>
            <li><a href="#" class="link-dark rounded">liste d'absence</a></li>
            <li><a href="#" class="link-dark rounded">absence non autorise(justifie)</a></li>
            <li><a href="#" class="link-dark rounded">absence autorisees par l'administration</a></li>
          </ul>
        </div>
      </li>
      <li class="border-top my-3"></li>
      <li class="mb-1">
        <button class="btn btn-toggle align-items-center rounded collapsed" data-bs-toggle="collapse" data-bs-target="#account-collapse" aria-expanded="false">
          Formation
        </button>
        <div class="collapse" id="account-collapse">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
            <li><a href="#" class="link-dark rounded">formation initiale interne</a></li>
            <li><a href="#" class="link-dark rounded">formation continue</a></li>
            <li><a href="#" class="link-dark rounded">formation certifiante</a></li>
            <li><a href="#" class="link-dark rounded">formation obligatoire</a></li>
            </li>
      <li class="border-top my-3"></li>
      <li class="mb-1">
        <button class="btn btn-toggle align-items-center rounded collapsed" data-bs-toggle="collapse" data-bs-target="#account-collapse" aria-expanded="false">
          EVENEMENT
        </button>
        <div class="collapse" id="account-collapse">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
            <li><a href="#" class="link-dark rounded">formation initiale interne</a></li>
            <li><a href="#" class="link-dark rounded">formation continue</a></li>
            <li><a href="#" class="link-dark rounded">formation certifiante</a></li>
            <li><a href="#" class="link-dark rounded">formation obligatoire</a></li>
            </li>
      <li class="border-top my-3"></li>
      <li class="mb-1">
        <button class="btn btn-toggle align-items-center rounded collapsed" data-bs-toggle="collapse" data-bs-target="#account-collapse" aria-expanded="false">
          piece_justificative
        </button>
        <div class="collapse" id="account-collapse">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
            <li><a href="#" class="link-dark rounded">formation initiale interne</a></li>
            <li><a href="#" class="link-dark rounded">formation continue</a></li>
            <li><a href="#" class="link-dark rounded">formation certifiante</a></li>
            <li><a href="#" class="link-dark rounded">formation obligatoire</a></li>
          </ul>
        </div>
      </li>
    </ul>
  </div>
  </div>
  <div class="col-lg-10">

  </div>
 </div>
 
   


    <script src="<?= base_url(); ?>assets/dist/js/bootstrap.bundle.min.js"></script>

      <script src="<?= base_url(); ?>sidebars.js"></script>
  </body>
</html>
