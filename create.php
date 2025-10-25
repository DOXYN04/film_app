<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $genre = $_POST['genre'];
    $sutradara = $_POST['sutradara'];
    $tahun = $_POST['tahun'];

    $stmt = $conn->prepare("INSERT INTO film (judul, genre, sutradara, tahun) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $judul, $genre, $sutradara, $tahun);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php");
exit;
?>
