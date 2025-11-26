<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1>List Buku Tamu</h1>
            <button class="btn btn-primary">
                <a href="tambah.php" class="text-decoration-none text-white">Tambah Data</a>
            </button>
        </div>
        <table class="table mt-4">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Komentar</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include("koneksi.php");
                $tampil = mysqli_query($koneksi, "select * from tamu");
                $no = 1;
                
                if (mysqli_num_rows($tampil) > 0) {
                    while ($data = mysqli_fetch_assoc($tampil)) {
                ?>
                        <tr>
                            <th scope="row"><?= $no++; ?></th>
                            <td><?= $data['nama']; ?></td>
                            <td><?= $data['email']; ?></td>
                            <td><?= $data['komentar']; ?></td>
                            <td>
                                <button class="btn btn-danger" onclick="return confirm('Apakah ingin menghapus data ini?')">
                                    <a href="proses.php?id=<?= $data['id']; ?>&aksi=hapus" class="text-decoration-none text-white">Hapus</a>
                                </button>
                                <button class="btn btn-success">
                                    <a href="edit.php?id=<?= $data['id']; ?>" class="text-decoration-none text-white">Edit</a>
                                </button>
                            </td>
                        </tr>
                    <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="5" class="text-center">Data Kosong</td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>