<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id        = $_POST['id'];
    $judul     = trim($_POST['judul']);
    $genre     = trim($_POST['genre']);
    $sutradara = trim($_POST['sutradara']);
    $tahun     = trim($_POST['tahun']);

    $stmt = $conn->prepare("UPDATE film SET judul = ?, genre = ?, sutradara = ?, tahun = ? WHERE id = ?");
    $stmt->bind_param("sssii", $judul, $genre, $sutradara, $tahun, $id);

    if ($stmt->execute()) {
        echo "<script>
                window.location.href='index.php';
              </script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
    exit;
}
