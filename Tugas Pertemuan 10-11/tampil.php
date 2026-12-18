<?php
include "koneksi.php";
$sql = "SELECT * FROM mahasiswa ORDER BY id DESC";
$result = mysqli_query($koneksi, $sql);
if (!$result) {
    die("Query mahasiswa error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
        }
        .btn-edit {
        background-color: #0455ac;
        color: white;
        padding: 2px 6px;
        text-decoration: none;
        border-radius: 5px;
        }

        .btn-edit:hover {
        background-color: #0056b3;
        padding: 4px;
        }

        .search-box {
        padding: 8px;
        width: 250px;
        border: 1px solid #ccc;
        border-radius: 5px;
        }
 
        .btn-search {
        background-color: #28a745;
        color: white;
        padding: 8px 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    </style>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
<?php
if (isset($_GET["status"])) {

    if ($_GET["status"] == "berhasil") {
        echo "<p style='color: green;'>
              Data berhasil disimpan!
              </p>";
    }

    elseif ($_GET["status"] == "gagal") {
        echo "<p style='color: red;'>
              Data gagal disimpan!
              </p>";
    }
}
?>
    <table>
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Angkatan</th>
        <th>Email</th>
        <th>Tanggal Lahir</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    while ($row = mysqli_fetch_assoc($result)) {
    ?>

        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row["nim"]); ?></td>
            <td><?php echo htmlspecialchars($row["nama"]); ?></td>
            <td><?php echo htmlspecialchars($row["jurusan"]); ?></td>
            <td><?php echo htmlspecialchars($row["angkatan"]); ?></td>
            <td><?php echo htmlspecialchars($row["email"] ?? ""); ?></td>
            <td><?php echo htmlspecialchars($row["tanggal_lahir"] ?? ""); ?></td>
            <td><a href="form_ubah.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a></td>
        </tr>

    <?php
    }
    ?>
    </table>
    <p>
        <a href="form_tambah.php">Tambah data</a>
    </p>
</body>
</html>
