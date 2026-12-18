<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Mahasiswa</title>
</head>
<body>

    <h2>Form Tambah Mahasiswa</h2>

<?php
if (isset($_GET["status"]) && $_GET["status"] == "nim_invalid") {
    echo "<p style='color: red;'>
          NIM harus berupa angka!
          </p>";
}
?>
    <form action="proses_tambah.php" method="POST">
        <p>
            NIM:
            <input type="text" name="nim" required>
        </p>

        <p>
            Nama:
            <input type="text" name="nama" required>
        </p>

        <p>
            Jurusan:
            <select name="jurusan" required>
                <option value="">Pilih</option>
                <option value="Informatika">Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknik Komputer">Teknik Komputer</option>
            </select>
        </p>

        <p>
            Angkatan:
            <input type="number" name="angkatan" required>
        </p>

        <p>
            Email:
            <input type="email" name="email" maxlength="50" required>
        </p>

        <p>
            Tanggal Lahir:
            <input type="date" name="tanggal_lahir" required>
        </p>

        <button type="submit" name="simpan">
            Simpan Data
        </button>
    </form>
</body>
</html>