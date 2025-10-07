<?php

class User_model
{
  private $tableUser = "users";
  private $db;

  public function __construct()
  {
    $this->db = new Database();
  }

  public function getUserByUsername($username)
  {
    $this->db->query("SELECT * FROM {$this->tableUser} WHERE username = :username LIMIT 1");
    $this->db->bind("username", $username);
    return $this->db->single();
  }

  public function getUserById($user_id)
  {
    $this->db->query("SELECT * FROM {$this->tableUser} WHERE user_id = :user_id LIMIT 1");
    $this->db->bind("user_id", $user_id);
    return $this->db->single();
  }

  public function getCostumerByIdAndUser($id, $user_id)
  {
    $this->db->query("SELECT * FROM {$this->tableUser} WHERE id = :id AND user_id = :user_id");
    $this->db->bind("id", $id);
    $this->db->bind("user_id", $user_id);
    return $this->db->single();
  }

  public function getAllUsers()
  {
    $this->db->query("SELECT user_id, fullname, username, role, status, photo, last_online FROM {$this->tableUser} ORDER BY user_id DESC");
    return $this->db->resultSet();
  }

  public function getSumUser()
  {
    $this->db->query("SELECT COUNT(*) as total_user FROM {$this->tableUser} WHERE role != 'admin' AND status = 'aktif'");
    return $this->db->single();
  }

  public function getUserManage()
  {
    $this->db->query(
      "SELECT u.fullname, COUNT(c.id) AS total_customer FROM users u LEFT JOIN costumers c ON u.user_id = c.user_id WHERE u.role != 'admin' AND u.status = 'aktif' GROUP BY u.user_id, u.fullname "
    );
    return $this->db->resultSet();
  }

  public function createUser($fullname, $username, $password)
  {
    $this->db->query("INSERT INTO {$this->tableUser} (fullname, username, password) VALUES (:fullname, :username, :password)");
    $this->db->bind("fullname", $fullname);
    $this->db->bind("username", $username);
    $this->db->bind("password", $password);

    return $this->db->execute();
  }

  public function ubahDataUser($data, $files)
  {
    $userId = $data["user_id"];
    $oldUser = $this->getUserById($userId);

    $photoPath = $oldUser["photo"];

    // kalau ada foto baru diupload
    if (!empty($files['photo']['name']) && $files['photo']['error'] === UPLOAD_ERR_OK) {
      $allowedExt = ['jpg', 'jpeg', 'png'];
      $fileExt = strtolower(pathinfo($files['photo']['name'], PATHINFO_EXTENSION));

      if (in_array($fileExt, $allowedExt)) {
        $uploadDir = BASE_PATH . '/img/uploads/users/';
        if (!is_dir($uploadDir)) {
          mkdir($uploadDir, 0777, true);
        }

        $fileName   = 'profile_' . uniqid() . '.' . $fileExt;
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($files['photo']['tmp_name'], $targetFile)) {
          $photoPath = '/img/uploads/users/' . $fileName;

          // hapus foto lama kalau ada
          if (!empty($oldUser['photo']) && file_exists(BASE_PATH . $oldUser['photo'])) {
            unlink(BASE_PATH . $oldUser['photo']);
          }
        }
      }
    }

    $queryUpdate = "UPDATE {$this->tableUser} SET 
          fullname = :fullname,
          username = :username,
          photo = :photo,
          role = :role,
          status = :status";

    if (!empty($data["password"])) {
      $queryUpdate .= ", password = :password";
    }

    $queryUpdate .= " WHERE user_id = :user_id";

    $this->db->query($queryUpdate);

    $this->db->bind("fullname", $data["fullname"]);
    $this->db->bind("username", $data["username"]);
    $this->db->bind("role", $data["role"]);
    $this->db->bind("status", $data["status"]);
    $this->db->bind("photo", $photoPath);
    $this->db->bind("user_id", $userId);

    if (!empty($data["password"])) {
      $this->db->bind("password", password_hash($data["password"], PASSWORD_DEFAULT));
    }

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function tambahDataUser($data)
  {
    $queryInsertUser = "INSERT INTO {$this->tableUser} (fullname, username, password, photo, role, status) VALUES (:fullname, :username, :password, :photo, :role, :status)";

    $this->db->query($queryInsertUser);

    $this->db->bind("fullname", $data["fullname"]);
    $this->db->bind("username", $data["username"]);
    $this->db->bind("password", $data["password"]);
    $this->db->bind("photo", $data["photo"]);
    $this->db->bind("role", $data["role"]);
    $this->db->bind("status", $data["status"]);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function hapusDataUser($idUser)
  {
    $queryDelete = "DELETE FROM {$this->tableUser} WHERE user_id = :user_id";

    $this->db->query($queryDelete);
    $this->db->bind("user_id", $idUser);
    $this->db->execute();

    return $this->db->rowCount();
  }

  public function updateLastOnline($idUser)
  {
    $now = date("Y-m-d H:i:s");

    $query = "UPDATE {$this->tableUser} SET last_online = :last_online WHERE user_id = :user_id";

    $this->db->query($query);
    $this->db->bind("last_online", $now);
    $this->db->bind("user_id", $idUser);
    $this->db->execute();
  }

  // reset password function
  public function setResetToken($userId, $token, $expire)
  {
    $query = "UPDATE {$this->tableUser} 
              SET reset_token = :reset_token, token_expire = :token_expire 
              WHERE user_id = :user_id";

    $this->db->query($query);
    $this->db->bind("reset_token", $token);
    $this->db->bind("token_expire", $expire);
    $this->db->bind("user_id", $userId);

    return $this->db->execute();
  }

  public function getUserByToken($token)
  {
    $now = date("Y-m-d H:i:s");

    $query = "SELECT * FROM {$this->tableUser} 
              WHERE reset_token = :reset_token 
              AND token_expire > :token_expire LIMIT 1";

    $this->db->query($query);
    $this->db->bind("reset_token", $token);
    $this->db->bind("token_expire", $now);

    return $this->db->single();
  }

  public function updatePassword($userId, $newPassword)
  {
    $query = "UPDATE {$this->tableUser} 
              SET password = :password 
              WHERE user_id = :user_id";

    $this->db->query($query);
    $this->db->bind("password", $newPassword);
    $this->db->bind("user_id", $userId);

    return $this->db->execute();
  }
}
