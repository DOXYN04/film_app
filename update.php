<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $genre = $_POST['genre'];
    $sutradara = $_POST['sutradara'];
    $tahun = $_POST['tahun'];

    $stmt = $conn->prepare("UPDATE film SET judul=?, genre=?, sutradara=?, tahun=? WHERE id=?");
    $stmt->bind_param("ssssi", $judul, $genre, $sutradara, $tahun, $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php");
exit;
?>
