<?php

class Announcement extends Controller
{

  public function index()
  {
    $this->checkLogin();
    $this->checkNotAdmin();

    $data = [
      'title' => "Manajemen Pengumuman",
      'page' => "announce",
      "fullname" => $_SESSION["fullname"]
    ];

    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);

    $data["announce"] = $this->model("Announce_model")->getAllAnnounce();

    $this->view("templates/header_admin", $data);
    $this->view("announcement/index", $data);
    $this->view("templates/footer_admin");
  }

  public function addAnnounce()
  {
    $this->checkLogin();
    $this->checkNotAdmin();
    
    $data = [
      'title' => "Manajemen Pengumuman",
      'page' => "add_announce",
      "fullname" => $_SESSION["fullname"]
    ];

    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);

    $this->view("templates/header_admin", $data);
    $this->view("announcement/add_announce", $data);
    $this->view("templates/footer_admin");
  }

  public function editAnn($idUser)
  {
    $this->checkLogin();
    $this->checkNotAdmin();

    $data = [
      'title' => "Edit Pengumuman",
      'page' => "announce",
      "fullname" => $_SESSION["fullname"]
    ];

    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);

    $data["dtannounce"] = $this->model("Announce_model")->getAnnouncementById($idUser);

    $this->view("templates/header_admin", $data);
    $this->view("announcement/edit_announce", $data);
    $this->view("templates/footer_admin");
  }

  public function addDataAnn()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $_SESSION['old_form_data'] = [
        'title' => $_POST['title'] ?? '',
        'message' => $_POST['message'] ?? '',
        'created_by' => $_POST['created_by'] ?? ''
      ];

      $data = [
        'title' => $_POST['title'],
        'message' => $_POST['message'],
        'created_by' => $_POST['created_by'],
        'file_path' => null
      ];

      if (!empty($_FILES['file']['name'])) {
        $uploadDir = BASE_PATH . "/img/uploads/announcements/";

        if (!is_dir($uploadDir)) {
          mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES['file']['name']);
        $targetPath = $uploadDir . $fileName;

        $allowedExt = ['pdf', 'doc', 'docx', 'zip'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($ext, $allowedExt) && $_FILES['file']['size'] <= 3 * 1024 * 1024) {
          if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
            $data['file_path'] = "/img/uploads/announcements/" . $fileName;
          } else {
            $_SESSION['flash'] = [
              'type' => 'danger',
              'message' => 'Gagal!',
              'action' => 'File gagal diupload.'
            ];
            header("Location: " . BASE_URL . "/announcement/addAnnounce");
            exit;
          }
        } else {
          $_SESSION['flash'] = [
            'type' => 'danger',
            'message' => 'Gagal!',
            'action' => 'File tidak valid (ukuran >3MB atau format salah).'
          ];
          header("Location: " . BASE_URL . "/announcement/addAnnounce");
          exit;
        }
      }

      // === Simpan ke DB ===
      if ($this->model("Announce_model")->addAnnouncementToDB($data) > 0) {
        unset($_SESSION['old_form_data']);

        $_SESSION['flash'] = [
          'type' => 'success',
          'message' => 'Berhasil!',
          'action' => 'Pengumuman sudah ditambahkan.'
        ];
        header("Location: " . BASE_URL . "/announcement/addAnnounce");
        exit;
      } else {
        $_SESSION['flash'] = [
          'type' => 'danger',
          'message' => 'Gagal!',
          'action' => 'Data pengumuman gagal ditambahkan.'
        ];
        header("Location: " . BASE_URL . "/announcement/addAnnounce");
        exit;
      }
    }
  }

  public function editDataAnn()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

      $data  = $_POST;
      $files = $_FILES;

      $allowedExt = ['pdf', 'doc', 'docx', 'zip'];
      $fileExt = strtolower(pathinfo($files['file_path']['name'], PATHINFO_EXTENSION));

      if (!empty($files['file_path']['name']) && $files['file_path']["error"] === UPLOAD_ERR_OK) {
        $allowedExt = ['pdf', 'doc', 'docx', 'zip'];
        $fileExt = strtolower(pathinfo($files['file_path']['name'], PATHINFO_EXTENSION));

        // Validasi extension
        if (!in_array($fileExt, $allowedExt)) {
          $_SESSION['flash'] = [
            'type' => 'danger',
            'message' => 'Gagal!',
            'action' => 'Format file tidak didukung.'
          ];
          header("Location: " . BASE_URL . "/announcement/editAnn/" . $data['id']);
          exit;
        }

        // Validasi size (3MB)
        if ($files['file_path']['size'] > 3 * 1024 * 1024) {
          $_SESSION['flash'] = [
            'type' => 'danger',
            'message' => 'Gagal!',
            'action' => 'Ukuran file maksimal 3MB.'
          ];
          header("Location: " . BASE_URL . "/announcement/editAnn/" . $data['id']);
          exit;
        }
      }

      $result = $this->model("Announce_model")->editAnnouncement($data, $files);

      if ($result > 0) {
        // Flasher::setFlash("Data Customer", "berhasil ditambahkan!", "success");
        $_SESSION['flash'] = [
          'type' => 'success',
          'message' => 'Berhasil!',
          'action' => 'Pengumuman sudah diubah.'
        ];
        header("Location: " . BASE_URL . "/announcement");
        exit;
      } else {
        // Flasher::setFlash("Data Customer", "gagal ditambahkan", "danger");
        $_SESSION['flash'] = [
          'type' => 'danger',
          'message' => 'Gagal!',
          'action' => 'Pengumuman gagal ditambahkan.'
        ];
        header("Location: " . BASE_URL . "/announcement");
        exit;
      }
    }
  }

  public function hapusAnn($id)
  {
    if ($this->model("Announce_model")->hapusAnnDB($id) > 0) {
      // Flasher::setFlash("Data Customer", "berhasil ditambahkan!", "success");
      $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Berhasil!',
        'action' => 'Pengumuman sudah dihapus.'
      ];
      header("Location: " . BASE_URL . "/announcement");
      exit;
    } else {
      // Flasher::setFlash("Data Customer", "gagal ditambahkan", "danger");
      $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Gagal!',
        'action' => 'Pengumuman gagal dihapus.'
      ];
      header("Location: " . BASE_URL . "/announcement");
      exit;
    }
  }
}
