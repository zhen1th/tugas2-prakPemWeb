<?php
include 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM film WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $film = $result->fetch_assoc();
    } else {
        exit;
    }

    $stmt->close();
} else {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body style="background-color: #b8eba9;">
    <nav class="nav">
        <a class="nav-link active fw-bold" href="#">Manajemen Film</a>
        <a class="nav-link active" href="index.php">Home</a>
        <a class="nav-link active" href="tambah.php">Tambah Film</a>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="text-center mb-4 fw-bold">EDIT FILM</h3>
                        <form action="update.php" method="POST">
                            <input type="hidden" name="id" value="<?php echo $film['id']; ?>">

                            <div class="mb-3">
                                <label class="form-label">Judul Film</label>
                                <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($film['judul']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Genre</label>
                                <select name="genre" class="form-select" required>
                                    <option value="romance" <?php if ($film['genre'] == 'romance') echo 'selected'; ?>>Romance</option>
                                    <option value="action" <?php if ($film['genre'] == 'action') echo 'selected'; ?>>Action</option>
                                    <option value="horror" <?php if ($film['genre'] == 'horror') echo 'selected'; ?>>Horror</option>
                                    <option value="comedy" <?php if ($film['genre'] == 'comedy') echo 'selected'; ?>>Comedy</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Sutradara</label>
                                <input type="text" name="sutradara" class="form-control" value="<?php echo htmlspecialchars($film['sutradara']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="tahun" class="form-control" min="1888" max="2025" value="<?php echo $film['tahun']; ?>" required>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-success w-100">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>