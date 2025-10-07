<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman <?= $data["title"]; ?></title>
  <link rel="stylesheet" href="<?= BASE_URL; ?>/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="<?= BASE_URL; ?>/img/logo-nav.png" height="32" width="32">
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      font-family: "poppins", sans-serif;
    }

    .login-container {
      display: flex;
      flex: 1;
    }

    /* KIRI */
    .login-left {
      flex: 1;
      background: linear-gradient(to right, #021B79, #0575E6);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
      text-align: center;
      position: relative;
      opacity: 90%;
    }

    .logo-top {
      position: absolute;
      top: 30px;
      left: 30px;
    }

    .login-left h1 {
      font-size: 2.5rem;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .login-left p {
      font-size: 1.1rem;
      max-width: 500px;
    }

    .login-footer {
      position: absolute;
      bottom: 10px;
      left: 20px;
      font-size: 0.85rem;
      opacity: 0.8;
    }

    /* KANAN */
    .login-right {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #f0f2f5;
      padding: 20px;
      flex-direction: column;
    }

    .login-card {
      width: 100%;
      max-width: 400px;
      background: #fff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      animation: fadeInUp 0.6s ease;
      border-top: 2px solid #345f97ff;
    }

    .btn-primary {
      background-color: #1877f2;
      border: none;
      font-weight: bold;
    }

    .btn-primary:hover {
      background-color: #166fe5;
    }

    .badge:hover {
      transition: all .2s ease-in;
      transform: translateY(-2px) scale(1.1);
    }


    @keyframes fadeInUp {
      from {
        transform: translateY(20px);
        opacity: 0;
      }

      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    @media (max-width: 767.98px) {
      .login-left {
        display: none;
      }

      .login-footer {
        position: static;
        text-align: center;
        margin-top: 15px;
        color: #666;
      }
    }
  </style>
</head>

<body>
  <div class="login-container">
    <!-- KIRI -->
    <div class="login-left">
      <div class="d-flex align-items-center logo-top">
        <img src="<?= BASE_URL; ?>/img/logo-nav.png" alt="Logo" width="40" height="40" class="mb-3">
        <p class="ms-3 fs-4">IhwanAdli Com</p>
      </div>

      <p>
        Daftar sekarang untuk menggunakan sistem informasi modern, cepat, aman,
        dan memudahkan pengelolaan data harianmu.
      </p>

      <div class="login-footer mt-4">
        &copy; <?= date("Y"); ?> IhwanAdli Com. All rights reserved.
      </div>
    </div>

    <!-- KANAN -->
    <div class="login-right">
      <div class="login-card">

        <!-- Judul di mobile -->
        <div class="d-flex justify-content-center d-md-none mb-3">
          <img src="<?= BASE_URL ?>/img/logo-nav-dark.png" alt="Logo" width="40" height="40">
          <h2 class="fw-bold text-dark ms-2 mt-1">IhwanAdli Com</h2>
        </div>

        <h3 class="text-center mb-4">Register</h3>

        <?php if (isset($_SESSION['error'])): ?>
          <div class="alert alert-danger">
            <?= $_SESSION['error'];
            unset($_SESSION['error']); ?>
          </div>
        <?php elseif (isset($_SESSION['success'])) : ?>
          <div class="alert alert-success">
            <?= $_SESSION['success'];
            unset($_SESSION['success']); ?>
          </div>
        <?php endif; ?>

        <form action="<?= BASE_URL; ?>/register/store" method="POST">
          <div class="mb-3">
            <input type="text" class="form-control" name="fullname" placeholder="Your full name" required>
          </div>
          <div class="mb-3">
            <input type="text" class="form-control" name="username" placeholder="Username" required>
          </div>
          <div class="mb-3">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
          </div>
          <div class="mb-3">
            <input type="password" class="form-control" name="confirm" placeholder="Confirm Password" required>
          </div>
          <button type="submit" class="btn btn-primary w-100 my-3">Register</button>
        </form>

        <p class="text-center">
          Sudah punya akun? <a href="<?= BASE_URL; ?>/login" class="badge bg-primary text-decoration-none ms-1">Login</a>
        </p>

        <div class="login-footer d-md-none text-muted">
          &copy; <?= date("Y"); ?> IhwanAdli Com. All rights reserved.
        </div>
      </div>

      <div class="text-center mt-4">
        <a href="<?= BASE_URL; ?>" class="text-decoration-none text-secondary">
          <i class="bi bi-arrow-left-circle me-2"></i>Kembali ke Home
        </a>
      </div>
    </div>
  </div>
</body>

</html>