<h2 class="fw-bold mt-2 ms-2 mb-0" data-aos="fade-right"><i class="bi bi-person-fill-add me-2"></i>Tambah Customer</h2>
</div>
</div>

<div class="content container-fluid ps-4 pe-4 pb-4 pt-2">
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

      <form action="<?= BASE_URL; ?>/costumer/tambahData"
        method="POST"
        enctype="multipart/form-data"
        class="needs-validation bg-white p-4 shadow-sm form-custom-border"
        novalidate>

        <div class="row g-4">
          <input type="hidden" name="id" id="id">

          <!-- Nama -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="name">Nama</label>
            <input type="text"
              class="form-control rounded-3"
              placeholder="Masukkan nama"
              name="name" id="name" required>
            <div class="invalid-feedback">Nama wajib diisi.</div>
          </div>

          <!-- Email -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="email">Email</label>
            <input type="email"
              class="form-control rounded-3"
              placeholder="Masukkan email"
              name="email" id="email" required>
            <div class="invalid-feedback">Masukkan email yang valid.</div>
          </div>

          <!-- Telepon -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="phone">Telepon</label>
            <input type="tel"
              class="form-control rounded-3"
              placeholder="Masukkan nomor telepon" maxlength="15"
              name="phone" id="phone" required>
            <div class="invalid-feedback">Masukkan nomor telepon yang valid (10-15 digit).</div>
          </div>

          <!-- Alamat -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="address">Alamat</label>
            <input type="text"
              class="form-control rounded-3"
              placeholder="Masukkan alamat"
              name="address" id="address" required>
            <div class="invalid-feedback">Alamat wajib diisi.</div>
          </div>

          <!-- Catatan -->
          <div class="col-md-12">
            <label class="form-label fw-semibold" for="note">Catatan</label>
            <textarea class="form-control rounded-3"
              rows="3"
              placeholder="Tambahkan catatan..."
              name="note" id="note"></textarea>
          </div>

          <!-- Tanggal Join -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="joindate">Tanggal Join</label>
            <input type="date"
              class="form-control rounded-3"
              name="joindate" id="joindate"
              value="<?= date('Y-m-d') ?>">
          </div>

          <!-- Status -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="status">Status</label>
            <select class="form-select rounded-3" name="status" id="status" required>
              <option value="" selected disabled>--pilih status--</option>
              <option value="1">Aktif</option>
              <option value="0">Tidak Aktif</option>
            </select>
            <div class="invalid-feedback">Pilih status customer.</div>
          </div>

          <!-- photo -->
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="photo">Foto Customer</label>
            <div class="my-2">
              <img id="preview-photo" src="#" alt="Preview Foto" class="img-thumbnail d-none" width="120" height="120">
            </div>
            <input type="file" class="form-control rounded-3" name="photo" id="photo" accept=".jpg,.jpeg,.png" required>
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