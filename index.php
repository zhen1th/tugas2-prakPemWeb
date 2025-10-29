<?php
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <nav class="nav">
        <a class="nav-link active fw-bold" href="#">Manajemen Film</a>
        <a class="nav-link active" href="index.php">Home</a>
        <a class="nav-link active" href="tambah.php">Tambah Film</a>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row">
            <div class="col-md-7">
                <h1>Selamat Datang di Manajemen Film</h1>
                <p><b>Ini adalah daftar film anda</b></p>

                <table class="table table-bordered">
                    <thead class="table-success">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Judul Film</th>
                            <th scope="col">Genre</th>
                            <th scope="col">Tahun Rilis</th>
                            <th scope="col">Sutradara</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM film";
                        $result = mysqli_query($conn, $query);
                        $no = 1;

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                          <td>{$no}</td>
                          <td>{$row['judul']}</td>
                          <td>{$row['genre']}</td>
                          <td>{$row['tahun']}</td>
                          <td>{$row['sutradara']}</td>
                          <td>
                            <a href='edit.php?id={$row['id']}' class='btn btn-primary btn-sm'>Edit</a><br>
                            <a href='delete.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Apakah kamu yakin ingin menghapus film ini?')\">Delete</a>
                          </td>
                        </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='6'>Tidak ada data film.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-3 ms-5">
                <img src="img/film-roll.jpeg" alt="film-roll">
            </div>
        </div>
    </div>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>