<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Film</title>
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
                        <h3 class="text-center mb-4 fw-bold">Tambah FILM</h3>
                        <form action="create.php" method="POST">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Film</label>
                                <input type="text" class="form-control" id="judul" name="judul" placeholder="Judul Film" required>
                            </div>
                            <div class="mb-3">
                                <label for="genre" class="form-label">Genre</label>
                                <select name="genre" class="form-select" required>
                                    <option selected>Pilih Genre</option>
                                    <option value="Romance">Romance</option>
                                    <option value="Action">Action</option>
                                    <option value="Horror">Horror</option>
                                    <option value="Comedy">Comedy</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="sutradara" class="form-label">Sutradara</label>
                                <input type="text" class="form-control" id="sutradara" name="sutradara" placeholder="Sutradara" required>
                            </div>
                            <div class=" mb-3">
                                <label for="tahun" class="form-label">Tahun Rilis</label>
                                <input type="number" class="form-control" id="tahun" name="tahun" placeholder="Tahun" min="1888" max="2025" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Tambah Film</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>