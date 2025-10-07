<?php

class Controller
{
  public function view($view, $data = [], $returnAsString = false)
  {
    $file = "../app/views/" . $view . ".php";

    if ($returnAsString) {
      ob_start();
      require_once $file;
      return ob_get_clean();
    } else {
      require_once $file;
    }
  }

  public function model($model)
  {
    require_once "../app/models/" . $model . ".php";
    return new $model;
  }

  protected function checkLogin()
  {
    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
      header("Location: " . BASE_URL . "/login");
      exit;
    }
  }

  protected function checkNotAdmin()
  {
    if ($_SESSION["role"] !== "admin") {
      header("Location:" . BASE_URL . "/dashboard");
      exit;
    }
  }
}
