<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman Update Password</title>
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

    /* Responsif */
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

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow-sm p-4">


          <div class="row mb-4">
            <div class="col-md-12 border-bottom">
              <h4 class="fw-bold">Reset Password</h4>
            </div>
          </div>

          <div class="mb-3">
            <?php if (isset($_SESSION['flasher'])) : ?>

              <div class="alert my-alert my-alert-<?= $_SESSION['flasher']['type']; ?> d-flex align-items-center" id="flash-alert">
                <i class="bi <?= ($_SESSION['flasher']['type'] === 'success') ? 'bi-check-circle-fill' : 'bi-x-circle-fill'; ?> me-2"></i>
                <span>
                  <strong><?= $_SESSION['flasher']['message']; ?></strong> <?= $_SESSION['flasher']['action']; ?>
                </span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php unset($_SESSION['flasher']); ?>
            <?php endif; ?>
          </div>

          <form action="<?= BASE_URL ?>/auth/updatePassword" method="POST">
            <input type="hidden" name="token" value="<?= $data['token']; ?>">
            <div class="mb-3">
              <label for="password">New Password</label>
              <input type="password" id="password" name="password" class="form-control mt-2 mb-4" required autofocus autocomplete="new-password">
            </div>

            <div class="mb-3">
              <label for="confirm_password">Confirm new password</label>
              <input type="password" id="confirm_password" name="confirm_password" class="form-control mt-2 mb-4" required>
            </div>

            <div class="row pt-4">
              <div class="col-md-12 border-top pt-4">
                <div class="d-flex justify-content-end gap-2">
                  <a href="<?= BASE_URL ?>/auth/cancelReset/<?= $data['token']; ?>"
                    class="btn btn-secondary">Cancel</a>
                  <button type="submit" class="btn btn-success">Update Password</button>
                </div>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>


  <script src="<?= BASE_URL ?>/js/bootstrap.bundle.min.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
      });
    });
  </script>


</body>

</html>