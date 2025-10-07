<h1 class="m-2 fw-bold"><i class="bi bi-house me-2"></i>Dashboard Overview (Admin)</h1>
</div>
</div>

<!-- mycontent Dashboard -->
<section class="content container-fluid p-4">
  <div class="row g-5">
    <!-- Chart -->
    <div class="col-lg-6 col-md-12" data-aos="fade-right">
      <div class="card shadow-sm p-3 h-100">
        <h5 class="fw-semibold mb-3">Customer Growth (Monthly)</h5>
        <canvas id="costumerCharts" height="250"></canvas>
      </div>
    </div>

    <!-- Statistik Card -->
    <div class="col-lg-6 col-md-12">
      <div class="row g-4 mt-1">
        <div class="col-md-6" data-aos="fade-up">
          <div class="card shadow-sm p-3 h-100 text-center">
            <h6 class="text-muted mb-2 fw-bold">Total Customers</h6>
            <p class="fs-3 fw-bold text-dark"><?= $data["allCostumer"]["allResult"]; ?></p>
          </div>
        </div>
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="card shadow-sm p-3 h-100 text-center">
            <h6 class="text-muted mb-2 fw-bold">Customer Bulan Ini</h6>
            <p class="fs-3 fw-bold text-dark"><?= $data["newCostumer"]["allResult"]; ?></p>
          </div>
        </div>
        <div class="col-md-12" data-aos="fade-up" data-aos-delay="200">
          <div class="card shadow-sm p-3 h-100 text-center">
            <h6 class="text-muted mb-2 fw-bold">Recent Customer</h6>
            <?php if ($data["recentCostumergg"]) : ?>
              <p class="fs-3 fw-bold text-dark mb-1">
                <?= $data["recentCostumergg"]["name"]; ?>
              </p>
              <small class="text-muted">
                Added by: <b><?= $data["recentCostumergg"]["added_by"]; ?></b>
              </small>
            <?php else : ?>
              <p class="fs-3 fw-bold text-secondary">Belum ada!</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row mt-3">
    <div class="col-lg-4 mt-3 mt-lg-0" data-aos="fade-up" data-aos-delay="300">
      <div class="card shadow-sm p-3 h-100 text-center">
        <h6 class="text-muted mb-2 fw-bold">Jumlah Manager Aktif</h6>
        <p class="fs-3 fw-bold pt-4 text-dark"><?= $data["jumlahUser"]["total_user"]; ?></p>
      </div>
    </div>
    <div class="col-lg-8 mt-3 mt-lg-0" data-aos="fade-up" data-aos-delay="400">
      <div class="card shadow-sm p-3 h-100">
        <h6 class="text-muted mb-3 fw-bold"><i class="bi bi-bar-chart-line-fill me-2"></i> Jumlah Customer per Manager</h6>
        <ul class="list-group list-group-flush">
          <?php if (!empty($data["jumlahManage"])): ?>
            <?php foreach ($data["jumlahManage"] as $manager): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                  <i class="bi bi-person-badge text-primary me-2"></i>
                  <strong><?= htmlspecialchars($manager["fullname"]); ?></strong>
                </div>
                <span class="badge bg-success rounded-pill fs-6 px-2">
                  <?= $manager["total_customer"]; ?> Customer
                </span>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="list-group-item text-center text-muted">Belum ada data manager</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>

  </div>

  <!-- Recent Activities -->
  <div class="card shadow-sm p-4 mt-4" data-aos="fade-up" data-aos-delay="500">
    <h5 class="fw-semibold mb-3">Recent Activities</h5>
    <ul class="list-group list-group-flush">
      <li class="list-group-item">User <b><?= $data["fullname"]; ?></b> just logged in.</li>
      <li class="list-group-item">New Customers <b><?= $data["recentCostumergg"] ? $data["recentCostumergg"]["name"] : "Belum ada!" ?></b> added.</li>
      <li class="list-group-item">Report for <?= date("F") ?> generated.</li>
    </ul>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const ctx = document.getElementById('costumerCharts').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?= json_encode(array_keys($data["chartData"])); ?>,
      datasets: [{
        label: 'Customer Baru',
        data: <?= json_encode(array_values($data["chartData"])); ?>,
        borderColor: 'rgba(0, 23, 58, 1)',
        backgroundColor: 'rgba(13,110,253,0.2)',
        tension: 0.3,
        fill: true
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: true,
          position: 'top'
        }
      }
    }
  });
</script>