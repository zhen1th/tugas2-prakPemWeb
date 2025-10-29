<?php
include 'connection.php';

$judul = $_POST['judul'];
$genre = $_POST['genre'];
$sutradara = $_POST['sutradara'];
$tahun = $_POST['tahun'];

$stmt = $conn->prepare("INSERT INTO film (judul, genre, sutradara, tahun) VALUES (?, ?, ?, ?)");
if ($stmt) {
    $stmt->bind_param("sssi", $judul, $genre, $sutradara, $tahun);

    if ($stmt->execute()) {
        echo "<script>
                window.location.href='index.php';
        </script>";
    } else {
        echo "Gagal menambahkan data: " . $stmt->error;
    }
}
$stmt->close();
$conn->close();
