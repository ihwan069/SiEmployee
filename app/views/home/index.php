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
      padding: 0;
      margin: 0;
      scroll-behavior: smooth;
      font-family: "poppins", sans-serif;
      overflow-x: hidden;
      width: 100%;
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

    .hero-container {
      width: 100%;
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

    #mainNavbar-light {
      background-color: transparent !important;
      transition: background-color 0.4s ease, box-shadow 0.4s ease, backdrop-filter 0.4s ease;
    }

    .navbar-scrolled {
      background-color: rgba(255, 255, 255, 0.6) !important;
      backdrop-filter: blur(30px);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    #mainNavbar-light.navbar-scrolled {
      background: #fff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    #mainNavbar-light .nav-link {
      color: #fff;
      transition: color 0.3s ease-in-out;
    }

    #mainNavbar-light.navbar-scrolled .nav-link {
      color: #111;
    }

    .why {
      background: linear-gradient(135deg, #a0cfffff, #fffcc6ff);
    }

    .why .card {
      border-radius: 16px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .why .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    .service-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border-radius: 1rem;
    }

    .service-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .collapse-blur {
      box-sizing: border-box;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(10px);
      width: 100%;
      padding-left: 1.5rem;
    }

    /* to top button */
    #to-top {
      transition: all 0.3s ease;
    }

    #to-top:hover {
      transform: scale(1.1);
      transform: translateY(-5px);
      opacity: 0.9;
    }

    .navbar .nav-link {
      position: relative;
      transition: color 0.3s ease;
    }

    .navbar .nav-link:hover {
      color: #fde10d !important;
    }

    .navbar .nav-link::after {
      content: "";
      position: absolute;
      left: 50%;
      bottom: 5px;
      width: 0%;
      height: 2px;
      background-color: #fde10d;
      transition: width 0.3s ease;
      transform: translateX(-50%);
    }

    .navbar .nav-link:hover::after {
      width: 75%;
    }

    .hero-title {
      font-size: 3rem;
      line-height: 1.3;
      margin-bottom: 1rem;
      font-weight: bold;
    }

    .hero-subtitle {
      font-size: 1.25rem;
      margin-bottom: 2rem;
    }

    /* Style untuk tombol dengan Style 2 (Gradient) */
    .btns {
      padding: 8px 18px;
      border: none;
      border-radius: 50px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      min-width: 120px;
      position: relative;
      overflow: hidden;
    }

    .btns:after {
      content: '';
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: -100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: 0.5s;
    }

    .btns:hover:after {
      left: 100%;
    }

    /* Style 2 - Gradient */
    .style-2.login-btn {
      background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
      color: #333;
      box-shadow: 0 4px 12px rgba(255, 154, 158, 0.4);
    }

    .style-2.login-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(255, 154, 158, 0.6);
      background: linear-gradient(135deg, #ff7b81 0%, #f8c0af 100%);
    }

    .style-2.signup-btn {
      background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
      color: #333;
      box-shadow: 0 4px 12px rgba(161, 196, 253, 0.4);
      border: none;
    }

    .style-2.signup-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(161, 196, 253, 0.6);
      background: linear-gradient(135deg, #8bb5fc 0%, #aedffa 100%);
    }

    .btnhero {
      padding: 10px 24px;
      border: none;
      border-radius: 50px;
      font-size: 20px;
      font-weight: 800;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      min-width: 120px;
      position: relative;
      overflow: hidden;
    }

    .btnhero:after {
      content: '';
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: -100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: 0.5s;
    }

    .btnhero:hover:after {
      left: 100%;
    }

    /* Style Warning (Bootstrap Warning Color) */
    .style-warning {
      background: linear-gradient(135deg, #ffc107 0%, #ffca2c 100%);
      color: #000 !important;
      box-shadow: 0 4px 12px rgba(255, 193, 7, 0.4);
      border: none;
    }

    .style-warning:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(255, 193, 7, 0.6);
      background: linear-gradient(135deg, #e0a800 0%, #ffc107 100%);
      color: #000 !important;
      text-decoration: none;
    }

    /* Responsive styling */
    .navbar-nav .nav-item {
      display: flex;
      gap: 12px;
    }

    /* === CARD HOVER WITH SHINE EFFECT === */
    .card-hover {
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
      border: none !important;
      cursor: pointer;
    }

    .card-hover::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg,
          transparent,
          rgba(255, 255, 255, 0.6),
          transparent);
      transition: left 0.7s ease;
      z-index: 1;
    }

    .card-hover:hover::before {
      left: 100%;
    }

    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2) !important;
    }

    /* Different shadow colors based on card content */
    .card-hover .text-primary~h5 {
      /* Card dengan icon primary */
      transition: color 0.3s ease;
    }

    .card-hover:hover .text-primary~h5 {
      color: #0d6efd !important;
    }

    .card-hover .text-success~h5 {
      /* Card dengan icon success */
      transition: color 0.3s ease;
    }

    .card-hover:hover .text-success~h5 {
      color: #198754 !important;
    }

    .card-hover .text-warning~h5 {
      /* Card dengan icon warning */
      transition: color 0.3s ease;
    }

    .card-hover:hover .text-warning~h5 {
      color: #ffc107 !important;
    }

    .card-hover .text-danger~h5 {
      transition: color 0.3s ease;
    }

    .card-hover:hover .text-danger~h5 {
      color: #c6150cff !important;
    }

    .card-hover .text-info~h5 {

      transition: color 0.3s ease;
    }

    .card-hover:hover .text-info~h5 {
      color: #00c3ddff !important;
    }

    @media (max-width: 991.98px) {
      .navbar .nav-link::after {
        display: none;
      }

      .navbar .nav-link:hover {
        color: #fde10d !important;
      }

      .hero-title {
        font-size: 2rem;
        text-align: center;
        font-weight: bold;
      }

      .hero-subtitle {
        font-size: 1rem;
        text-align: center;
      }

      .navbar-nav .nav-item {
        flex-direction: row;
      }

      .btns {
        padding: 12px 28px;
        font-size: 15px;
        min-width: 130px;
      }

      .btnhero {
        padding: 12px 24px;
        font-size: 14px;
        min-width: 100px;
      }
    }
  </style>
