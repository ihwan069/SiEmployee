<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $data["title"]; ?></title>

  <link rel="icon" type="image/x-icon" href="<?= BASE_URL; ?>/img/logo-nav.png" height="32" width="32">

  <link rel="stylesheet" href="<?= BASE_URL; ?>/css/bootstrap.min.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= BASE_URL; ?>/css/style.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

  <style>
    body {
      font-family: "Poppins", sans-serif;
      background-color: #f4f6f9;
    }

    #customerTable thead th {
      font-weight: 600;
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      background: #f3f3f3ff;
      border-bottom: 2px solid #000000ff;
      color: #151515ff;
    }

    .dataTable,
    .dataTable th,
    .dataTable td {
      border: 1px solid #ccc;
    }

    .dataTable {
      border-collapse: collapse;
    }

    .dataTable th,
    .dataTable td {
      padding: 8px 12px;
    }

    .dataTable td:last-child {
      width: 80px;
      text-align: center;
      white-space: nowrap;
    }

    .dataTable td:last-child a {
      margin-right: 4px;
    }

    /* Isi tabel */
    #customerTable tbody td {
      color: #555;
      font-size: 14px;
      vertical-align: middle;
    }

    /* Hover baris */
    #customerTable tbody tr:hover {
      background-color: #eef6ff !important;
      transition: background 0.2s ease-in-out;
    }

    /* Pagination modern */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      border-radius: 6px !important;
      margin: 0 2px;
      padding: 6px 0;
      border: none !important;
      background: transparent !important;
      color: #131313ff !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background-color: #131313 !important;
      color: #fff !important;
      box-shadow: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: #e9ecef !important;
      color: #000 !important;
    }

    .dataTables_length label {
      font-weight: 500;
      color: #333;
    }

    .dataTables_length select {
      padding: 4px 25px !important;
      border-radius: 8px;
      background-color: #f8f9fa;
      border: 1px solid #ddd;
      transition: all 0.3s ease;
    }

    .dataTables_length select:hover {
      background-color: #fff;
      border-color: #131313;
      box-shadow: 0 0 6px rgba(14, 14, 14, 0.3);
    }

    .dataTables_filter input {
      transition: width 0.3s ease;
      width: 150px;
    }

    /* Efek transisi halus untuk baris tabel */
    #customerTable tbody tr {
      opacity: 0;
      transform: translateY(10px);
      transition: all 0.3s ease-in-out;
    }

    #customerTable tbody tr.show-row {
      opacity: 1;
      transform: translateY(0);
    }

    .img-thumb {
      max-width: 100%;
      cursor: zoom-in;
      transition: 0.3s;
    }

    .img-thumb:hover {
      transform: scale(1.05);
    }

    #modalImage {
      height: 80vh;
      width: 110vh;
      transition: transform 0.3s ease;
    }

    .but-modal {
      position: absolute;
      bottom: -38px;
      right: 45%;
      transform: translateX(45%);
    }

    .pt-6 {
      padding-top: 5.5rem;
    }

    .fade-up {
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.5s ease;
    }

    .fade-up.show {
      opacity: 1;
      transform: translateY(0);
    }

    /* Override DataTables */
    table.dataTable,
    table.dataTable th,
    table.dataTable td,
    .dataTables_wrapper {
      font-family: 'Poppins', sans-serif !important;
      font-size: 14px;
    }

    .hero {
      min-height: 100vh;
      background: #0575E6;
      background: -webkit-linear-gradient(to right, #021B79, #0575E6);
      background: linear-gradient(to right, #021B79, #0575E6);
      padding: 60px 0;
    }


    .cta {
      background: #0575E6;
      background: -webkit-linear-gradient(to right, #0a2dab, #0575E6);
      background: linear-gradient(to right, #0a2dab, #0575E6);
      padding: 60px 0;
    }

    .hero h1 {
      font-size: 3rem;
    }

    .hero p {
      font-size: 1.25rem;
      color: #f1f1f1;
    }

    .img-nav:hover {
      transform: rotate(-5deg);
      scale: 1.1;
      transition: transform 0.2s ease;
    }

    #mainNavbar {
      background-color: transparent !important;
      transition: background-color 0.4s ease, box-shadow 0.4s ease, backdrop-filter 0.4s ease;
    }

    .navbarl-scrolled {
      background-color: rgba(15, 15, 15, 0.6) !important;
      backdrop-filter: blur(30px);
      box-shadow: 0 2px 10px rgba(255, 255, 255, 0.1);
    }

    .details:hover .dts {
      color: #eeeeee;
    }

    .edits:hover .eds {
      color: #eeeeee;
    }

    .dels:hover .del {
      color: #eeeeee;
    }

    .dels,
    .details,
    .edits,
    .tmbData,
    .exExcel,
    .exPdf {
      position: relative;
      cursor: pointer;
    }

    .dels::after,
    .details::after,
    .edits::after,
    .exPdf::after,
    .exExcel::after,
    .tmbData::after {
      content: attr(data-tooltip);
      position: absolute;
      bottom: 125%;
      left: 50%;
      transform: translateX(-50%);
      background-color: #333;
      color: #fff;
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 12px;
      white-space: nowrap;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.2s ease;
      z-index: 1000;
    }

    .dels::before,
    .details::before,
    .edits::before,
    .exExcel::before,
    .exPdf::before,
    .tmbData::before {
      content: '';
      position: absolute;
      bottom: 115%;
      left: 50%;
      transform: translateX(-50%);
      border-width: 5px;
      border-style: solid;
      border-color: #333 transparent transparent transparent;
      opacity: 0;
      transition: opacity 0.2s ease;
      z-index: 1000;
    }

    .dels:hover::after,
    .details:hover::after,
    .edits:hover::after,
    .dels:hover::before,
    .details:hover::before,
    .edits:hover::before,
    .exPdf:hover::after,
    .exExcel:hover::after,
    .tmbData:hover::after,
    .exExcel:hover::before,
    .exPdf:hover::before,
    .tmbData:hover::before {
      opacity: 0.8;
    }

    .my-alert {
      padding: 12px 16px;
      margin: 10px 0;
      border-radius: 6px;
      position: relative;
      font-size: 15px;
    }

    .my-alert-success {
      background-color: #d1f7d6;
      border: 1px solid #34c759;
      color: #1c7c32;
    }

    .my-alert-danger {
      background-color: #fdd8d8;
      border: 1px solid #ff3b30;
      color: #8e1b13;
    }

    .nav-treeview .nav-icon {
      font-size: 0.6rem;
      color: #6c757d;
    }

    .nav-treeview .nav-link {
      padding-left: 2rem;
      font-size: 0.95rem;
    }

    .form-custom-border {
      border-top: 4px solid #555;
      border-radius: 5px;
    }

    .tabel-overflow {
      overflow: auto;
    }

    #box-ann {
      width: 250px;
    }

    .dropdown-menu li:hover {
      background-color: #f8f9fa;
    }

    .dropdown-menu {
      border-radius: 12px;
      overflow: hidden;
    }

    #announcementModal .modal-body {
      font-size: 0.95rem;
      line-height: 1.5;
    }

    #announcementModal h6 {
      font-size: 1.05rem;
    }

    @media only screen and (min-width: 876px) {
      .tabel-overflow {
        overflow: hidden;
      }

      #box-ann {
        width: 350px;
      }
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed" data-base-url="<?= BASE_URL; ?>">
  <?php $user = $data["user"]; ?>

  <div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button">
            <i class="bi bi-list"></i>
          </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
          <a href="<?= BASE_URL; ?>/dashboard" class="nav-link">Home</a>
        </li>

      </ul>

      <!-- photo lengkap -->
      <ul class="navbar-nav ms-auto me-md-5 align-items-center">

        <?php if ($_SESSION["role"] !== "admin"): ?>
          <!-- Notifikasi Pengumuman -->
          <li class="nav-item dropdown me-md-2">
            <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-megaphone-fill fs-5"></i>
              <?php if (!empty($data['announcements'])): ?>
                <span class="badge rounded-pill bg-danger" style="position: absolute; top:2px; right:2px;">
                  <?= count($data['announcements']); ?>
                </span>
              <?php endif; ?>
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="notifDropdown" id="box-ann">
              <li class="dropdown-header fw-bold text-primary"><i class="bi bi-megaphone-fill text-danger fs-6 me-2"></i>Pengumuman Terbaru</li>
              <li>
                <hr class="dropdown-divider">
              </li>

              <?php if (empty($data['announcements'])): ?>
                <li class="text-center text-muted py-3">Tidak ada pengumuman</li>
              <?php else: ?>
                <?php foreach ($data['announcements'] as $a): ?>
                  <li class="px-3 py-2 border-bottom">
                    <div class="fw-semibold"><?= htmlspecialchars($a['title']); ?></div>
                    <div class="small text-muted"><?= date('d M Y H:i', strtotime($a['create_at'])); ?></div>
                    <div class="small"><?= substr($a['message'], 0, 70); ?><?= strlen($a['message']) > 70 ? '...' : ''; ?>
                    </div>

                    <?php if (!empty($a['file_path'])): ?>
                      <?php
                      $fileExtension = pathinfo($a['file_path'], PATHINFO_EXTENSION);
                      $fileIcon = getFileIcon($fileExtension);
                      $fileName = basename($a['file_path']);
                      ?>
                      <a href="<?= BASE_URL . $a['file_path'] ?>"
                        class="btn btn-sm btn-outline-primary py-1 px-2 mt-1"
                        download
                        style="font-size: 0.75rem;">
                        <i class="bi <?= $fileIcon ?> me-1"></i>
                        Download Lampiran
                      </a>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
                <li>
                  <button class="dropdown-item text-center text-primary fw-bold"
                    data-bs-toggle="modal" data-bs-target="#announcementModal">
                    Lihat Semua
                  </button>
                </li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <li class="nav-item dropdown d-flex align-items-center">
          <!-- Trigger Dropdown -->
          <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">

            <?php if (!empty($user["photo"])) : ?>
              <img src="<?= BASE_URL . $user["photo"]; ?>"
                alt="Profile"
                class="rounded-circle me-2"
                style="width:35px; height:35px; object-fit:cover;">
            <?php else : ?>
              <i class="bi bi-person-circle fs-3 text-secondary me-2"></i>
            <?php endif; ?>

            <span class="fw-bold"><?= htmlspecialchars($user["fullname"]); ?></span>
          </a>

          <!-- Dropdown Menu -->
          <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userDropdown">
            <li>
              <a class="dropdown-item" href="<?= BASE_URL; ?>/settings">
                <i class="bi bi-gear me-2"></i> Settings
              </a>
            </li>
            <li>
              <a class="dropdown-item text-danger" href="<?= BASE_URL; ?>/login/logout">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
              </a>
            </li>
          </ul>
        </li>
      </ul>

    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4 ">
      <a href="<?= BASE_URL; ?>/dashboard" class="brand-link">
        <img src="<?= BASE_URL; ?>/img/logo-nav.png" alt="Logo" class="brand-image img-circle elevation-3">
        <span class="brand-text fw-light">IhwanAdli Com</span>
      </a>

      <div class="sidebar layout-fixed">
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
            <li class="nav-item">
              <a href="<?= BASE_URL; ?>/dashboard" class="nav-link <?= ($data["page"] == 'dashboard') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-house-door"></i>
                <p>Dashboard</p>
              </a>
            </li>
            <li class="nav-item has-treeview <?= ($data["page"] == 'customer' || $data["page"] == 'customer_add') ? 'menu-open' : '' ?>">
              <a href=" #" class="nav-link <?= ($data["page"] == 'customer' || $data["page"] == 'customer_add') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-box"></i>
                <p>
                  Customers
                  <i class="right bi bi-chevron-down"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="<?= BASE_URL; ?>/costumer" class="nav-link <?= ($data["page"] == 'customer') ? 'active' : '' ?>">
                    <i class="bi bi-boxes nav-icon"></i>
                    <p>All Customers</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?= BASE_URL; ?>/costumer/add" class="nav-link <?= ($data["page"] == 'customer_add') ? 'active' : '' ?>">
                    <i class="bi bi-person-bounding-box nav-icon"></i>
                    <p>Add Customer</p>
                  </a>
                </li>
              </ul>
            </li>

            <?php if ($_SESSION["role"] === "admin"): ?>
              <li class="nav-item has-treeview <?= ($data["page"] == 'users' || $data["page"] == 'user_add') ? 'menu-open' : '' ?>">
                <a href=" #" class="nav-link <?= ($data["page"] == 'users' || $data["page"] == 'user_add') ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-people"></i>
                  <p>
                    Manager
                    <i class="right bi bi-chevron-down"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="<?= BASE_URL; ?>/users" class="nav-link <?= ($data["page"] == 'users') ? 'active' : '' ?>">
                      <i class="bi bi-person-lines-fill nav-icon"></i>
                      <p>All Manager</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?= BASE_URL; ?>/users/addUser" class="nav-link <?= ($data["page"] == 'user_add') ? 'active' : '' ?>">
                      <i class="bi bi-person-fill-add nav-icon"></i>
                      <p>Add Manager</p>
                    </a>
                  </li>
                </ul>
              </li>
            <?php endif; ?>

            <!-- announcement -->
            <?php if ($_SESSION["role"] === "admin"): ?>
              <li class="nav-item has-treeview <?= ($data["page"] == 'announce' || $data["page"] == 'add_announce') ? 'menu-open' : '' ?>">
                <a href=" #" class="nav-link <?= ($data["page"] == 'announce' || $data["page"] == 'add_announce') ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-megaphone"></i>
                  <p>
                    Announcements
                    <i class="right bi bi-chevron-down"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="<?= BASE_URL; ?>/announcement" class="nav-link <?= ($data["page"] == 'announce') ? 'active' : '' ?>">
                      <i class="bi bi-speaker nav-icon"></i>
                      <p>All Announcement</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?= BASE_URL; ?>/announcement/addAnnounce" class="nav-link <?= ($data["page"] == 'add_announce') ? 'active' : '' ?>">
                      <i class="bi bi-journal-plus nav-icon"></i>
                      <p>Add Announcement</p>
                    </a>
                  </li>
                </ul>
              </li>
            <?php endif; ?>

            <li class="nav-item">
              <a href="<?= BASE_URL; ?>/settings" class="nav-link <?= ($data["page"] == 'settings') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-gear"></i>
                <p>Settings</p>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </aside>

    <!-- Modal Pengumuman -->
    <!-- <div class="modal fade" id="announcementModal" tabindex="-1" aria-labelledby="announcementModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content shadow rounded-3">
          <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="announcementModalLabel">
              <i class="bi bi-megaphone-fill me-2"></i>Daftar Pengumuman
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <?php if (empty($data['announcements'])): ?>
              <div class="text-center text-muted py-3">Tidak ada pengumuman</div>
            <?php else: ?>
              <?php foreach ($data['announcements'] as $a): ?>
                <div class="mb-4 border-bottom pb-3">
                  <h6 class="fw-bold text-primary"><?= htmlspecialchars($a['title']); ?></h6>
                  <div class="small text-muted mb-2">
                    Oleh: <?= htmlspecialchars($a['author']); ?> • <?= date('d M Y H:i', strtotime($a['create_at'])); ?>
                  </div>
                  <p class="mb-0"><?= nl2br(htmlspecialchars($a['message'])); ?></p>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div> -->

    <!-- Modal Pengumuman -->
    <div class="modal fade" id="announcementModal" tabindex="-1" aria-labelledby="announcementModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content shadow rounded-3">
          <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="announcementModalLabel">
              <i class="bi bi-megaphone-fill me-2"></i>Daftar Pengumuman
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <?php if (empty($data['announcements'])): ?>
              <div class="text-center text-muted py-3">Tidak ada pengumuman</div>
            <?php else: ?>
              <?php foreach ($data['announcements'] as $a): ?>
                <div class="mb-4 border-bottom pb-3">
                  <h6 class="fw-bold text-primary mb-2"><?= htmlspecialchars($a['title']); ?></h6>
                  <div class="small text-muted mb-2">
                    <i class="bi bi-person me-1"></i>Oleh: <?= htmlspecialchars($a['author']); ?> •
                    <i class="bi bi-clock me-1"></i><?= date('d M Y H:i', strtotime($a['create_at'])); ?>
                  </div>
                  <p class="mb-3"><?= nl2br(htmlspecialchars($a['message'])); ?></p>

                  <!-- Tampilkan File Lampiran -->
                  <?php if (!empty($a['file_path'])): ?>
                    <?php
                    $fileExtension = pathinfo($a['file_path'], PATHINFO_EXTENSION);
                    $fileIcon = getFileIcon($fileExtension);
                    $fileName = basename($a['file_path']);
                    $fileSize = file_exists(BASE_PATH . $a['file_path']) ?
                      formatFileSize(filesize(BASE_PATH . $a['file_path'])) : 'Unknown';
                    ?>
                    <div class="card bg-light border-0">
                      <div class="card-body py-2">
                        <div class="d-flex align-items-center justify-content-between">
                          <div class="d-flex align-items-center">
                            <i class="bi <?= $fileIcon ?> fs-4 text-secondary me-3"></i>
                            <div>
                              <div class="fw-semibold small"><?= htmlspecialchars($fileName) ?></div>
                              <div class="text-muted extra-small"><?= strtoupper($fileExtension) ?> • <?= $fileSize ?></div>
                            </div>
                          </div>
                          <a href="<?= BASE_URL . $a['file_path'] ?>"
                            class="btn btn-primary btn-sm"
                            download
                            title="Download File">
                            <i class="bi bi-download me-1"></i>Download
                          </a>
                        </div>
                      </div>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>


    <!-- Content Wrapper -->
    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">