<?php $dataX =  $data["costumer"]  ?>

<h2 class="fw-bold m-2"><i class="bi bi-pencil-square me-2"></i>Edit Data Customer</h2>
</div>
</div>

<div class="content container-fluid pt-0 pb-4 px-4">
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

   <form action="<?= BASE_URL; ?>/costumer/ubahData"
        method="POST"
        enctype="multipart/form-data"
        class="needs-validation bg-white p-4 shadow-sm form-custom-border"
        novalidate>

        <div class="row g-4">
          <input type="hidden" name="id" id="id" value="<?= htmlspecialchars($dataX["id"]) ?>">
          <input type="hidden" name="user_id" id="user_id" value="<?= $_SESSION["user_id"]; ?>">

          <!-- Nama -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="name">Nama</label>
            <input type="text"
              class="form-control rounded-3"
              placeholder="Masukkan nama"
              name="name" id="name" value="<?= htmlspecialchars($dataX["name"]) ?>" required>
            <div class="invalid-feedback">Nama wajib diisi.</div>
          </div>

          <!-- Email -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="email">Email</label>
            <input type="email"
              class="form-control rounded-3"
              placeholder="Masukkan email"
              name="email" id="email" value="<?= htmlspecialchars($dataX["email"]) ?>" required>
            <div class="invalid-feedback">Masukkan email yang valid.</div>
          </div>

          <!-- Telepon -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="phone">Telepon</label>
            <input type="tel"
              class="form-control rounded-3"
              placeholder="Masukkan nomor telepon" maxlength="15"
              name="phone" id="phone" value="<?= htmlspecialchars($dataX["phone"]) ?>" required>
            <div class="invalid-feedback">Masukkan nomor telepon yang valid (10-15 digit).</div>
          </div>

          <!-- Alamat -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="address">Alamat</label>
            <input type="text"
              class="form-control rounded-3"
              placeholder="Masukkan alamat"
              name="address" id="address" value="<?= htmlspecialchars($dataX["address"]) ?>" required>
            <div class="invalid-feedback">Alamat wajib diisi.</div>
          </div>

          <!-- Catatan -->
          <div class="col-12">
            <label class="form-label fw-semibold" for="note">Catatan</label>
            <textarea class="form-control rounded-3"
              rows="3"
              placeholder="Tambahkan catatan..."
              name="note" id="note"><?= htmlspecialchars($dataX["note"]) ?></textarea>
          </div>

          <!-- Tanggal Join -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="joindate">Tanggal Join</label>
            <input type="date"
              class="form-control rounded-3"
              name="joindate" id="joindate"
              value="<?= $dataX["joindate"] ?>">
          </div>

          <!-- Status -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="status">Status</label>
            <select class="form-select rounded-3" name="status" id="status">
              <option value="1" <?= ($dataX["status"] == 1 ? "selected" : "") ?>>Aktif</option>
              <option value="0" <?= ($dataX["status"] == 0 ? "selected" : "") ?>>Tidak Aktif</option>
            </select>
            <div class="invalid-feedback">Pilih status customer.</div>
          </div>

          <!-- photo -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="photo">Foto Customer</label>
            <input type="hidden" name="old_photo" value="<?= $dataX["photo"]; ?>">

            <?php if ($dataX['photo']) : ?>
              <img src="<?= BASE_URL . $dataX['photo']; ?>"
                alt="Foto-prv" width="120" height="120" class="img-thumbnail d-block mb-1">
              <small class="text-muted d-block">
                Nama File: <?= basename($dataX["photo"]); ?>
              </small>
            <?php endif; ?>

            <input type="file" class="form-control rounded-3" name="photo" id="photo" accept=".jpg,.jpeg,.png">
          </div>
        </div>

        <!-- Tombol -->
        <div class="mt-5 d-flex justify-content-between">
          <a href="<?= BASE_URL; ?>/costumer"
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
  const inputPhoto = document.getElementById("photo");
  const fileName = document.getElementById("file-name");

  inputPhoto.addEventListener("change", function() {
    if (this.files.length > 0) {
      fileName.textContent = "File baru: " + this.files[0].name;
    } else {
      fileName.textContent = "";
    }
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