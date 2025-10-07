<?php

class Login extends Controller
{
  public function index()
  {
    $data["title"] = "Login";

    if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
      header("Location: " . BASE_URL . "/dashboard");
      exit;
    }

    $this->view("login/index", $data);
  }

  public function auth()
  {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    $user = $this->model("User_model")->getUserByUsername($username);

    if ($user) {
      // cek apakah user aktif
      if ($user['status'] !== 'aktif') {
        $_SESSION['flash'] = [
          "type" => "error",
          "message" => "Akun nonaktif!",
          "action" => "Silakan hubungi admin untuk aktivasi."
        ];
        header("Location: " . BASE_URL . "/login");
        exit;
      }
    }

    if ($user && password_verify($password, $user['password'])) {
      $_SESSION['login'] = true;
      $_SESSION['fullname'] = $user['fullname'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['user_id'] = $user['user_id'];
      $_SESSION["role"] = $user["role"];

      $this->model("User_model")->updateLastOnline($user['user_id']);

      header("Location: " . BASE_URL . "/dashboard");
      exit;
    } else {
      $_SESSION['error'] = "Username atau password salah!";
      header("Location: " . BASE_URL . "/login");
      exit;
    }
  }

  public function logout()
  {
    session_unset();
    session_destroy();
    header("Location: " . BASE_URL . "/login");
    exit;
  }
}
