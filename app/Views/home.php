<?= $this->extend("templates/template.php"); ?>
<?php $this->section("sidebar"); ?>
 <?= $this->include("templates/sidebar"); ?>
<?php $this->endSection(); ?>
<?= $this->section("content"); ?>
<div class="container mt-4 text-center">
   <h1 style="font-size: 80px; margin-top: 20%;" >BIENVENUE</h1>
</div>
<?= $this->endSection(); ?>