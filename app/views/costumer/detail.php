<h2 class="m-2 fw-bold"><i class="bi bi-person-badge-fill me-2"></i>Detail Customer</h2>
</div>
</div>

<section class="content container-fluid p-4">
  <div class="row justify-content-start">
    <div class="col-lg-8">

      <!-- Card Detail -->
      <div class="card shadow-sm border-bottom-0 border-end-0 border-start-0 border-5 border-secondary">
        <div class="card-body p-4 ">

          <!-- Avatar -->
          <div class="text-center mb-4">
            <div class="avatar avatar-lg mb-2">
              <?php if (!empty($data["costumer"]["photo"])) : ?>
                <img src="<?= BASE_URL . $data["costumer"]["photo"]; ?>"
                  alt="Foto Customer"
                  class="rounded-circle"
                  style="width: 7rem; height: 7rem; object-fit: cover;">
              <?php else : ?>
                <i class="bi bi-person-circle text-secondary" style="font-size: 7rem;"></i>
              <?php endif; ?>
            </div>
            <h3 class="fw-bold mt-md-3 mb-0"><?= htmlspecialchars($data["costumer"]["name"]); ?></h3>
            <p class="text-muted"><?= htmlspecialchars($data["costumer"]["email"]); ?></p>
          </div>

          <!-- Info -->
          <div class="row g-3">
            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <h6 class="text-muted mb-1"><i class="bi bi-telephone me-1"></i> Telepon</h6>
                <p class="fw-semibold mt-2 mb-0"><?= htmlspecialchars($data["costumer"]["phone"]); ?></p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <h6 class="text-muted mb-1"><i class="bi bi-geo-alt me-1"></i> Alamat</h6>
                <p class="fw-semibold mt-2 mb-0"><?= htmlspecialchars($data["costumer"]["address"]); ?></p>
              </div>
            </div>
            <div class="col-12">
              <div class="p-3 border rounded-3 bg-light">
                <h6 class="text-muted mb-1"><i class="bi bi-card-text me-1"></i> Catatan</h6>
                <p class="fw-semibold mt-2 mb-0"><?= htmlspecialchars($data["costumer"]["note"]); ?></p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <h6 class="text-muted mb-1"><i class="bi bi-calendar-check me-1"></i> Tanggal Bergabung</h6>
                <p class="fw-semibold mt-2 mb-0">
                  <?= date('d M Y', strtotime($data["costumer"]["joindate"])); ?>
                </p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <h6 class="text-muted mb-1"><i class="bi bi-check-circle me-1"></i> Status</h6>
                <p class="fw-semibold mt-2 mb-0">
                  <?php if ($data["costumer"]["status"] == 1): ?>
                    <span class="badge bg-success">Aktif</span>
                  <?php else: ?>
                    <span class="badge bg-danger">Tidak Aktif</span>
                  <?php endif; ?>
                </p>
              </div>
            </div>

            <div class="col-md-6">
              <a href="<?= BASE_URL; ?>/costumer" class="btn btn-outline-secondary rounded-pill ms-auto mt-5">
                <i class="bi bi-arrow-left"></i> Kembali
              </a>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>