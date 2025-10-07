<?php

$dataAnn = $data["dtannounce"];  ?>

<h2 class="fw-bold m-2"><i class="bi bi-person-plus-fill me-2"></i>Edit Pengumuman</h2>
</div>
</div>

<div class="content container-fluid px-4 pt-0 pb-4">
  <div class="row justify-content-start">
    <div class="col-lg-8">

      <!-- info data ditambahkan -->
      <div class="my-3">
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

      <form action="<?= BASE_URL; ?>/announcement/editDataAnn"
        method="POST"
        enctype="multipart/form-data"
        class="needs-validation bg-white p-4 shadow-sm form-custom-border"
        novalidate>

        <div class="row g-4">
          <input type="hidden" name="id" id="id" value="<?= $dataAnn["id"] ?>">

          <!-- fullNama -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="title">Judul</label>
            <input type="text"
              class="form-control rounded-3"
              placeholder="Masukkan judul"
              name="title" id="title" required value="<?= $dataAnn['title'] ?>">
            <div class="invalid-feedback">Judul pengumuman wajib diisi.</div>
          </div>

          <!-- Catatan -->
          <div class="col-md-12">
            <label class="form-label fw-semibold" for="message">Pesan</label>
            <textarea class="form-control rounded-3"
              rows="3"
              placeholder="Tambahkan pesan anda..."
              name="message" id="message"><?= $dataAnn["message"] ?></textarea>
          </div>

          <!-- filepath -->
          <div class="mb-3">
            <label for="file_path" class="form-label fw-semibold">Lampiran (Opsional)</label>
            <?php if (!empty($dataAnn['file_path'])): ?>
              <p class="small">
                File saat ini:
                <a href="<?= BASE_URL . $dataAnn['file_path']; ?>" target="_blank">
                  <?= basename($dataAnn['file_path']); ?>
                </a>
              </p>
            <?php endif; ?>
            <input type="file" class="form-control" id="file_path" name="file_path" accept=".pdf,.doc,.docx,.zip">
          </div>

          <input type="hidden" name="updated_at" value="<?= date("Y-m-d H:i:s") ?>">
          <input type="hidden" name="created_by" value="<?= $data['user']['user_id'] ?>">
        </div>

        <!-- Tombol -->
        <div class="mt-5 d-flex justify-content-between">
          <a href="<?= BASE_URL; ?>/announcement"
            class="btn btn-light border rounded-pill px-4 py-2">
            <i class="bi bi-arrow-left me-2"></i> Kembali
          </a>
          <button type="submit" id="btnSave"
            class="btn btn-dark rounded-pill px-4 py-2" disabled>
            <i class="bi bi-save me-2"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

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
  document.getElementById("photo").addEventListener("change", function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById("preview-photo");

    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.classList.remove("d-none");
      }
      reader.readAsDataURL(file);
    } else {
      preview.src = "#";
      preview.classList.add("d-none");
    }
  });
</script>