

  <!-- FOOTER -->
  <footer>
    <!-- footer.php -->
<footer class="bg-dark text-white text-center py-3 mt-auto">
  <p>&copy; 2025 MonSite - Tous droits réservés</p>


  </footer>
<!-- JAVASCRIPT -->
    <!--scripts-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>

        <script>
            //script pour le toggle du men sur mobile
            
    document.getElementById("menuToggle").addEventListener('click', toggleMenu);
    function toggleMenu() {
        var menuItems = document.getElementsByClassName('nav-item');
        for (var i = 0; i < menuItems.length; i++) {
            var menuItem = menuItems[i];
            menuItem.classList.toggle("hidden");
        }
    }

  
    // function showContent(page) {
      const main = document.getElementById('main-content');
      const title = document.getElementById('page-title');

   
    
  </script>
</script>
