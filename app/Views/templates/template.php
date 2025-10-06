<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.84.0">
  <title>RH</title> 
  <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.css" rel="stylesheet">
  
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>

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
    <div class="col-2">

      <?= $this->renderSection("sidebar") ?> 
    </div>
    <div class="col-10">
      <div class="container">
        <?= $this->renderSection("content") ?> 
      </div>
    </div>
  </div>

  <style>
    .sidebar {
      height: 100vh;
      width: 250px;
      position: fixed;
      top: 0;
      left: 0;
      background-color: #343a40;
      padding-top: 20px;
    }

    .sidebar a {
      color: #adb5bd;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
    }

    .sidebar a:hover {
      background-color: #495057;
      color: #fff;
    }

    .content {
      margin-left: 250px;
      padding: 20px;
    }
  </style>

  


  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.js"></script>  
  <script src="<?= base_url(); ?>assets/dist/js/bootstrap.bundle.min.js"></script>

  <script src="<?= base_url(); ?>sidebars.js"></script>
  <script>
 
$(document).ready( function () {
 $('#tableGrades').DataTable();
    $('#tableEmploye').DataTable();
     $('#tableProfil').DataTable();
     $('#tableFormation').DataTable();
     $('#tableConge').DataTable();
      $('#tableAbsence').DataTable();
        $('#tableDirection').DataTable();
          $('#tableTypeconge').DataTable();
           $('#tableTypeevenement').DataTable();
      
} );
  </script>
</body>

</html>