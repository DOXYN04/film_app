<?php
include 'connection.php';
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM film WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3>Edit Data Film</h3>
  <form action="update.php" method="POST" class="mt-3">
    <input type="hidden" name="id" value="<?= $data['id']; ?>">
    <div class="mb-3">
      <label>Judul Film</label>
      <input type="text" name="judul" value="<?= $data['judul']; ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Genre</label>
      <select name="genre" class="form-select" required>
        <?php
        $genres = ['romance','action','horror','comedy'];
        foreach ($genres as $g) {
          $sel = ($data['genre'] == $g) ? 'selected' : '';
          echo "<option value='$g' $sel>" . ucfirst($g) . "</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Sutradara</label>
      <input type="text" name="sutradara" value="<?= $data['sutradara']; ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Tahun Rilis</label>
      <input type="number" name="tahun" value="<?= $data['tahun']; ?>" class="form-control" min="1888" max="2025" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

</body>
</html>
