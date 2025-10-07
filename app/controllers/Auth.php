<?php

class Auth extends Controller
{
  public function forgotPassword()
  {
    if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
      header("Location: " . BASE_URL . "/dashboard");
      exit;
    }

    $data["title"] = "Forgot password";

    $this->view("auth/forgot_password", $data);
  }

  public function sendReset()
  {
    if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
      header("Location: " . BASE_URL . "/dashboard");
      exit;
    }

    $username = $_POST['username'] ?? "";

    $user = $this->model("User_model")->getUserByUsername($username);

    if ($user) {

      $token = bin2hex(random_bytes(16));
      $expire = date("Y-m-d H:i:s", time() + 3600);

      $this->model("User_model")->setResetToken($user['user_id'], $token, $expire);

      $resetLink = BASE_URL . "/auth/resetPassword/" . $token;

      $_SESSION['flash'] = [
        "type" => "success",
        "message" => "Link reset password:",
        "action" => "<a href='$resetLink' class='text-primary fw-bold'>Klik disini</a>"
      ];
    } else {
      $_SESSION['flash'] = [
        "type" => "danger",
        "message" => "Gagal!",
        "action" => "User tidak ditemukan."
      ];
    }

    header("Location: " . BASE_URL . "/auth/forgotPassword");
    exit;
  }

  public function resetPassword($token)
  {
    $user = $this->model("User_model")->getUserByToken($token);

    if ($user || isset($_GET['status'])) {
      $data["token"] = $token;
      $this->view("auth/reset_password", $data);
    } else {
      $_SESSION['flash'] = [
        "type" => "danger",
        "message" => "Gagal!",
        "action" => "Token tidak valid atau sudah kadaluarsa."
      ];
      header("Location: " . BASE_URL . "/auth/forgotPassword");
      exit;
    }
  }

  public function cancelReset($token)
  {
    $user = $this->model("User_model")->getUserByToken($token);

    if ($user) {
      // kosongkan token biar gak bisa dipakai lagi
      $this->model("User_model")->setResetToken($user['user_id'], null, null);

      $_SESSION['flash'] = [
        "type" => "info",
        "message" => "Dibatalkan",
        "action" => "Reset password telah dibatalkan."
      ];
    }

    header("Location: " . BASE_URL . "/login");
    exit;
  }

  public function updatePassword()
  {
    $token = $_POST['token'] ?? "";
    $password = $_POST['password'] ?? "";
    $confirmPassword = $_POST['confirm_password'] ?? "";

    // cek password dan confirm sama
    if ($password !== $confirmPassword) {
      $_SESSION['flasher'] = [
        "type" => "danger",
        "message" => "Gagal!",
        "action" => "Password dan konfirmasi password tidak sama."
      ];
      header("Location: " . BASE_URL . "/auth/resetPassword/" . $token);
      exit;
    }

    $user = $this->model("User_model")->getUserByToken($token);

    if ($user) {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      $this->model("User_model")->updatePassword($user['user_id'], $hashedPassword);

      // kosongkan token biar gak bisa dipakai lagi
      $this->model("User_model")->setResetToken($user['user_id'], null, null);

      $_SESSION['flash'] = [
        "type" => "success",
        "message" => "Password berhasil diperbarui!",
        "action" => "Silakan login dengan password baru."
      ];

      header("Location: " . BASE_URL . "/login");
      exit;
    } else {
      $_SESSION['flash'] = [
        "type" => "error",
        "message" => "Gagal!",
        "action" => "Token tidak valid atau sudah kadaluarsa."
      ];
      header("Location: " . BASE_URL . "/auth/forgotPassword");
      exit;
    }
  }
}
