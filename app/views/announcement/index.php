<h2 class="m-2 fw-bold"><i class="bi bi-megaphone-fill me-2"></i>Pengumuman</h2>
</div>
</div>

<section class="content container-fluid px-4">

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
                  <th>#</th>
                  <th>Judul</th>
                  <th>Isi Pengumuman</th>
                  <th>Lampiran</th>
                  <th>Pembuat</th>
                  <th>Tanggal</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ($data["announce"] as $key => $dtAnn) : ?>
                  <tr>
                    <td class="text-center"><?= $key + 1; ?></td>
                    <td><?= htmlspecialchars($dtAnn['title']) ?>
                    </td>
                    <td><?= htmlspecialchars($dtAnn['message']); ?></td>
                    <td class="text-center">
                      <?php if (!empty($dtAnn["file_path"])): ?>
                        <?php if (pathinfo($dtAnn["file_path"], PATHINFO_EXTENSION) === 'pdf'): ?>
                          <button class="btn btn-outline-primary btn-sm rounded-pill edits"
                            data-bs-toggle="modal"
                            data-bs-target="#previewModal"
                            data-file="<?= BASE_URL . $dtAnn["file_path"]; ?>"
                            data-tooltip="Priview">

                            <i class="bi bi-eye eds"></i>
                          </button>
                        <?php endif; ?>
                        <a href="<?= BASE_URL . $dtAnn["file_path"]; ?>"
                          download
                          class="btn btn-outline-secondary btn-sm rounded-pill dels" data-tooltip="Download">
                          <i class="bi bi-download del"></i>
                        </a>
                      <?php else: ?>
                        <span class="text-muted">Tidak ada</span>
                      <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($dtAnn['created_by'] == "13" ? "admin" : "manager"); ?></td>
                    <td> <?= htmlspecialchars($dtAnn['create_at']); ?></td>
                    <td>

                      <a href="<?= BASE_URL; ?>/announcement/editAnn/<?= $dtAnn["id"] ?>"
                        class="text-decoration-none btn btn-sm btn-outline-success text-success edits"
                        data-tooltip="Edit">
                        <i class="bi bi-pencil eds"></i>
                      </a>

                      <a href="#"
                        class="text-decoration-none btn btn-sm btn-outline-danger text-danger dels btn-deleteAnn"
                        data-idann="<?= $dtAnn["id"] ?>"
                        data-nameann="<?= htmlspecialchars($dtAnn['title']); ?>"
                        data-bs-toggle="modal" data-bs-target="#confirmDeleteAnn"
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

</section>

<!-- Modal Confirm Hapus -->
<div class="modal fade" id="confirmDeleteAnn" tabindex="-1" aria-hidden="true">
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
        <h5 class="mt-3">Yakin ingin menghapus <b id="delTitleAnn"></b>?</h5>
        <p class="text-muted">Tindakan ini tidak bisa dibatalkan.</p>
      </div>

      <div class="modal-footer d-flex justify-content-center gap-2">
        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> Batal
        </button>
        <a href="#" id="confirmDelAnn" class="btn btn-danger rounded-pill">
          <i class="bi bi-trash me-1"></i> Hapus
        </a>
      </div>

    </div>
  </div>
</div>

<!-- Modal Preview PDF -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header">
        <h4 class="modal-title fw-bold" id="previewModalLabel"><i class="bi bi-pc-display-horizontal me-2"></i>Preview File Pengumuman</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body text-center" style="height: 80vh;">
        <iframe id="filePreviewFrame" src="" frameborder="0" width="100%" height="100%"></iframe>
      </div>
    </div>
  </div>
</div>


<script>
  document.addEventListener("DOMContentLoaded", () => {
    const btnDelAnn = document.querySelectorAll(".btn-deleteAnn");
    const delTitleAnn = document.getElementById("delTitleAnn");
    const confirmDelAnn = document.getElementById("confirmDelAnn");
    const baseUrls = document.body.getAttribute("data-base-url");

    btnDelAnn.forEach((btnAnnDel) => {
      btnAnnDel.addEventListener("click", () => {
        const idAnn = btnAnnDel.getAttribute("data-idann");
        const nameAnn = btnAnnDel.getAttribute("data-nameann");

        delTitleAnn.textContent = nameAnn;
        confirmDelAnn.setAttribute("href", baseUrls + "/announcement/hapusAnn/" + idAnn);
      });
    });

    const previewModal = document.getElementById('previewModal');
    previewModal.addEventListener('show.bs.modal', function(event) {
      const button = event.relatedTarget;
      const fileUrl = button.getAttribute('data-file');
      document.getElementById('filePreviewFrame').src = fileUrl;
    });

    previewModal.addEventListener('hidden.bs.modal', function() {
      document.getElementById('filePreviewFrame').src = '';
    });
  });
</script>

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