<?php include 'config.php'; ?>

<?php
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
?>

<h2>Edit Data Siswa</h2>

<form method="POST">
    nama_lengkap:<br>
    <input type="text" name="nama_lengkap" value="<?= $row['nama_lengkap'] ?>" required><br><br>

    Kelas:<br>
    <input type="text" name="kelas" value="<?= $row['kelas'] ?>" required><br><br>

    NIS:<br>
    <input type="text" name="nis" value="<?= $row['nis'] ?>" required><br><br>

    Jurusan:<br>
    <input type="text" name="jurusan" value="<?= $row['jurusan'] ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $nama_lengkap    = $_POST['nama_lengkap'];
    $kelas   = $_POST['kelas'];
    $nis     = $_POST['nis'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn, "UPDATE siswa SET 
                         nama_lengkap='$nama_lengkap', 
                         kelas='$kelas', 
                         nis='$nis', 
                         jurusan='$jurusan' 
                         WHERE id='$id'");

    echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
}
?>
