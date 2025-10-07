<?php
// View ini hanya siapkan data table untuk dipakai di controller
return [
  "headers" => ["No", "Nama", "Email", "Telepon", "Alamat", "Bergabung", "Status"],
  "rows" => array_map(function ($cost, $i) {
    return [
      $i + 1,
      $cost["name"],
      $cost["email"],
      $cost["phone"],
      $cost["address"],
      $cost["joindate"],
      $cost["status"] ? "Aktif" : "Tidak Aktif",
    ];
  }, $data["costumer"], array_keys($data["costumer"]))
];
