<?php
include "koneksi.php";
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

if ($cari != "") {
    $like = "%" . $cari . "%";
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM mahasiswa WHERE nama LIKE ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");
}

$pesan = [
    "sukses"  => "Data berhasil disimpan.",
    "diubah"  => "Data berhasil diubah.",
    "nochange" => "Tidak ada perubahan data."
];
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Mahasiswa</title>
<style>
  table{border-collapse:collapse} th,td{border:1px solid #333;padding:6px}
  .btn-edit{background:#2e86de;color:#fff;padding:4px 12px;
            text-decoration:none;border-radius:4px}
  .btn-edit:hover{background:#1b5fa8}
</style>
</head>
<body>
<h2>Daftar Mahasiswa</h2>

<?php if (isset($_GET["status"]) && isset($pesan[$_GET["status"]]))
    echo "<p>" . $pesan[$_GET["status"]] . "</p>"; ?>

<form method="get" action="tampil.php">
  Cari nama : <input type="text" name="cari" value="<?php echo htmlspecialchars($cari); ?>">
  <button type="submit">Cari</button>
  <a href="tampil.php">Reset</a>
</form>
<br>

<table>
  <tr>
    <th>No</th><th>NIM</th><th>Nama</th><th>Jurusan</th>
    <th>Angkatan</th><th>Email</th><th>Tanggal Lahir</th><th>Aksi</th>
  </tr>
  <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
  <tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($row["nim"]); ?></td>
    <td><?php echo htmlspecialchars($row["nama"]); ?></td>
    <td><?php echo htmlspecialchars($row["jurusan"]); ?></td>
    <td><?php echo $row["angkatan"]; ?></td>
    <td><?php echo htmlspecialchars($row["email"]); ?></td>
    <td><?php echo htmlspecialchars($row["tanggal_lahir"]); ?></td>
    <td><a class="btn-edit" href="form_ubah.php?id=<?php echo $row["id"]; ?>">Edit</a></td>
  </tr>
  <?php } ?>
</table>
<p><a href="form_tambah.php">Tambah data</a></p>
</body>
</html>