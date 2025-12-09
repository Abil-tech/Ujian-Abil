<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
</head>
<body>

<h2>Data Siswa</h2>
<a href="tambah.php">Tambah Data</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama Lengkap</th>
        <th>NIS</th>
        <th>Kelas</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM siswa ORDER BY id DESC");

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['nama_lengkap']."</td>
                <td>".$row['nis']."</td>
                <td>".$row['kelas']."</td>
                <td>".$row['jurusan']."</td>
                <td>
                    <a href='edit.php?id=".$row['id']."'>Edit</a> |
                    <a href='hapus.php?id=".$row['id']."' onclick='return confirm(\"Hapus data?\")'>Hapus</a>
                </td>
            </tr>";
    }
    ?>
</table>

</body>
</html>
