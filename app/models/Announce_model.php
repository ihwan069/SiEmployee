<?php

use PhpOffice\PhpSpreadsheet\Calculation\DateTimeExcel\Date;

class Announce_model
{
  private $db;
  private $tableAnn = "announcement";

  public function __construct()
  {
    $this->db = new Database();
  }

  public function getAllAnnounce()
  {
    $getAnn = "SELECT a.*, u.fullname AS author FROM {$this->tableAnn} a JOIN users u ON a.created_by = u.user_id ORDER BY a.create_at DESC";

    $this->db->query($getAnn);

    return $this->db->resultSet();
  }

  public function getAnnouncementById($id)
  {
    $this->db->query("SELECT * FROM {$this->tableAnn} WHERE id = :id");
    $this->db->bind('id', $id);
    return $this->db->single();
  }

  public function addAnnouncementToDB($data)
  {
    $query = "INSERT INTO {$this->tableAnn} (title, message, file_path, created_by) 
            VALUES (:title, :message, :file_path, :created_by)";

    $this->db->query($query);
    $this->db->bind('title', $data['title']);
    $this->db->bind('message', $data['message']);
    $this->db->bind('file_path', $data['file_path'] ?? null);
    $this->db->bind('created_by', $data['created_by']);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function hapusAnnDB($id)
  {
    $this->db->query("DELETE FROM {$this->tableAnn} WHERE id = :id");
    $this->db->bind('id', $id);
    $this->db->execute();
    return $this->db->rowCount();
  }

  public function editAnnouncement($data, $files)
  {
    $idAnn = $data['id'];
    $oldAnn = $this->getAnnouncementById($idAnn);

    $oldFilePath = $oldAnn['file_path'];

    if (!empty($files['file_path']['name'] && $files['file_path']["error"] === UPLOAD_ERR_OK)) {

      $uploadDir = BASE_PATH . '/img/uploads/announcements/';
      if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

      $fileName   = time() . '_' . basename($files['file_path']['name']);
      $targetFile = $uploadDir . $fileName;

      if (move_uploaded_file($files['file_path']['tmp_name'], $targetFile)) {
        $oldFilePath = '/img/uploads/announcements/' . $fileName;

        // hapus foto lama kalau ada
        if (!empty($oldAnn['file_path']) && file_exists(BASE_PATH . $oldAnn['file_path'])) {
          unlink(BASE_PATH . $oldAnn['file_path']);
        }
      }
    }

    $queryUpdateAnn = "UPDATE {$this->tableAnn} 
              SET title = :title, message = :message, file_path = :file_path, updated_at = :updated_at 
              WHERE id = :id";
    $this->db->query($queryUpdateAnn);

    $this->db->bind('title', $data['title']);
    $this->db->bind('message', $data['message']);
    $this->db->bind('file_path', $oldFilePath);
    $this->db->bind('updated_at', $data["updated_at"]);
    $this->db->bind('id', $data['id']);

    $this->db->execute();
    return $this->db->rowCount();
  }

  public function getLatest($limit = 3)
  {
    $this->db->query("SELECT a.*, u.fullname AS author 
                    FROM {$this->tableAnn} a 
                    JOIN users u ON a.created_by = u.user_id 
                    ORDER BY a.create_at DESC 
                    LIMIT :limit");
    $this->db->bind('limit', (int)$limit);
    return $this->db->resultSet();
  }
}
