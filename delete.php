<?php
include 'connection.php';


$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM film WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>
                window.location.href='index.php';
        </script>";
} else {
    echo "Gagal menghapus data: " . $stmt->error;
}

$stmt->close();
$conn->close();
