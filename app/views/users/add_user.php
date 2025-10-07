<h2 class="fw-bold m-2"><i class="bi bi-person-plus-fill me-2"></i>Tambah Manager</h2>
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

      <form action="<?= BASE_URL; ?>/users/tambahDtUser"
        method="POST"
        enctype="multipart/form-data"
        class="needs-validation bg-white p-4 shadow-sm form-custom-border"
        novalidate>

        <div class="row g-4">
          <input type="hidden" name="user_id" id="user_id">

          <!-- fullNama -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="fullname">Nama Lengkap</label>
            <input type="text"
              class="form-control rounded-3"
              placeholder="Masukkan nama lengkap"
              name="fullname" id="fullname" required>
            <div class="invalid-feedback">Nama lengkap anda wajib diisi.</div>
          </div>

          <!-- Email -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="username">Username</label>
            <input type="username"
              class="form-control rounded-3"
              placeholder="Masukkan username"
              name="username" id="username" required>
            <div class="invalid-feedback">Masukkan Username yang valid.</div>
          </div>

          <!-- Alamat -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="password">Password</label>
            <input type="password"
              class="form-control rounded-3"
              placeholder="Masukkan password"
              name="password" id="password" required>
            <div class="invalid-feedback">Password wajib diisi.</div>
          </div>

          <!-- role -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="role">Role</label>
            <select class="form-select rounded-3" name="role" id="role" required>
              <option value="" selected disabled>--pilih role--</option>
              <option value="admin">Admin</option>
              <option value="user">User</option>
            </select>
            <div class="invalid-feedback">Pilih Role User.</div>
          </div>

          <!-- status -->
          <div class="col-md-7">
            <label class="form-label fw-semibold" for="status">Status</label>
            <select class="form-select rounded-3" name="status" id="status" required>
              <option value="" selected disabled>--pilih status--</option>
              <option value="aktif">Aktif</option>
              <option value="tidak aktif">Tidak aktif</option>
            </select>
            <div class="invalid-feedback">Pilih status manager.</div>
          </div>

          <!-- photo -->
          <div class="col-md-7">
            <label class="form-label fw-semibold" for="photo">Foto User *(Opsional)</label>
            <div class="my-2">
              <img id="preview-photo" src="#" alt="Preview Foto" class="img-thumbnail d-none" width="120" height="120">
            </div>
            <input type="file" class="form-control rounded-3" name="photo" id="photo" accept=".jpg,.jpeg,.png">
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