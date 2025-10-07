</div> <!-- content-wrapper -->

<!-- Footer -->
<footer class="main-footer">
  <strong>&copy; <?= date("Y") ?> IhwanAdli Com.</strong> All rights reserved.
</footer>
</div> <!-- wrapper -->

<script>
  // Toggle Sidebar
  const toggleBtn = document.getElementById("toggle-btn");
  const sidebar = document.getElementById("sidebar");
  const title = document.querySelector(".title");

  toggleBtn.addEventListener("click", () => {
    sidebar.classList.toggle("collapsed");
    title.classList.toggle("d-none");
  });
</script>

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
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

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
      "pageLength": 10,
      "lengthMenu": [10, 25, 50],
      "responsive": true,
      "language": {
        "search": "<i class='bi bi-search'></i>",
        "lengthMenu": "Tampilkan _MENU_ data",
        "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
        "paginate": {
          "first": "Awal",
          "last": "Akhir",
          "next": "<i class='bi bi-caret-right-fill'></i>",
          "previous": "<i class='bi bi-caret-left-fill'></i>"
        }
      },
      "dom": "<'row mb-3'<'col-md-5 d-flex align-items-center gap-2'l><'col-md-7 d-flex justify-content-end align-items-center'f>>" +
        "<'row'<'col-12'tr>>" +
        "<'row mt-3'<'col-md-6 d-flex align-items-center'i><'col-md-6 d-flex justify-content-end'p>>",

      initComplete: function() {
        $('div.dataTables_filter input').attr('placeholder', 'ctrl+K');

      }

    });
    // rumus ctrl K
    $(document).on("keydown", function(e) {
      if (e.ctrlKey && e.key.toLowerCase() === "k") {
        e.preventDefault();
        $('.dataTables_filter input').focus();
        $('div.dataTables_filter input').css('width', '300');
      }
    });

    $('.dataTables_filter input').on('focus', function() {
      $(this).css('width', '300px');
    });

    $('.dataTables_filter input').on('blur', function() {
      $(this).css('width', '150px');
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

    // handle submit button
    const form = document.querySelector("form");
    const saveBtn = document.getElementById("btnSave");

    const inputs = form.querySelectorAll("input, select, textarea");

    const initialValues = {};
    inputs.forEach(input => {
      initialValues[input.name] = input.type === "file" ? "" : input.value;
    });

    function checkChanges() {
      let changed = false;

      inputs.forEach(input => {
        if (input.type === "file" && input.files.length > 0) {
          changed = true;
        } else if (input.value !== initialValues[input.name]) {
          changed = true;
        }
      });

      saveBtn.disabled = !changed;
    }

    inputs.forEach(input => {
      input.addEventListener("input", checkChanges);
      input.addEventListener("change", checkChanges);
    });
  });
</script>

</body>

</html>