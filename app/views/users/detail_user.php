<h2 class="m-2 fw-bold"><i class="bi bi-file-person-fill me-2"></i>Detail User</h2>
</div>
</div>

<section class="content container-fluid p-4">
  <div class="row justify-content-start">
    <div class="col-lg-8">

      <!-- Card Detail -->
      <div class="card shadow-sm border-0">
        <div class="card-body p-4 form-custom-border">

          <!-- Avatar -->
          <div class="text-center mb-4">
            <div class="avatar avatar-lg mb-2">
              <?php if (!empty($data["users"]["photo"])) : ?>
                <img src="<?= BASE_URL . $data["users"]["photo"]; ?>"
                  alt="Foto Customer"
                  class="rounded-circle"
                  style="width: 12rem; height: 12rem; object-fit: cover;">
              <?php else : ?>
                <i class="bi bi-person-circle text-secondary" style="font-size: 8rem;"></i>
              <?php endif; ?>
            </div>
          </div>

          <!-- fullname -->
          <div class="row g-3">
            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <h6 class="text-muted mb-1"><i class="bi bi-person me-1"></i> Nama Lengkap</h6>
                <p class="fw-semibold mt-3 ms-3 mb-0"><?= htmlspecialchars($data["users"]["fullname"]); ?></p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <h6 class="text-muted mb-1"><i class="bi bi-key me-1"></i> Username</h6>
                <p class="fw-semibold mt-3 ms-3 mb-0"><?= htmlspecialchars($data["users"]["username"]); ?></p>
              </div>
            </div>

            <div class="col-12">
              <div class="p-3 border rounded-3 bg-light">
                <h6 class="text-muted mb-1"><i class="bi bi-lock-fill  me-1"></i> Password <sup>(tersimpan)</sup></h6>
                <p class="fw-semibold mt-3 ms-3 mb-0">******</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <h6 class="text-muted mb-1"><i class="bi bi-arrow-repeat"></i> Role</h6>
                <p class="fw-semibold mt-3 ms-3 mb-0">
                  <?php if ($data["users"]["role"] == "admin"): ?>
                    <span class="badge bg-success fs-6">Admin</span>
                  <?php else: ?>
                    <span class="badge bg-dark fs-6">User</span>
                  <?php endif; ?>
                </p>
              </div>
            </div>

            <div class="col-md-12 mt-5">
              <a href="<?= BASE_URL; ?>/users" class="btn btn-md btn-outline-secondary rounded-pill ms-auto">
                <i class="bi bi-arrow-left"></i> Kembali
              </a>
            </div>

          </div>

        </div>
      </div>

    </div>
  </div>
</section>