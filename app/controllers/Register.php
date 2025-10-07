<?php

class Register extends Controller
{
  public function index()
  {
    $data["title"] = "Register";

    $this->view("register/index", $data);
  }

  public function store()
  {
    $fullname = $_POST["fullname"] ?? "";
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    if (empty($fullname) || empty($username) || empty($password) || empty($confirm)) {
      $_SESSION['error'] = "Semua field wajib diisi!";
      header("Location: " . BASE_URL . "/register");
      exit;
    }

    if ($password !== $confirm) {
      $_SESSION['error'] = "Password tidak sama!";
      header("Location: " . BASE_URL . "/register");
      exit;
    }

    $existingUser = $this->model("User_model")->getUserByUsername($username);

    if ($existingUser) {
      $_SESSION['error'] = "Username sudah digunakan!";
      header("Location: " . BASE_URL . "/register");
      exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $this->model("User_model")->createUser($fullname, $username, $hashedPassword);

    $_SESSION['success'] = "Registrasi berhasil, silakan login!";
    header("Location: " . BASE_URL . "/register");
    exit;
  }
}
