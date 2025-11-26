<?php
include("koneksi.php");

// Tambah data
if (isset($_POST["submit"])) {
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $komentar = $_POST["komentar"];
    $date_created = date("Y-m-d");

    $sql = "INSERT INTO tamu (nama, date_created, email, komentar) VALUES ('$nama', '$date_created', '$email', '$komentar')";

    if ($koneksi->query($sql) === TRUE) {
        header("Location: list.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $koneksi->error;
    }
}

// Edit data
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $update = mysqli_query($koneksi, "update tamu set nama='$nama', email='$email', komentar='$komentar' where id='$_POST[id]'");
    if ($update > 0) {
        header("Location: list.php");
        exit();
    } else {
        echo "Data gagal diupdate";
    }
}

// Hapus data
if (isset($_GET['aksi']) == 'hapus') {
    $hapus = mysqli_query($koneksi, "delete from tamu where id='$_GET[id]'");

    if ($hapus > 0) {
        header("Location: list.php");
        exit();
    } else {
        echo "Data gagal dihapus";
    }
}
