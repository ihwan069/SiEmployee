<?php

class Home extends Controller
{
  public function index()
  {
    $data["title"] = "Home";

    $data["allCostumer"] = $this->model("Costumer_model")->getTotalCostumer();
    $data['newCostumer'] = $this->model('Costumer_model')->getTotalCostumersThisMonth();
    $data['recentCostumer'] = $this->model('Costumer_model')->getRecentCostumers(5);

    $data["chartData"] = $this->model("Costumer_model")->getCostumerChart();

    // $this->view("templates/header", $data);
    $this->view("home/index", $data);
    $this->view("templates/footer");
  }
}
