<?php include 'config.php'; ?>

<h2>Tambah Data Siswa</h2>

<form method="POST">
    nama_lengkap:<br>
    <input type="text" name="nama_lengkap" required><br><br>

    Kelas:<br>
    <input type="text" name="kelas" required><br><br>

    NIS:<br>
    <input type="text" name="nis" required><br><br>

    Jurusan:<br>
    <input type="text" name="jurusan" required><br><br>

    <button type="submit" name="submit">Simpan</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $nama_lengkap_lengka    = $_POST['nama_lengkap'];
    $kelas   = $_POST['kelas'];
    $nis     = $_POST['nis'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn, "INSERT INTO siswa (nama_lengkap, kelas, nis, jurusan) 
                         VALUES ('$nama_lengkap', '$kelas', '$nis', '$jurusan')");

    echo "<script>alert('Data berhasil ditambah!'); window.location='index.php';</script>";
}
?>
