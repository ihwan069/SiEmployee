<footer class="bg-dark text-light pt-5 pb-4 mt-5">
  <div class="container">
    <div class="row">

      <!-- Brand / About -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold text-warning">IhwanCom</h5>
        <p class="small">
          Aplikasi sederhana untuk mengelola data customer dengan mudah, cepat, dan modern.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold">Navigasi</h5>
        <ul class="list-unstyled">
          <li><a href="<?= BASE_URL; ?>/#" class="text-light text-decoration-none">Home</a></li>
          <li><a href="<?= BASE_URL; ?>/#services" class="text-light text-decoration-none">Service</a></li>
          <li><a href="<?= BASE_URL; ?>/#whys" class="text-light text-decoration-none">Why Us?</a></li>
          <li><a href="<?= BASE_URL; ?>/#gallery" class="text-light text-decoration-none">Photos</a></li>
        </ul>
      </div>

      <!-- Contact & Social -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold">Hubungi Kami</h5>
        <p class="small mb-1"><i class="bi bi-geo-alt-fill text-warning"></i> Jln. Baru Mekar, Gontoran, NTB</p>
        <p class="small mb-1"><i class="bi bi-telephone-fill text-warning"></i> +62 812-3456-7890</p>
        <p class="small"><i class="bi bi-envelope-fill text-warning"></i> contact@ihwancompany.co.id</p>

        <!-- Social Media -->
        <div class="mt-3">
          <a href="https://www.facebook.com/ihwan.adli069" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="bi bi-facebook"></i></a>
          <a href="https://www.twitter.com/" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="bi bi-twitter"></i></a>
          <a href="https://www.intagram.com/ihwan.adli" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="bi bi-instagram"></i></a>
          <a href="https://www.linkedin.com/" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>

    </div>

    <hr class="border-light">
    <div class="text-center">
      <p class="mb-0 small">&copy; <?= date("Y"); ?> <span class="text-warning"> IhwanAdli</span> Com. All rights reserved.</p>
    </div>
  </div>
</footer>

<!-- JQuery buat tabel -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- library aos -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

<!-- Datatables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- bootstrap js -->
<script src="<?= BASE_URL; ?>/js/bootstrap.bundle.min.js"></script>

<script src="<?= BASE_URL; ?>/js/scriptMain.js"></script>

<!-- data aos -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    AOS.init({
      duration: 800,
      once: true,
      offset: 0,
    });
  });
</script>

<!-- Configuration Datatables -->
<script>
  $(document).ready(function() {
    let table = $('#customerTable').DataTable({
      "pageLength": 20,
      "lengthMenu": [10, 20, 50, 100],
      "responsive": true,
      "language": {
        "search": "Cari:",
        "lengthMenu": "Tampilkan _MENU_ data",
        "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
        "paginate": {
          "first": "Awal",
          "last": "Akhir",
          "next": "<i class='bi bi-caret-right-fill'></i>",
          "previous": "<i class='bi bi-caret-left-fill'></i>"
        }
      },
      "dom": "<'row mb-3'<'col-md-6 d-flex align-items-center'l><'col-md-6 d-flex justify-content-end align-items-center'f>>" +
        "<'row'<'col-12'tr>>" +
        "<'row mt-3'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>"
    });

    table.on('draw', function() {
      $('#customerTable tbody tr').each(function(i) {
        var row = $(this);
        setTimeout(function() {
          row.addClass('show-row');
        }, 100 * i);
      });
    });

    table.draw();
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    const navbar = document.getElementById("mainNavbar");

    window.addEventListener("scroll", () => {
      if (window.scrollY > 50) {
        navbar.classList.add("navbarl-scrolled");
      } else {
        navbar.classList.remove("navbarl-scrolled");
      }
    });
  });
</script>

</body>

</html>