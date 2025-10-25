<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3>Tambah Film Baru</h3>
  <form action="create.php" method="POST" class="mt-3">
    <div class="mb-3">
      <label>Judul Film</label>
      <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Genre</label>
      <select name="genre" class="form-select" required>
        <option value="">-- Pilih Genre --</option>
        <option value="romance">Romance</option>
        <option value="action">Action</option>
        <option value="horror">Horror</option>
        <option value="comedy">Comedy</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Sutradara</label>
      <input type="text" name="sutradara" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Tahun Rilis</label>
      <input type="number" name="tahun" class="form-control" min="1888" max="2025" required>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

</body>
</html>
