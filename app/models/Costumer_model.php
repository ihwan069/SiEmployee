<?php

class Costumer_model
{

  private $table = "costumers";
  private $db;

  public function __construct()
  {
    $this->db = new Database();
  }

  public function getAllCostumer()
  {
    if ($_SESSION["role"] === "admin") {
      $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
    } else {
      $this->db->query("SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY id DESC");
      $this->db->bind("user_id", $_SESSION['user_id']);
    }
    return $this->db->resultSet();
  }

  public function getCostumerDetail($id)
  {
    if ($_SESSION["role"] === "admin") {
      $this->db->query("SELECT * FROM {$this->table} WHERE id=:id");
    } else {
      $this->db->query("SELECT * FROM {$this->table} WHERE id = :id AND user_id = :user_id LIMIT 1");
      $this->db->bind("user_id", $_SESSION['user_id']);
    }

    $this->db->bind("id", $id);

    return $this->db->single();
  }

  public function tambahDataCostumer($data)
  {
    $queryInsert = "INSERT INTO {$this->table} VALUES ('', :user_id, :name, :email, :phone, :address, :note, :joindate, :status, :photo)";

    $this->db->query($queryInsert);

    $this->db->bind("user_id", $_SESSION["user_id"]);
    $this->db->bind("name", $data["name"]);
    $this->db->bind("email", $data["email"]);
    $this->db->bind("phone", $data["phone"]);
    $this->db->bind("address", $data["address"]);
    $this->db->bind("note", $data["note"]);
    $this->db->bind("joindate", $data["joindate"]);
    $this->db->bind("status", $data["status"]);
    $this->db->bind("photo", $data["photo"]);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function hapusDataCostumer($id)
  {
    $queryDelete = "DELETE FROM {$this->table} WHERE id=:id";

    $this->db->query($queryDelete);

    $this->db->bind("id", $id);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function getCostumerByIdAndUser($id, $user_id)
  {
    $this->db->query("SELECT * FROM {$this->table} WHERE id = :id AND user_id = :user_id");
    $this->db->bind("id", $id);
    $this->db->bind("user_id", $user_id);
    return $this->db->single();
  }

  public function ubahDataCostumer($data)
  {
    if ($_SESSION["role"] === "admin") {
      $queryUpdate = "UPDATE {$this->table} SET 
      name=:name, 
      email=:email, 
      phone=:phone, 
      address=:address, 
      note=:note, 
      joindate=:joindate, 
      status=:status, 
      photo=:photo
    WHERE 
    id=:id";
    } else {
      $queryUpdate = "UPDATE {$this->table} SET 
        name=:name, 
        email=:email, 
        phone=:phone, 
        address=:address, 
        note=:note, 
        joindate=:joindate, 
        status=:status, 
        photo=:photo
      WHERE id=:id AND user_id=:user_id";
    }

    $this->db->query($queryUpdate);

    $this->db->bind("name", $data["name"]);
    $this->db->bind("email", $data["email"]);
    $this->db->bind("phone", $data["phone"]);
    $this->db->bind("address", $data["address"]);
    $this->db->bind("note", $data["note"]);
    $this->db->bind("joindate", $data["joindate"]);
    $this->db->bind("status", $data["status"]);
    $this->db->bind("photo", $data["photo"]);
    $this->db->bind("id", $data["id"]);

    if ($_SESSION["role"] !== "admin") {
      $this->db->bind("user_id", $_SESSION["user_id"]);
    }

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function getTotalCostumer()
  {
    $this->db->query("SELECT COUNT(*) as allResult FROM {$this->table}");
    return $this->db->single();
  }

  public function getTotalCostumersThisMonth()
  {
    $this->db->query("SELECT COUNT(*) as allResult FROM {$this->table} WHERE MONTH(joindate) = MONTH(CURRENT_DATE()) AND YEAR(joindate) = YEAR(CURRENT_DATE())");
    return $this->db->single();
  }

  public function getRecentCostumers($limit = 5)
  {
    $this->db->query("SELECT * FROM {$this->table} ORDER BY joindate DESC LIMIT :limit");
    $this->db->bind(':limit', $limit);
    return $this->db->resultSet();
  }

  public function getRecentCostumer($limit = 1)
  {
    $this->db->query("SELECT * FROM {$this->table} ORDER BY joindate DESC LIMIT :limit");
    $this->db->bind(':limit', $limit);
    return $this->db->single();
  }

  public function getRecentCostumerWithUser()
  {
    $query = "SELECT c.*, u.fullname AS added_by
              FROM {$this->table} c
              JOIN users u ON c.user_id = u.user_id
              ORDER BY c.joindate DESC, c.id DESC
              LIMIT 1";

    $this->db->query($query);
    return $this->db->single();
  }

  public function getCostumerChart()
  {

    $queryPilih = "SELECT MONTH(joindate) as bulan, COUNT(*) as jumlah
        FROM {$this->table}
        GROUP BY MONTH(joindate)
        ORDER BY bulan ASC";

    $this->db->query($queryPilih);

    $rows = $this->db->resultSet();

    $chartData = [];
    foreach ($rows as $row) {
      $bulan = date("M", mktime(0, 0, 0, $row['bulan'], 1));
      $chartData[$bulan] = (int)$row['jumlah'];
    }

    return $chartData;
  }


  public function getCountByUser($userId)
  {
    $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = :user_id";
    $this->db->query($query);
    $this->db->bind("user_id", $userId);
    return $this->db->single();
  }

  public function getRecentByUser($userId)
  {
    $query = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY id DESC LIMIT 1";
    $this->db->query($query);
    $this->db->bind("user_id", $userId);
    return $this->db->single();
  }
}
