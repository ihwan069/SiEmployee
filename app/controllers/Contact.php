<?php

class Contact extends Controller
{
  public function index()
  {
    $this->checkLogin();

    $data["title"] = "Contact Me";

    $this->view("templates/header_admin", $data);
    $this->view("contact/contact", $data);
    $this->view("templates/footer_admin");
  }
}
