<?php
include "koneksi.php";

if (isset($_POST["simpan"])) {

    $nim = $_POST["nim"];
    $nama = $_POST["nama"];
    $jurusan = $_POST["jurusan"];
    $angkatan = $_POST["angkatan"];
    $email = $_POST["email"];
    $tanggal_lahir = $_POST["tanggal_lahir"];

    // Validasi NIM hanya boleh angka
    if (!ctype_digit($nim)) {
        header("Location: form_tambah.php?status=nim_invalid");
        exit;
    }

    // Query untuk menyimpan data mahasiswa
    $sql = "INSERT INTO mahasiswa
            (nim, nama, jurusan, angkatan, email, tanggal_lahir)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $nim,
        $nama,
        $jurusan,
        $angkatan,
        $email,
        $tanggal_lahir
    );

    // Mengecek keberhasilan penyimpanan
    if (mysqli_stmt_execute($stmt)) {
        header("Location: tampil.php?status=berhasil");
        exit;
    } else {
        header("Location: tampil.php?status=gagal");
        exit;
    }

}
?>