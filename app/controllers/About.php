<?php

class About extends Controller
{
  public function index($name = "Ihwan Adli", $job = "Programming", $age = "24")
  {
    $this->checkLogin();

    $data["name"] = $name;
    $data["job"] = $job;
    $data["age"] = $age;

    $data["title"] = "About Me";
    // $data["fullname"] = $_SESSION["fullname"];

    $this->view("templates/header_admin", $data);
    $this->view("about/index", $data);
    $this->view("templates/footer_admin");
  }

  public function downloadCV()
  {
    $fileLoc = BASE_PATH . "/cvcertification/CV_Ihwan_Adli.pdf";

    if (file_exists($fileLoc)) {
      header('Content-Description: File Transfer');
      header('Content-Type: application/octet-stream');
      header('Content-Disposition: attachment; filename="' . basename($fileLoc) . '"');
      header('Expires: 0');
      header('Cache-Control: must-revalidate');
      header('Pragma: public');
      header('Content-Length: ' . filesize($fileLoc));
      flush();
      readfile($fileLoc);
      exit;
    } else {
      die("File tidak ditemukan!");
    }
  }

  public function downloadCer()
  {
    $fileLocRri = BASE_PATH . "/cvcertification/RRIcertification.pdf";

    if (file_exists($fileLocRri)) {
      header('Content-Description: File Transfer');
      header('Content-Type: application/octet-stream');
      header('Content-Disposition: attachment; filename="' . basename($fileLocRri) . '"');
      header('Expires: 0');
      header('Cache-Control: must-revalidate');
      header('Pragma: public');
      header('Content-Length: ' . filesize($fileLocRri));
      flush();
      readfile($fileLocRri);
      exit;
    } else {
      die("File tidak ditemukan!");
    }
  }

  public function downloadGoogle()
  {
    $fileLocGoogle = BASE_PATH . "/cvcertification/google_Certification.pdf";

    if (file_exists($fileLocGoogle)) {
      header('Content-Description: File Transfer');
      header('Content-Type: application/octet-stream');
      header('Content-Disposition: attachment; filename="' . basename($fileLocGoogle) . '"');
      header('Expires: 0');
      header('Cache-Control: must-revalidate');
      header('Pragma: public');
      header('Content-Length: ' . filesize($fileLocGoogle));
      flush();
      readfile($fileLocGoogle);
      exit;
    } else {
      die("File tidak ditemukan!");
    }
  }
}
