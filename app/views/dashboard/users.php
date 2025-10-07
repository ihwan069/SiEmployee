<h2 class="m-2 fw-bold">Welcome, <?= $data["fullname"]; ?><i class="bi bi-cup-hot ms-2"></i></h2>
</div>
</div>

<section class="content container-fluid p-4">

  <div class="row">
    <div class="col-md-6 mb-3">
      <div class="card p-3 shadow-sm form-custom-border">
        <h5>My Customers</h5>
        <p class="fs-4 fw-bold text-primary"><?= $data["myCostumerCount"]["total"]; ?></p>
      </div>
    </div>
    <div class="col-md-6 mb-3">
      <div class="card p-3 shadow-sm form-custom-border">
        <h5>Recent Customer</h5>
        <p class="fs-4 fw-bold text-success">
          <?= $data["myRecentCostumer"] ? $data["myRecentCostumer"]["name"] : "Belum ada!" ?>
        </p>
      </div>
    </div>
  </div>

  <div class="card p-4 shadow-sm mt-4">
    <h5>Recent Activities</h5>
    <ul>
      <li>Welcome back <b><?= $data["fullname"]; ?></b>.</li>
      <li>
        <?= $data["myRecentCostumer"]
          ? "Last customer added: <b>" . $data["myRecentCostumer"]["name"] . "</b>"
          : "You haven't added any customers yet." ?>
      </li>
      <li>Check your progress this month <i class="bi bi-rocket-takeoff text-danger"></i></li>
    </ul>
  </div>
</section>