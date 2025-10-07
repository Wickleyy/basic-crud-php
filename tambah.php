<?php include "database.php"; ?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Tambah Data</title>
</head>
<body>
<h2>Tambah Pengguna</h2>

<form method="post">
  Nama: <input type="text" name="nama" required><br><br>
  Email: <input type="email" name="email" required><br><br>
  <button type="submit" name="submit">Simpan</button>
</form>

<?php
if (isset($_POST['submit'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $conn->query("INSERT INTO users (nama, email) VALUES ('$nama', '$email')");
  header("Location: index.php");
}
?>
</body>
</html>
