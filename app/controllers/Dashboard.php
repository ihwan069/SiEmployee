<?php

class Dashboard extends Controller
{
  public function index()
  {
    $this->checkLogin();

    $data["title"] = "Dashboard Admin";
    $data["page"] = "dashboard";

    $data["fullname"] = $_SESSION["fullname"];
    $data["role"] = $_SESSION["role"];

    if ($_SESSION["role"] === "admin") {
      // halaman admin
      $data["allCostumer"] = $this->model("Costumer_model")->getTotalCostumer();
      $data['newCostumer'] = $this->model('Costumer_model')->getTotalCostumersThisMonth();
      $data['recentCostumer'] = $this->model('Costumer_model')->getRecentCostumers(5);
      $data['recentCostumergg'] = $this->model('Costumer_model')->getRecentCostumerWithUser();
      $data["jumlahUser"] = $this->model("User_model")->getSumUser();
      $data["jumlahManage"] = $this->model("User_model")->getUserManage();


      $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);

      $data["chartData"] = $this->model("Costumer_model")->getCostumerChart();

      $this->view("templates/header_admin", $data);
      $this->view("dashboard/index", $data);
      $this->view("templates/footer_admin");
    } else {
      $data["myCostumerCount"] = $this->model("Costumer_model")->getCountByUser($_SESSION["user_id"]);
      $data["myRecentCostumer"] = $this->model("Costumer_model")->getRecentByUser($_SESSION["user_id"]);

      $data["user"] = $this->model("User_model")->getUserByUsername($_SESSION['username']);

      $data['announcements'] = $this->model('Announce_model')->getLatest(5);

      $this->view("templates/header_admin", $data);
      $this->view("dashboard/users", $data);
      $this->view("templates/footer_admin");
    }
  }
}
