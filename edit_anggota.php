<?php
// NIM      : 250302061
// NAMA     : SALSABILA APSARINI ARDININGRUM
// PERTEMUAN: 10
require_once "koneksi.php";

$id = $_GET['id'] ?? "";

if ($id == "") {
    echo "Data anggota tidak ditemukan.";
    exit;
}

$sql = "SELECT * FROM anggota WHERE id = $id";
$query = mysqli_query($koneksi, $sql);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data anggota tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Anggota</title>
</head>

<body>

    <h2>Edit Data Anggota</h2>

    <form action="proses_update.php" method="POST">

        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <label>Nomor Anggota</label><br>
        <input type="text"
               name="no_anggota"
               value="<?= htmlspecialchars($data['no_anggota']); ?>"
               maxlength="15"
               required>
        <br><br>

        <label>Nama Lengkap</label><br>
        <input type="text"
               name="nama_lengkap"
               value="<?= htmlspecialchars($data['nama_lengkap']); ?>"
               maxlength="100"
               required>
        <br><br>

        <label>Email</label><br>
        <input type="email"
               name="email"
               value="<?= htmlspecialchars($data['email']); ?>"
               required>
        <br><br>

        <label>No HP</label><br>
        <input type="text"
               name="no_hp"
               value="<?= htmlspecialchars($data['no_hp']); ?>"
               required>
        <br><br>

        <label>Jenis Anggota</label><br>

        <select name="jenis_anggota" required>

            <option value="Mahasiswa"
                <?= $data['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>
                Mahasiswa
            </option>

            <option value="Dosen"
                <?= $data['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>
                Dosen
            </option>

            <option value="Tenaga Kependidikan"
                <?= $data['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""; ?>>
                Tenaga Kependidikan
            </option>

        </select>

        <br><br>

        <label>Alamat</label><br>

        <textarea name="alamat"
                  rows="4"
                  cols="40"
                  required><?= htmlspecialchars($data['alamat']); ?></textarea>

        <br><br>

        <button type="submit" name="update">
            Update Data
        </button>

    </form>

</body>
</html>