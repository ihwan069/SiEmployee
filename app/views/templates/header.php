<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Halaman <?= $data["title"] ?></title>
  <link rel="stylesheet" href="<?= BASE_URL; ?>/css/bootstrap.min.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <link rel="icon" type="image/x-icon" href="<?= BASE_URL; ?>/img/logo-nav.png" height="32" width="32">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL; ?>/css/style.css">

  <style>
    html,
    body {
      scroll-behavior: smooth;
      font-family: "poppins", sans-serif;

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
  </style>
</head>

<body data-base-url="<?= BASE_URL; ?>">

  <nav id="mainNavbar" class="navbar navbar-expand-lg fixed-top navbar-light shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="<?= BASE_URL; ?>">
        <img src="<?= BASE_URL; ?>/img/logo-nav-dark.png" alt="logo" width="55" height="55" class="img-nav">
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown"
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse pt-3 pt-md-0" id="navbarNavDropdown">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="<?= BASE_URL; ?>">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL; ?>/costumer">Costumer</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              Me
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= BASE_URL; ?>/about">About</a></li>
              <li><a class="dropdown-item" href="<?= BASE_URL; ?>/contact">Contact</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>