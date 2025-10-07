<?php

use mpdf\Mpdf;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border as garisExcel;
use PhpOffice\PhpSpreadsheet\Style\Alignment as alignText;

class Costumer extends Controller
{
  public function index()
  {
    $this->checkLogin();

    $data["title"] = "Daftar Customer";
    $data["page"] = "customer";

    $data["fullname"] = $_SESSION["fullname"];
    $data["user_id"] = $_SESSION["user_id"];

    $data["costumer"] = $this->model("Costumer_model")->getAllCostumer();
    $data['announcements'] = $this->model('Announce_model')->getLatest(5);
    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);

    $this->view("templates/header_admin", $data);
    $this->view("costumer/index", $data);
    $this->view("templates/footer_admin");
  }

  public function add()
  {
    $this->checkLogin();

    $data["title"] = "Tambah Customer";
    $data["page"] = "customer_add";
    $data["fullname"] = $_SESSION["fullname"];
    $data['announcements'] = $this->model('Announce_model')->getLatest(5);
    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);

    $this->view("templates/header_admin", $data);
    $this->view("costumer/add", $data);
    $this->view("templates/footer_admin");
  }

  public function edit($id)
  {
    $this->checkLogin();

    $data["title"] = "Edit Data Customer";
    $data["page"] = "customer";
    $data["fullname"] = $_SESSION["fullname"];

    $data['announcements'] = $this->model('Announce_model')->getLatest(5);
    $role = $_SESSION['role'];
    $user_id = $_SESSION['user_id'];

    if ($role === 'admin') {
      $data["costumer"] = $this->model("Costumer_model")->getCostumerDetail($id);
    } else {
      $data["costumer"] = $this->model("Costumer_model")->getCostumerByIdAndUser($id, $user_id);
    }

    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);

    $this->view("templates/header_admin", $data);
    $this->view("costumer/edit", $data);
    $this->view("templates/footer_admin");
  }

  public function detail($id)
  {
    $data["title"] = "Detail Costumer";
    $data["page"] = "customer";
    $data["fullname"] = $_SESSION["fullname"];
    $data["costumer"] = $this->model("Costumer_model")->getCostumerDetail($id);

    $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);
    $data['announcements'] = $this->model('Announce_model')->getLatest(5);

    $this->view("templates/header_admin", $data);
    $this->view("costumer/detail", $data);
    $this->view("templates/footer_admin");
  }

  public function tambahData()
  {
    $_SESSION["user_id"];

    $photoPath = null;

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
      $allowedExt = ['jpg', 'jpeg', 'png'];
      $fileExt = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

      if (in_array($fileExt, $allowedExt)) {
        $uploadDir = BASE_PATH . '/img/uploads/customer/';
        if (!is_dir($uploadDir)) {
          mkdir($uploadDir, 0777, true);
        }

        $namaPerusahaan = 'ihwanadli';
        $fileName = $namaPerusahaan . '_' . uniqid() . '.' . $fileExt;
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
          $photoPath = '/img/uploads/customer/' . $fileName;
        }
      }
    }

    $_POST['photo'] = $photoPath;

    if ($this->model("Costumer_model")->tambahDataCostumer($_POST) > 0) {
      // Flasher::setFlash("Data Customer", "berhasil ditambahkan!", "success");
      $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Berhasil!',
        'action' => 'Data sudah ditambahkan.'
      ];
      header("Location: " . BASE_URL . "/costumer/add");
      exit;
    } else {
      // Flasher::setFlash("Data Customer", "gagal ditambahkan", "danger");
      $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Gagal!',
        'action' => 'Data gagal ditambahkan.'
      ];
      header("Location: " . BASE_URL . "/costumer/add");
      exit;
    }
  }

  public function hapus($id)
  {
    if ($this->model("Costumer_model")->hapusDataCostumer($id) > 0) {
      // Flasher::setFlash("Data Customer", "berhasil dihapus!", "success");
      $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Berhasil!',
        'action' => 'Data sudah dihapus.'
      ];
      header("Location: " . BASE_URL . "/costumer");
      exit;
    } else {
      // Flasher::setFlash("Data Customer", "gagal dihapus", "danger");
      $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Gagal!',
        'action' => 'Data gagal dihapus.'
      ];
      header("Location: " . BASE_URL . "/costumer");
      exit;
    }
  }

  public function ubahData()
  {
    $data = $_POST;

    $data['user_id'] = $_SESSION['user_id'];
    $data['role'] = $_SESSION['role'];

    $photoPath = $data['old_photo'] ?? null;

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
      $allowedExt = ['jpg', 'jpeg', 'png'];
      $fileExt = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

      if (in_array($fileExt, $allowedExt)) {
        $uploadDir = BASE_PATH . '/img/uploads/customer/';
        if (!is_dir($uploadDir)) {
          mkdir($uploadDir, 0777, true);
        }

        $namaPerusahaan = 'ihwanadli';
        $fileName = $namaPerusahaan . '_' . uniqid() . '.' . $fileExt;
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
          $photoPath = '/img/uploads/customer/' . $fileName;

          if (!empty($data['old_photo']) && file_exists(BASE_PATH . $data['old_photo'])) {
            unlink(BASE_PATH . $data['old_photo']);
          }
        }
      }
    }

    $data['photo'] = $photoPath;

    if ($this->model("Costumer_model")->ubahDataCostumer($data) > 0) {
      $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Berhasil!',
        'action' => 'Data sudah diubah.'
      ];
      header("Location: " . BASE_URL . "/costumer");
      exit;
    } else {
      $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Gagal!',
        'action' => 'Data gagal diubah.'
      ];
      header("Location: " . BASE_URL . "/costumer");
      exit;
    }
  }

  public function laporanPdf()
  {
    $data["title"] = "Laporan Data Costumer";

    $data["costumer"] = $this->model("Costumer_model")->getAllCostumer();

    $mpdf = new \Mpdf\Mpdf();

    $html = $this->view("costumer/laporanPdf", $data, true);

    $mpdf->WriteHTML($html);

    $mpdf->Output("Laporan Data Costumer.pdf", \Mpdf\Output\Destination::INLINE);
  }

  public function laporanExcel()
  {
    $data["costumer"] = $this->model("Costumer_model")->getAllCostumer();

    $viewData = require __DIR__ . "/../views/costumer/laporanExcel.php";

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setCellValue('A1', "Data Customer Ihwan Adli Company");
    $sheet->mergeCells('A1:G1');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(18);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

    $sheet->setCellValue('A2', "Jln. Baru Mekar, Desa Gontoran, Kec. Lingsar, Nusa Tenggara Barat - " . date('d F Y'));
    $sheet->mergeCells('A2:G2');
    $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

    $sheet->setCellValue('A3', "Email: contact@ihwancomp.com | Telp: (0877) 08284 384");
    $sheet->mergeCells('A3:G3');
    $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');

    $col = 'A';
    foreach ($viewData["headers"] as $header) {
      $sheet->setCellValue($col . '5', $header);
      $col++;
    }

    $row = 6;
    foreach ($viewData["rows"] as $r) {
      $col = 'A';
      foreach ($r as $val) {
        $sheet->setCellValue($col . $row, $val);
        $col++;
      }
      $row++;
    }

    $lastCol = chr(64 + count($viewData["headers"]));
    $sheet->getStyle("A5:{$lastCol}5")->getFont()->setBold(true)->setSize(12);
    $sheet->getStyle("A5:{$lastCol}5")->getAlignment()->setHorizontal('center');
    $styleArray = [
      'borders' => [
        'allBorders' => [
          'borderStyle' => garisExcel::BORDER_THIN,
          'color' => ['argb' => '000000'],
        ],
      ],
    ];
    $sheet->getStyle("A5:{$lastCol}" . ($row - 1))->applyFromArray($styleArray);

    foreach (range('A', $lastCol) as $col) {
      $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    $sheet->getColumnDimension('E')->setAutoSize(false);
    $sheet->getColumnDimension('E')->setWidth(58);
    $sheet->getStyle('E5:E' . ($row - 1))->getAlignment()->setWrapText(true);

    for ($r = 4; $r < $row; $r++) {
      $sheet->getRowDimension($r)->setRowHeight(-1);
    }

    $sheet->getStyle("A5:{$lastCol}" . ($row - 1))
      ->getAlignment()->setVertical(alignText::VERTICAL_TOP);

    $rowTtd = $row + 2;

    $sheet->setCellValue("F{$rowTtd}", "Mataram, " . date('d F Y'));
    $sheet->mergeCells("F{$rowTtd}:G{$rowTtd}");
    $sheet->getStyle("F{$rowTtd}")->getAlignment()->setHorizontal('center');
    $sheet->getStyle("F{$rowTtd}")->getFont()->setBold(true);

    $rowTtd += 1;
    $sheet->setCellValue("F{$rowTtd}", "Manager,");
    $sheet->mergeCells("F{$rowTtd}:G{$rowTtd}");
    $sheet->getStyle("F{$rowTtd}")->getAlignment()->setHorizontal('center');

    $rowTtd += 4;
    $sheet->setCellValue("F{$rowTtd}", "( Ihwan Adli, S.Kom )");
    $sheet->mergeCells("F{$rowTtd}:G{$rowTtd}");
    $sheet->getStyle("F{$rowTtd}")->getAlignment()->setHorizontal('center');
    $sheet->getStyle("F{$rowTtd}")->getFont()->setBold(true);

    $sheet->getStyle("F{$rowTtd}:G{$rowTtd}")->applyFromArray([
      'borders' => [
        'bottom' => [
          'borderStyle' => garisExcel::BORDER_THIN,
          'color' => ['argb' => '000000'],
        ],
      ],
    ]);

    $rowTtd += 1;
    $sheet->setCellValue("F{$rowTtd}", "Nip. 1901010 069 2025");
    $sheet->mergeCells("F{$rowTtd}:G{$rowTtd}");
    $sheet->getStyle("F{$rowTtd}")->getAlignment()->setHorizontal('center');

    $writer = new Xlsx($spreadsheet);
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Laporan_Costumer.xlsx"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
    exit;
  }


  // // mungkin dihapus?
  // public function getUbah()
  // {
  //   if (isset($_POST["id"])) {
  //     $datas = $this->model("Costumer_model")->getCostumerDetail($_POST["id"]);
  //     echo json_encode($datas);
  //     // var_dump($datas);
  //   } else {
  //     echo json_encode(["error" => "ID tidak ditemukan"]);
  //   }
  // }
}
