
<?php
include "koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tampil.php"); exit;
}
$id = (int) $_POST["id"];
$nim = trim($_POST["nim"]);
$nama = trim($_POST["nama"]);
$jurusan = trim($_POST["jurusan"]);
$angkatan = (int) $_POST["angkatan"];

if ($id == 0 || $nim == "" || $nama == "" || $jurusan == "" || $angkatan == 0) {
    die("Semua kolom wajib diisi. <a href='tampil.php'>Kembali</a>");
}
$sql = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ?, angkatan = ?
        WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ssssi", $nim, $nama, $jurusan, $angkatan, $id);

try {
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) == 0) {
        echo "Tidak ada perubahan data.";
        echo " <a href='tampil.php'>Kembali</a>";
        exit;
    }

    header("Location: tampil.php?status=diubah");
    exit;

} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo "NIM sudah dipakai mahasiswa lain.";
    } else {
        echo "Gagal mengubah data.";
    }

    echo " <a href='form_ubah.php?id=$id'>Kembali</a>";
}