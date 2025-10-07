<?php

class Users extends Controller
{
  public function index()
  {
    $this->checkLogin();
    $this->checkNotAdmin();

    $data = [
      "title" => "All Users",
      "page" => "users",
      "fullname" => $_SESSION["fullname"]
    ];

    $data["users"] = $this->model("User_model")->getAllUsers();
    $data['announcements'] = $this->model('Announce_model')->getLatest(5);
    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);

    $this->view("templates/header_admin", $data);
    $this->view("users/index", $data);
    $this->view("templates/footer_admin");
  }

  public function addUser()
  {
    $this->checkLogin();
    $this->checkNotAdmin();

    $data["title"] = "Tambah Users";
    $data["page"] = "user_add";
    $data["fullname"] = $_SESSION["fullname"];

    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);
    $data['announcements'] = $this->model('Announce_model')->getLatest(5);

    $this->view("templates/header_admin", $data);
    $this->view("users/add_user", $data);
    $this->view("templates/footer_admin");
  }

  public function editUser($idUser)
  {
    $this->checkLogin();
    $this->checkNotAdmin();

    $data["title"] = "Edit Data User";
    $data["page"] = "users";
    $data["fullname"] = $_SESSION["fullname"];
    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);

    $data['announcements'] = $this->model('Announce_model')->getLatest(5);
    $data["userId"] = $this->model("User_model")->getUserById($idUser);

    $this->view("templates/header_admin", $data);
    $this->view("users/edit_user", $data);
    $this->view("templates/footer_admin");
  }

  public function detailUser($idUser)
  {
    $this->checkLogin();
    $this->checkNotAdmin();

    $data["title"] = "Detail User";
    $data["page"] = "users";
    $data["fullname"] = $_SESSION["fullname"];

    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);
    $data['announcements'] = $this->model('Announce_model')->getLatest(5);
    $data["users"] = $this->model("User_model")->getUserById($idUser);

    $this->view("templates/header_admin", $data);
    $this->view("users/detail_user", $data);
    $this->view("templates/footer_admin");
  }

  public function tambahDtUser()
  {
    $_SESSION["user_id"];

    $photoPath = null;

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
      $allowedExt = ['jpg', 'jpeg', 'png'];
      $fileExt = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

      if (in_array($fileExt, $allowedExt)) {
        $uploadDir = BASE_PATH . '/img/uploads/users/';
        if (!is_dir($uploadDir)) {
          mkdir($uploadDir, 0777, true);
        }

        $fileName = 'profileAdm' . '_' . uniqid() . '.' . $fileExt;
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
          $photoPath = '/img/uploads/users/' . $fileName;
        }
      }
    }

    $_POST['photo'] = $photoPath;
    $_POST['password'] = password_hash($_POST["password"], PASSWORD_DEFAULT);

    if ($this->model("User_model")->tambahDataUser($_POST) > 0) {
      // Flasher::setFlash("Data Customer", "berhasil ditambahkan!", "success");
      $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Berhasil!',
        'action' => 'Data User sudah ditambahkan.'
      ];
      header("Location: " . BASE_URL . "/users/addUser");
      exit;
    } else {
      // Flasher::setFlash("Data Customer", "gagal ditambahkan", "danger");
      $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Gagal!',
        'action' => 'Data User gagal ditambahkan.'
      ];
      header("Location: " . BASE_URL . "/users/addUser");
      exit;
    }
  }

  public function editDataUser()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data  = $_POST;
      $files = $_FILES;

      if ($this->model("User_model")->ubahDataUser($data, $files) > 0) {
        $_SESSION['flash'] = [
          'type' => 'success',
          'message' => 'Berhasil!',
          'action' => 'Data Users sudah diubah.'
        ];
      } else {
        $_SESSION['flash'] = [
          'type' => 'danger',
          'message' => 'Gagal!',
          'action' => 'Data Users gagal diubah.'
        ];
      }

      header("Location: " . BASE_URL . "/users");
      exit;
    }
  }

  public function hapusUser($idUser)
  {
    if ($this->model("User_model")->hapusDataUser($idUser) > 0) {
      // Flasher::setFlash("Data Customer", "berhasil dihapus!", "success");
      $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Berhasil!',
        'action' => 'Data user sudah dihapus.'
      ];
      header("Location: " . BASE_URL . "/users");
      exit;
    } else {
      // Flasher::setFlash("Data Customer", "gagal dihapus", "danger");
      $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Gagal!',
        'action' => 'Data user gagal dihapus.'
      ];
      header("Location: " . BASE_URL . "/users");
      exit;
    }
  }
}
