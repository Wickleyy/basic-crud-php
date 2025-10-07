<?php include "database.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>CRUD Sederhana</title>
  <style>
    body { font-family: Arial; margin: 40px; }
    table { border-collapse: collapse; width: 50%; }
    th, td { border: 1px solid #aaa; padding: 8px; text-align: left; }
    a { text-decoration: none; color: blue; }
  </style>
</head>
<body>

<h2>Daftar Pengguna</h2>
<a href="tambah.php">+ Tambah Data</a><br><br>

<table>
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Aksi</th>
  </tr>

  <?php
  $result = $conn->query("SELECT * FROM users");
  while ($row = $result->fetch_assoc()) {
    echo "<tr>
      <td>{$row['id']}</td>
      <td>{$row['nama']}</td>
      <td>{$row['email']}</td>
      <td>
        <a href='edit.php?id={$row['id']}'>Edit</a> | 
        <a href='hapus.php?id={$row['id']}' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
      </td>
    </tr>";
  }
  ?>
</table>

</body>
</html>
