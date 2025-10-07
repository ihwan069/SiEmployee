<?php

class Settings extends Controller
{
  public function index()
  {
    $this->checkLogin();

    $data['title'] = 'User Settings';
    $data['page']  = 'settings';
    $data['username'] = $_SESSION['username'];
    $data['fullname'] = $_SESSION['fullname'];
    $data['user_id'] = $_SESSION['user_id'];

    // ambil data user dari DB
    $data['user'] = $this->model('User_model')->getUserByUsername($_SESSION['username']);

    $data['announcements'] = $this->model('Announce_model')->getLatest(5);

    $this->view('templates/header_admin', $data);
    $this->view('setting_user/index', $data);
    $this->view('templates/footer_admin');
  }


  public function update()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data  = $_POST;
      $files = $_FILES;

      // kirim ke model untuk diproses
      if ($this->model("User_model")->ubahDataUser($data, $files) > 0) {
        $updatedUser = $this->model("User_model")->getUserById($data['user_id']);

        $_SESSION['fullname'] = $updatedUser['fullname'];
        $_SESSION['username'] = $updatedUser['username'];
        $_SESSION['photo']    = $updatedUser['photo'];

        $_SESSION['flash'] = [
          'type' => 'success',
          'message' => 'Berhasil!',
          'action' => 'Data Profile sudah diubah.'
        ];
      } else {
        $_SESSION['flash'] = [
          'type' => 'danger',
          'message' => 'Gagal!',
          'action' => 'Data Profile gagal diubah.'
        ];
      }

      header("Location: " . BASE_URL . "/settings");
      exit;
    }
  }
}
