<?php include 'connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Koleksi Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">🎬 Koleksi Film</a>
    <div class="d-flex">
      <a href="tambah.php" class="btn btn-success">Tambah Film</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h3>Daftar Film</h3>
  <table class="table table-bordered table-striped mt-3">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Genre</th>
        <th>Sutradara</th>
        <th>Tahun</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $result = $conn->query("SELECT * FROM film");
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
          <td>{$no}</td>
          <td>{$row['judul']}</td>
          <td>{$row['genre']}</td>
          <td>{$row['sutradara']}</td>
          <td>{$row['tahun']}</td>
          <td>
            <a href='edit.php?id={$row['id']}' class='btn btn-primary btn-sm'>Edit</a>
            <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah kamu yakin ingin menghapus?\")'>Delete</a>
          </td>
        </tr>";
        $no++;
      }
      ?>
    </tbody>
  </table>
</div>

</body>
</html>
