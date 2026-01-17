    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sms.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>
  <script>
    // Toggle sidebar
    document.getElementById("sidebarToggle").addEventListener("click", function () {
      document.getElementById("sidebar").classList.toggle("toggled");
    });
  </script>
   <script>
  $(document).ready(function(){
    $(".nav-item a").each(function() {
      if (this.href === window.location.href) {
        $(this).parent().addClass("active");
      }
    });

    $(".nav-item").on('click', function () {
      $(".nav-item").removeClass("active");
      $(this).addClass("active");
    });
      // 1. Close sidebar by default on mobile
    if ($(window).width() < 768) {
        $('body').addClass('sidebar-toggled');
        // $('.sidebar').addClass('toggled');
        $('.sidebar .collapse').removeClass('show');
    }

    // 2. Disable SB Admin 2 auto-close on scroll
    $(window).off('scroll');
  });    
</script>
<script>
$(document).ready(function () {

  $("#sidebarToggle").on("click", function () {
    $("#sidebar").toggleClass("toggled");
    $("#content-wrapper").toggleClass("sidebar-collapsed");
  });

  // Auto close on mobile
  if ($(window).width() < 992) {
    $("#sidebar").addClass("toggled");
    $("#content-wrapper").addClass("sidebar-collapsed");
  }

});
</script>
<script>
$(document).ready(function () {

 $(document).ready(function () {
  let url = window.location.href;
  $('.collapse-item').each(function () {
    if (this.href === url) {
      $(this).addClass('active');
      $(this).closest('.collapse').addClass('show');
      $(this).prev('.nav-link').removeClass('collapsed');
    }
  });
});


});
</script>