</head>

<body data-base-url="<?= BASE_URL; ?>">
  <nav id="mainNavbar-light" class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">

      <a class="navbar-brand" href="<?= BASE_URL; ?>">
        <img id="navLogo" src="<?= BASE_URL; ?>/img/logo-nav.png" alt="logo" width="55" height="55" class="img-nav">
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown"
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse pt-3 pt-lg-0" id="navbarNavDropdown">
        <ul class="navbar-nav ms-auto gap-md-4">
          <li class="nav-item">
            <a class="nav-link" href="#services">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#whys">Why Us?</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#gallery">Photos</a>
          </li>
        </ul>

        <ul class="navbar-nav ms-auto mt-3 mt-md-0 ms-md-5">
          <li class="nav-item">
            <a class="btns style-2 login-btn" href="<?= BASE_URL; ?>/login">Login<i class="bi bi-box-arrow-in-right ms-1"></i></a>
            <a class="btns style-2 signup-btn" href="<?= BASE_URL; ?>/register">Sign up<i class="bi bi-person-plus ms-1"></i></a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="hero-container">
    <section class="hero d-flex align-items-center">
      <div class="container">
        <div class="row align-items-center">
          <!-- Kolom Kiri -->
          <div class="col-lg-6 text-white pt-lg-0 pt-5" data-aos="fade-right">
            <h1 class="hero-title">
              Manage your Bussiness with <span class="text-warning">IhwanAdli</span> Company!
            </h1>
            <p class="hero-subtitle">
              Kelola data customer dengan mudah dan cepat di website ini.
            </p>
            <div class="text-center text-md-start">
              <a href="<?= BASE_URL; ?>/costumer"
                class="btnhero style-warning"
                data-bs-toggle="tooltip"
                data-bs-placement="bottom"
                title="Lihat Customer">
                Lihat Data Customer <i class="bi bi-people-fill ms-2"></i>
              </a>
            </div>
          </div>

          <!-- Kolom Kanan -->
          <div class="col-lg-6 text-center pt-lg-0 pt-5" data-aos="fade-left">
            <img src="<?= BASE_URL; ?>/img/hero-img.svg"
              alt="Ilustrasi Hero"
              class="img-fluid">
          </div>
        </div>
      </div>
    </section>
  </div>


  <div id="infoAlert"
    class="alert alert-info shadow-sm fade show position-fixed m-3"
    role="alert" style="z-index: 1080; top: 90px; right: 20px;">
    <i class="bi bi-info-circle-fill"></i>
    Ada <?= $data["newCostumer"]["allResult"]; ?> customer baru bulan ini.
  </div>

  <!-- Main Content -->
  <div class="container my-5 py-5" id="services">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="fw-bold">Our Services</h2>
      <p class="text-muted">Layanan modern yang kami tawarkan untuk membantu bisnis dan kebutuhan digital Anda.</p>
    </div>

    <div class="row g-4">
      <div class="col-lg-8 col-md-12" data-aos="fade-up" data-aos-delay="100">
        <div class="card border-0 shadow h-100 service-card card-hover">
          <div class="card-body text-center p-5">
            <i class="bi bi-code-slash text-primary display-5 mb-3"></i>
            <h4 class="fw-semibold">Web Development</h4>
            <p class="text-muted">Pembuatan website modern & responsif dengan teknologi terbaru seperti PHP, Laravel, dan React.</p>
            <a href="#" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalWebDev">Learn More</a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="card border-0 shadow h-100 service-card card-hover">
          <div class="card-body text-center p-4">
            <i class="bi bi-shield-lock-fill text-success display-5 mb-3"></i>
            <h5 class="fw-semibold">Cyber Security</h5>
            <p class="text-muted">Solusi keamanan siber untuk melindungi data dan sistem bisnis Anda.</p>
            <a href="#" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalCyber">Learn More</a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="card border-0 shadow h-100 service-card card-hover">
          <div class="card-body text-center p-4">
            <i class="bi bi-graph-up-arrow text-warning display-4 mb-3"></i>
            <h5 class="fw-semibold">Data Analytics</h5>
            <p class="text-muted">Analisis data untuk membantu pengambilan keputusan strategis.</p>
            <a href="#" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalAnalytics">Learn More</a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="card border-0 shadow h-100 service-card card-hover">
          <div class="card-body text-center p-4">
            <i class="bi bi-phone-fill text-danger display-4 mb-3"></i>
            <h5 class="fw-semibold">Mobile App</h5>
            <p class="text-muted">Pengembangan aplikasi mobile Android & iOS untuk mendukung transformasi digital Anda.</p>
            <a href="#" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalMobile">Learn More</a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
        <div class="card border-0 shadow h-100 service-card card-hover">
          <div class="card-body text-center p-4">
            <i class="bi bi-cloud-check-fill text-info display-4 mb-3"></i>
            <h5 class="fw-semibold">Cloud Solutions</h5>
            <p class="text-muted">Implementasi layanan cloud untuk integrasi dan efisiensi bisnis.</p>
            <a href="#" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalCloud">Learn More</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- modal -->
  <!-- Modal Data Analytics -->
  <div class="modal fade modal-services" id="modalWebDev" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-code-slash text-primary me-2"></i> Web Development</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Kami membangun website modern, cepat, dan responsif dengan PHP, Laravel, dan React. Fokus pada pengalaman pengguna dan performa tinggi.</p>
          <ul>
            <li>Custom Website</li>
            <li>E-Commerce</li>
            <li>Landing Page & Company Profile</li>
            <li>Integrasi API & Database</li>
          </ul>

          <!-- Tambahkan Video YouTube -->
          <div class="ratio ratio-16x9 mt-3">
            <iframe
              src="https://www.youtube.com/embed/zQnBQ4tB3ZA?si=_WIbNu8ZGfBZhjcz"
              title="YouTube video player"
              allowfullscreen>
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-services" id="modalCyber" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-shield-lock-fill text-success me-2"></i> Cyber Security</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Kami menyediakan solusi keamanan siber untuk melindungi data dan sistem Anda.</p>
          <ul>
            <li>Pemeriksaan keamanan sistem (Pentest)</li>
            <li>Proteksi data sensitif</li>
            <li>Firewall & Monitoring</li>
            <li>Edukasi keamanan untuk tim Anda</li>
          </ul>

          <!-- Tambahkan Video YouTube -->
          <div class="ratio ratio-16x9 mt-3">
            <iframe
              src="https://www.youtube.com/embed/Q2W_nNdReXM?si=l7HmRS2g0SPEfhi_"
              title="YouTube video player"
              allowfullscreen>
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-services" id="modalAnalytics" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-graph-up-arrow text-warning me-2"></i> Data Analytics</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Analisis data membantu bisnis Anda mengambil keputusan lebih tepat.</p>
          <ul>
            <li>Visualisasi data interaktif</li>
            <li>Business Intelligence (BI)</li>
            <li>Prediksi berbasis Machine Learning</li>
            <li>Laporan custom sesuai kebutuhan</li>
          </ul>

          <!-- Tambahkan Video YouTube -->
          <div class="ratio ratio-16x9 mt-3">
            <iframe
              src="https://www.youtube.com/embed/rGx1QNdYzvs?list=PLUaB-1hjhk8FE_XZ87vPPSfHqb6OcM0cF"
              title="YouTube video player"
              allowfullscreen>
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Mobile App -->
  <div class="modal fade modal-services" id="modalMobile" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-phone-fill text-danger me-2"></i> Mobile App</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Kami kembangkan aplikasi Android & iOS untuk mendukung digitalisasi bisnis.</p>
          <ul>
            <li>Aplikasi E-commerce</li>
            <li>Aplikasi Edukasi</li>
            <li>Aplikasi Sosial & Komunitas</li>
            <li>Integrasi API & Backend</li>
          </ul>

          <!-- Tambahkan Video YouTube -->
          <div class="ratio ratio-16x9 mt-3">
            <iframe
              src="https://www.youtube.com/embed/c-I5S_zTwAc?si=bbcDpERdRVVVnAJu"
              title="YouTube video player"
              allowfullscreen>
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal cloud -->
  <div class="modal fade modal-services" id="modalCloud" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-cloud-check-fill text-info me-2"></i> Cloud Solutions</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Layanan cloud membantu bisnis lebih efisien dan mudah diakses.</p>
          <ul>
            <li>Cloud Hosting & Server</li>
            <li>Backup & Recovery</li>
            <li>Integrasi Sistem</li>
            <li>DevOps & CI/CD Pipeline</li>
          </ul>

          <!-- Tambahkan Video YouTube -->
          <div class="ratio ratio-16x9 mt-3">
            <iframe
              src="https://www.youtube.com/embed/N0SYCyS2xZA?si=K_6JtZe_-ESfnO95"
              title="YouTube video player"
              allowfullscreen>
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Stats -->
  <div class="container my-5 pb-5">
    <div class="container my-5">
      <div class="row g-4 text-center">
        <!-- Total Customer -->
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
          <div class="stat-card h-100">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
              <i class="bi bi-people"></i>
            </div>
            <h5 class="mt-3 fw-semibold">Total Customer</h5>
            <p class="display-6 fw-bold mb-0 counter" data-target="<?= $data["allCostumer"]["allResult"]; ?>">0</p>
          </div>
        </div>

        <!-- Customer Baru -->
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
          <div class="stat-card h-100">
            <div class="stat-icon bg-success bg-opacity-10 text-success">
              <i class="bi bi-calendar-check"></i>
            </div>
            <h5 class="mt-3 fw-semibold">Customer Baru Bulan Ini</h5>
            <p class="display-6 fw-bold mb-0 counter" data-target="<?= $data["newCostumer"]["allResult"]; ?>">0</p>
          </div>
        </div>

        <!-- Bisa tambah satu lagi kalau perlu -->
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
          <div class="stat-card h-100">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
              <i class="bi bi-star-fill"></i>
            </div>
            <h5 class="mt-3 fw-semibold">Customer Loyal</h5>
            <p class="display-6 fw-bold mb-0 counter" data-target="125">0</p>
          </div>
        </div>
      </div>
    </div>

    <div class="row align-items-center">
      <!-- statistik chart -->
      <h3 class="mb-3" data-aos="fade-right"></i>Statistik Customer</h3>

      <!-- Kolom Chart -->
      <div class="col-md-6" data-aos="fade-right">
        <div class="card p-3">
          <canvas id="costumerChart" height="200"></canvas>
        </div>
      </div>
      <!-- Kolom Penjelasan -->
      <div class="col-md-6 mt-4 mt-md-0" data-aos="fade-right" data-aos-delay="200">
        <h4 class="fw-normal">Ringkasan Hasil</h4>
        <p class="text-muted">
          Grafik di samping menampilkan <strong>jumlah customer baru</strong> per bulan.
          Dari data terlihat adanya peningkatan signifikan pada bulan <span class="text-warning">September</span>,
          sedangkan bulan <span class="text-warning">Februari</span> mengalami penurunan.
        </p>
        <div class="alert alert-info" role="alert">
          <i class="bi bi-lightbulb-fill text-warning"></i> Insight: Gunakan momen kenaikan bulan Agustus sebagai acuan untuk strategi promosi.
        </div>
      </div>

    </div>

    <!-- Recent Customers -->
    <div class="my-5 pb-5">
      <h3 class="mb-3" data-aos="fade-right">Customer Terbaru</h3>
      <div class="table-responsive">
        <table class="table table-hover align-middle" data-aos="fade-up">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Nomor Handphone</th>
              <th>Email</th>
              <th>Bergabung</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data["recentCostumer"] as $index => $cust): ?>
              <tr>
                <td><?= $index + 1; ?></td>
                <td><?= $cust["name"]; ?>
                  <?php if ($index === 0): ?>
                    <span class="badge bg-warning ms-2">Baru</span>
                  <?php endif; ?>
                </td>
                <td><?= $cust["phone"]; ?></td>
                <td><?= $cust["email"]; ?></td>
                <td><?= date('d M Y', strtotime($cust["joindate"])); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <div class="hero-container">
    <!-- Why Page -->
    <section class="why py-5" id="whys">
      <div class="container">
        <div class="text-center mb-5" data-aos="fade-down">
          <h2 class="fw-bold ">Why <span class="text-warning">IhwanAdli?</span></h2>
          <p class="text-muted">Kenapa harus menggunakan aplikasi web kami untuk mengelola data customer?</p>
        </div>
        <div class="row g-4">
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card border-0 shadow-sm h-100 p-4 text-center card-hover">
              <div class="mb-3 text-primary fs-1"><i class="bi bi-lightning-charge-fill"></i></div>
              <h5 class="fw-bold">Cepat & Efisien</h5>
              <p class="text-muted">Proses pengelolaan data jadi lebih singkat dengan fitur modern dan user-friendly.</p>
            </div>
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card border-0 shadow-sm h-100 p-4 text-center card-hover">
              <div class="mb-3 text-success fs-1"><i class="bi bi-shield-check"></i></div>
              <h5 class="fw-bold">Aman & Terpercaya</h5>
              <p class="text-muted">Data customer tersimpan aman dengan enkripsi & sistem keamanan yang terjamin.</p>
            </div>
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card border-0 shadow-sm h-100 p-4 text-center card-hover">
              <div class="mb-3 text-warning fs-1"><i class="bi bi-people-fill"></i></div>
              <h5 class="fw-bold">Mudah Digunakan</h5>
              <p class="text-muted">Antarmuka simpel dan ramah pengguna, bisa digunakan bahkan oleh pemula.</p>
            </div>
          </div>
        </div>

        <!-- Bandingkan dengan cara lama -->
        <div class="row align-items-center my-5">
          <div class="col-lg-6" data-aos="fade-right">
            <img src="<?= BASE_URL; ?>/img/why-business-plan.svg" alt="Kenapa Pilih Kami" class="img-fluid">
          </div>
          <div class="col-lg-6" data-aos="fade-left">
            <h3 class="fw-bold mb-3">Daripada Cara Lama, Lebih Baik Pakai <span class="text-primary">IhwanAdli</span> Company!</h3>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-x-circle-fill text-danger me-2"></i> Ribet pakai Excel manual</li>
              <li class="mb-2"><i class="bi bi-x-circle-fill text-danger me-2"></i> Data sering hilang / tidak terorganisir</li>
              <li class="mb-2"><i class="bi bi-x-circle-fill text-danger me-2"></i> Sulit dicari saat butuh cepat</li>
            </ul>
            <ul class="list-unstyled mt-3">
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Semua data tersimpan otomatis</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Bisa diakses dari mana saja</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Tampilan modern & interaktif</li>
            </ul>
          </div>
        </div>

        <div class="text-center mt-5" data-aos="zoom-in">
          <h4 class="fw-bold mb-3">Siap untuk mengelola data customer dengan lebih baik?</h4>
          <a href="<?= BASE_URL; ?>/costumer" class="btnhero style-warning" data-bs-toggle="tooltip"
            data-bs-placement="bottom"
            title="Mulai Sekarang">
            Mulai Sekarang <i class="bi bi-arrow-right-circle ms-2"></i>
          </a>
        </div>
      </div>
    </section>
  </div>

  <!-- Galery Foto -->
  <div class="container my-5 py-3" id="gallery">
    <div class="container my-5">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="fw-bold">Gallery Photos</h2>
        <p class="text-muted">Semua foto customer di abadikan.</p>
      </div>
      <div class="row g-3">
        <?php
        $allImages = 8;
        for ($i = 1; $i <= $allImages; $i++) :
        ?>
          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="<?= $i * 50 ?>">
            <img src="<?= BASE_URL; ?>/img/crs<?= $i ?>.jpg"
              alt="gambar <?= $i ?>"
              class="img-thumbnail img-thumb"
              data-bs-toggle="modal"
              data-bs-target="#imageModal"
              data-bs-img="<?= BASE_URL; ?>/img/crs<?= $i ?>.jpg">
          </div>
        <?php endfor; ?>
      </div>
    </div>

    <!-- Modal zoom img -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
          <div class="modal-body p-0 text-center position-relative">
            <img src="" alt="preview" id="modalImage" class="img-fluid rounded shadow">

            <!-- btn Controls -->
            <div class="controls m-3 d-flex flex-row gap-3 but-modal">
              <button id="zoomIn" class="btn btn-lg btn-secondary rounded-circle d-flex align-items-center justify-content-center opacity-75" style="width:45px; height:45px;"><i class="bi bi-zoom-in"></i></button>
              <button id="zoomOut" class="btn btn-lg btn-secondary rounded-circle d-flex align-items-center justify-content-center  opacity-75" style="width:45px; height:45px;"><i class="bi bi-zoom-out"></i></button>
              <button id="resetZoom" class="btn btn-lg btn-warning rounded-circle d-flex align-items-center justify-content-center  opacity-75" style="width:45px; height:45px;"><i class="bi bi-arrow-clockwise"></i></button>
              <button id="closeModal" class="btn btn-lg btn-danger rounded-circle d-flex align-items-center justify-content-center opacity-75" style="width:45px; height:45px;"><i class="bi bi-x"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <a id="to-top"
      href="<?= BASE_URL; ?>/#"
      class="btn btn-warning d-none align-items-center justify-content-center position-fixed rounded-circle shadow"
      style="bottom: 1.5rem; right: 1.5rem; width: 3rem; height: 3rem; z-index: 9999;"
      aria-label="Back to top">
      <i class="bi bi-chevron-double-up text-white fs-4"></i>
    </a>

  </div>

  <script>
    document.querySelectorAll(".modal-services").forEach(modal => {
      modal.addEventListener("hidden.bs.modal", function() {
        const iframes = modal.querySelectorAll("iframe");
        iframes.forEach(tagIframe => {
          tagIframe.src = tagIframe.src;
        });
      });
    });
  </script>

  <!-- library chart bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- chart js -->
  <script>
    const ctx = document.getElementById('costumerChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode(array_keys($data["chartData"])); ?>,
        datasets: [{
          label: 'Customer Baru',
          data: <?= json_encode(array_values($data["chartData"])); ?>,
          borderColor: '#0d6efd',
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

    document.addEventListener("DOMContentLoaded", function() {
      setTimeout(function() {
        const alertBox = document.getElementById("infoAlert");
        if (alertBox) {
          alertBox.classList.remove("show");
          alertBox.addEventListener('transitionend', () => alertBox.remove());
        }
      }, 4000);

      const navbarLight = document.getElementById("mainNavbar-light");
      const navLogo = document.getElementById("navLogo");
      const navDrop = document.getElementById("navbarNavDropdown");
      const navbarToggler = document.querySelector(".navbar-toggler");
      const toTop = document.getElementById("to-top");

      window.addEventListener("scroll", () => {
        if (window.scrollY > 50) {
          navbarLight.classList.add("navbar-scrolled");
          navbarLight.classList.remove("navbar-dark");
          navLogo.src = "<?= BASE_URL; ?>/img/logo-nav-dark.png";
          toTop.classList.remove("d-none");
          toTop.classList.add("d-flex");
        } else {
          navbarLight.classList.add("navbar-dark");
          navbarLight.classList.remove("navbar-scrolled");
          navLogo.src = "<?= BASE_URL; ?>/img/logo-nav.png";
          toTop.classList.remove("d-flex");
          toTop.classList.add("d-none");
        }
      });

      document.addEventListener("click", (e) => {
        if (
          window.innerWidth < 992 &&
          navDrop.classList.contains("show") &&
          !navDrop.contains(e.target) &&
          !navbarToggler.contains(e.target)
        ) {
          bootstrap.Collapse.getInstance(navDrop).hide();
        }
      });

      window.addEventListener("scroll", () => {
        if (window.innerWidth < 992 && navDrop.classList.contains("show")) {
          bootstrap.Collapse.getInstance(navDrop).hide();
        }
      });

      navDrop.addEventListener("show.bs.collapse", () => {
        if (window.scrollY < 50 && window.innerWidth < 992) {
          navDrop.classList.add("collapse-blur");
        }

      });

      navDrop.addEventListener("hide.bs.collapse", () => {
        if (window.scrollY < 50 && window.innerWidth < 992) {
          setTimeout(() => {
            navDrop.classList.remove("collapse-blur");
          }, 600);
        }
      });

      window.addEventListener("resize", () => {
        if (window.innerWidth >= 992) {
          const bsCollapse = bootstrap.Collapse.getInstance(navDrop);
          if (bsCollapse) {
            bsCollapse.hide();
          }
          navDrop.classList.remove("collapse-blur");
        }
      });
    });
  </script>

  <!-- scale img modal -->
  <script>
    const imageModal = document.getElementById("imageModal");
    const modalImage = document.getElementById("modalImage");

    let scale = 1;

    imageModal.addEventListener("show.bs.modal", function(event) {
      const trigger = event.relatedTarget;
      const imgSrc = trigger.getAttribute("data-bs-img");
      modalImage.setAttribute("src", imgSrc);
      scale = 1;
      modalImage.style.transform = `scale(${scale})`;
    });

    document.getElementById("zoomIn").addEventListener("click", () => {
      scale += 0.1;
      modalImage.style.transform = `scale(${scale})`;
    });

    document.getElementById("zoomOut").addEventListener("click", () => {
      if (scale > 0.2) {
        scale -= 0.1;
        modalImage.style.transform = `scale(${scale})`;
      }
    });

    document.getElementById("resetZoom").addEventListener("click", () => {
      scale = 1;
      modalImage.style.transform = `scale(${scale})`;
    });

    document.getElementById("closeModal").addEventListener("click", () => {
      const modalInstance = bootstrap.Modal.getInstance(imageModal);
      modalInstance.hide();
    });
  </script>

  <script>
    // Function untuk animasi counter
    function animateCounter(element, target, duration = 2000) {
      let current = 0;
      const increment = target / (duration / 60);

      const updateCounter = () => {
        current += increment;
        if (current < target) {
          element.textContent = Math.round(current);
          requestAnimationFrame(updateCounter);
        } else {
          element.textContent = target;

          // Tambah efek setelah selesai count
          element.style.textShadow = '0 0 15px rgba(14, 14, 175, 0.4)';
          setTimeout(() => {
            element.style.textShadow = 'none';
          }, 1000);
        }
      };
      updateCounter();
    }

    // Observer untuk trigger saat scroll
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const counter = entry.target;
          const targetNumber = parseInt(counter.getAttribute('data-target'));

          setTimeout(() => {
            animateCounter(counter, targetNumber);
          }, 300);
          counterObserver.unobserve(counter);
        }
      });
    }, {
      threshold: 0.5,
      rootMargin: '0px 0px -50px 0px'
    });

    // Jalankan saat DOM ready
    document.addEventListener('DOMContentLoaded', function() {
      const counters = document.querySelectorAll('.counter');

      counters.forEach(counter => {
        counterObserver.observe(counter);
      });
    });
  </script>