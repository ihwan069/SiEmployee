<?php $dataUserById = $data["userId"]; ?>

<h2 class="fw-bold m-2"><i class="bi bi-pen me-2"></i>Edit Manager</h2>
</div>
</div>

<div class="content container-fluid px-4 pb-4 pt-0">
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

      <form action="<?= BASE_URL; ?>/users/editDataUser"
        method="POST"
        enctype="multipart/form-data"
        class="needs-validation bg-white p-4 shadow-sm form-custom-border"
        novalidate>

        <div class="row g-4">
          <input type="hidden" name="user_id" id="user_id" value="<?= $dataUserById["user_id"]; ?>">

          <!-- fullNama -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="fullname">Nama Lengkap</label>
            <input type="text"
              class="form-control rounded-3"
              placeholder="Masukkan nama lengkap"
              name="fullname" id="fullname" value="<?= htmlspecialchars($dataUserById["fullname"]) ?>" required>
            <div class="invalid-feedback">Nama lengkap anda wajib diisi.</div>
          </div>

          <!-- username -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="username">Username</label>
            <input type="username"
              class="form-control rounded-3"
              placeholder="Masukkan username"
              name="username" id="username" value="<?= htmlspecialchars($dataUserById["username"]) ?>" required>
            <div class="invalid-feedback">Masukkan Username yang valid.</div>
          </div>

          <!-- role -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="role">Role</label>
            <select class="form-select rounded-3" name="role" id="role" required>
              <option value="admin" <?= ($dataUserById["role"] == "admin" ? "selected" : "") ?>>Admin</option>
              <option value="user" <?= ($dataUserById["role"] == "user" ? "selected" : "") ?>>User</option>
            </select>
            <div class="invalid-feedback">Pilih Role customer.</div>
          </div>

          <!-- status -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="status">Status</label>
            <select class="form-select rounded-3" name="status" id="status" required>
              <option value="aktif" <?= ($dataUserById["status"] == "aktif" ? "selected" : "") ?>>Aktif</option>
              <option value="tidak aktif" <?= ($dataUserById["status"] == "tidak aktif" ? "selected" : "") ?>>Tidak aktif</option>
            </select>
            <div class="invalid-feedback">Pilih status manager.</div>
          </div>

          <!-- password -->
          <div class="row mt-4">
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="password">Password Baru (opsional)</label>
              <input type="password" name="password"
                class="form-control rounded-3"
                placeholder="Kosongkan jika tidak diubah">
            </div>
          </div>


          <!-- photo -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="photo">Foto User *(Opsional)</label>

            <input type="hidden" name="old_photo" value="<?= $dataUserById["photo"]; ?>">

            <img id="preview"
              src="<?= !empty($dataUserById['photo']) ? BASE_URL . $dataUserById['photo'] : BASE_URL . '/img/person-square.svg'; ?>"
              alt="Profile"
              class="img-thumbnail d-block mb-1 shadow-sm"
              style="width:150px; height:150px; object-fit:cover;">
            <div class="mt-3">
              <input type="file" name="photo" id="photo" class="form-control" accept=".jpg,.jpeg,.png">
            </div>
          </div>

        </div>

        <!-- Tombol -->
        <div class="mt-5 d-flex justify-content-between">
          <a href="<?= BASE_URL; ?>/users"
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
    let preview = document.getElementById("preview");
    let file = event.target.files[0];
    if (file) {
      let reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
      }
      reader.readAsDataURL(file);
    }
  });
</script>