<h2 class="fw-bold mx-2 mt-2 mb-lg-0" data-aos="fade-right"><i class="bi bi-list-check me-2"></i>Daftar Customer</h2>
</div>
</div>

<div class="content container-fluid px-4">
  <div class="d-flex justify-content-end align-items-center mb-3 gap-3 my-3 my-md-2 me-0 me-md-5">
    <!-- Export Excel -->
    <a href="<?= BASE_URL; ?>/costumer/laporanExcel" target="_blank" class="btn btn-success rounded-pill shadow-sm exExcel" data-tooltip="Export Excel">
      <i class="bi bi-file-earmark-excel me-1"></i> Cetak Excel
    </a>

    <!-- Export PDF -->
    <a href="<?= BASE_URL; ?>/costumer/laporanPdf" target="_blank" class="btn btn-danger rounded-pill shadow-sm exPdf" data-tooltip="Export Pdf">
      <i class="bi bi-filetype-pdf me-1"></i> Cetak PDF
    </a>
  </div>

  <div class="mb-3">
    <?php if (isset($_SESSION['flash'])) : ?>

      <div class="alert my-alert my-alert-<?= $_SESSION['flash']['type']; ?> d-flex align-items-center" id="flash-alert">
        <i class="bi <?= ($_SESSION['flash']['type'] === 'success') ? 'bi-check-circle-fill' : 'bi-x-circle-fill'; ?> me-2"></i>
        <span>
          <strong><?= $_SESSION['flash']['message']; ?></strong> <?= $_SESSION['flash']['action']; ?>
        </span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
  </div>

  <div class="row">
    <div class="col-12">

      <div class="card border-0 bg-light">
        <div class="card-body form-custom-border">
          <div class="table-responsive tabel-overflow">
            <table id="customerTable" class="table table-striped table-hover align-middle mb-0">
              <thead class="table-dark text-center">
                <tr>
                  <th>No</th>
                  <th>Photo</th>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>Alamat</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ($data["costumer"] as $key => $dtCost) : ?>
                  <tr>
                    <td class="text-center"><?= $key + 1; ?></td>
                    <td>
                      <img src="<?= BASE_URL . $dtCost["photo"] ?>" alt="<?= $dtCost["name"] ?>" width="50" height="50">
                    </td>
                    <td><?= htmlspecialchars($dtCost['name']); ?></td>
                    <td><?= htmlspecialchars($dtCost['email']); ?></td>
                    <td> <?= htmlspecialchars($dtCost['address']); ?></td>
                    <td>
                      <a href="<?= BASE_URL; ?>/costumer/detail/<?= $dtCost["id"] ?>"
                        class="text-decoration-none btn btn-sm btn-outline-primary text-primary details"
                        data-tooltip="Detail">
                        <i class="bi bi-eye dts"></i>
                      </a>

                      <a href="<?= BASE_URL; ?>/costumer/edit/<?= $dtCost["id"] ?>"
                        class="text-decoration-none btn btn-sm btn-outline-success text-success edits"
                        data-tooltip="Edit">
                        <i class="bi bi-pencil eds"></i>
                      </a>

                      <a href="#"
                        class="text-decoration-none btn btn-sm btn-outline-danger text-danger dels btn-delete"
                        data-id="<?= $dtCost["id"] ?>"
                        data-name="<?= htmlspecialchars($dtCost['name']); ?>"
                        data-bs-toggle="modal" data-bs-target="#confirmDelete"
                        data-tooltip="Delete">
                        <i class="bi bi-trash del"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- Modal Confirm Hapus -->
<div class="modal fade" id="confirmDelete" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow-lg border-0">

      <div class="modal-header bg-danger text-white rounded-top-4">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-exclamation-triangle-fill me-2"></i> Konfirmasi Hapus
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center p-4">
        <i class="bi bi-trash-fill text-danger" style="font-size: 3rem;"></i>
        <h5 class="mt-3">Yakin ingin menghapus <b id="deleteName"></b>?</h5>
        <p class="text-muted">Tindakan ini tidak bisa dibatalkan.</p>
      </div>

      <div class="modal-footer d-flex justify-content-center gap-2">
        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> Batal
        </button>
        <a href="#" id="confirmDeleteBtn" class="btn btn-danger rounded-pill">
          <i class="bi bi-trash me-1"></i> Hapus
        </a>
      </div>

    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const elements = document.querySelectorAll(".fade-up");
    elements.forEach((el, ind) => {
      setTimeout(() => el.classList.add("show"), 700 * (ind + 1));
    });
  });

  // Inisialisasi semua tooltip Bootstrap, termasuk tombol yang ada di modal atau memicu modal
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl, {
      container: 'body',
      trigger: 'hover focus'
    });
  });
</script>

<script>
  (() => {
    'use strict'

    const forms = document.querySelectorAll('.needs-validation')

    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
  })()
</script>

<script>
  setTimeout(() => {
    let alertBox = document.getElementById("flash-alert");
    if (alertBox) {
      alertBox.classList.add("fade");
      alertBox.classList.remove("show");
      setTimeout(() => alertBox.remove(), 500);
    }
  }, 3000);
</script>

<script>
  document.getElementById("phone").addEventListener("input", function(e) {
    this.value = this.value.replace(/[^0-9]/g, "");
  });
</script>