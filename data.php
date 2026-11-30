<?php
require_once "koneksi.php";

$sql = "SELECT * FROM anggota";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        h2 {
            text-align: center;
        }

        .tambah {
            background-color: green;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #aa6517;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .detail {
            color: black;
            background-color: white;
            padding: 6px 10px;
            text-decoration: none;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 12px;
        }

        .hapus {
            color: black;
            background-color: white;
            padding: 6px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<h2>Data Anggota</h2>

<a href="form_anggota.php" class="tambah">
    + Tambah Anggota
</a>

<table>

<tr>
    <th>No</th>
    <th>No Anggota</th>
    <th>Nama Lengkap</th>
    <th>Email</th>
    <th>No HP</th>
    <th>Jenis Anggota</th>
    <th>Alamat</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;

while ($data = mysqli_fetch_assoc($query)) {
?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= htmlspecialchars($data['no_anggota']); ?></td>

    <td><?= htmlspecialchars($data['nama_lengkap']); ?></td>

    <td><?= htmlspecialchars($data['email']); ?></td>

    <td><?= htmlspecialchars($data['no_hp']); ?></td>

    <td><?= htmlspecialchars($data['jenis_anggota']); ?></td>

    <td><?= htmlspecialchars($data['alamat']); ?></td>

    <td>

        <a class="detail"
           href="edit_anggota.php?id=<?= $data['id']; ?>">
            Edit
        </a>

        <form action="hapus_anggota.php"
              method="POST"
              style="display:inline;">

            <input type="hidden"
                   name="id"
                   value="<?= $data['id']; ?>">

            <button type="submit"
                    class="hapus"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                Hapus
            </button>

        </form>

    </td>

</tr>

<?php } ?>

</table>

</body>
</html>