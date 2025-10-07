<?php $user = $data['user']; ?>

<h3 class="fw-bold mt-2 mb-0 ms-2 me-2"><i class="bi bi-gear me-2"></i>Edit <?= $user["role"] === "admin" ? "Admin" : "User"  ?> Profile</h3>
</div>
</div>

<div class="content container-fluid p-4">
  <div class="row justify-content-start">
    <div class="col-lg-8">

      <!-- Flash Message -->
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

      <!-- Form -->
      <form action="<?= BASE_URL; ?>/settings/update" method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm rounded-3 form-custom-border">

        <input type="hidden" name="user_id" value="<?= $user["user_id"] ?>">
        <!-- Foto -->
        <div class="text-center mb-4">
          <img id="preview"
            src="<?= !empty($user['photo']) ? BASE_URL . $user['photo'] : BASE_URL . '/img/person-circle.svg'; ?>"
            alt="Profile"
            class="rounded-circle border shadow-sm"
            style="width:150px; height:150px; object-fit:cover;">
          <div class="mt-3">
            <input type="file" name="photo" id="photo" class="form-control" accept=".jpg,.jpeg,.png">
          </div>
        </div>

        <!-- Fullname -->
        <div class="mb-4">
          <label class="form-label fw-semibold">Fullname</label>
          <input type="text" name="fullname"
            value="<?= htmlspecialchars($user['fullname']); ?>"
            class="form-control" required>
        </div>

        <!-- Username -->
        <div class="mb-4">
          <label class="form-label fw-semibold">Username</label>
          <input type="text" name="username"
            value="<?= htmlspecialchars($user['username']); ?>"
            class="form-control" required>
        </div>

        <!-- Password -->
        <div class="mb-4">
          <label class="form-label fw-semibold">Password Baru (opsional)</label>
          <input type="password" name="password"
            class="form-control"
            placeholder="Kosongkan jika tidak diubah">
        </div>

        <!-- Submit -->
        <div class="mt-5 d-flex justify-content-between justify-content-md-evenly">
          <a href="<?= BASE_URL; ?>/dashboard"
            class="btn btn-light border rounded-pill px-4 py-2">
            <i class="bi bi-arrow-left me-2"></i> Ke Dashboard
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
  // Preview Foto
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

  setTimeout(() => {
    let alertBox = document.getElementById("flash-alert");
    if (alertBox) {
      alertBox.classList.add("fade");
      alertBox.classList.remove("show");
      setTimeout(() => alertBox.remove(), 500);
    }
  }, 3000);
</script>