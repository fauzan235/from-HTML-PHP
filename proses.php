<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $tgl_lahir = htmlspecialchars($_POST['tgl_lahir']);
    $jenis_kelamin = isset($_POST['jenis_kelamin']) ? htmlspecialchars($_POST['jenis_kelamin']) : '';

    if (empty($nama) || empty($alamat) || empty($tgl_lahir) || empty($jenis_kelamin)) {
        echo "<h3 style='color:red;'>Semua data harus diisi!</h3>";
        echo "<a href='form.html'>Kembali ke Form</a>";
    } else {
        echo "<h2>Data Pendaftaran Kursus</h2>";
        echo "<p><strong>Nama Lengkap:</strong> $nama</p>";
        echo "<p><strong>Alamat:</strong> $alamat</p>";
        echo "<p><strong>Tanggal Lahir:</strong> $tgl_lahir</p>";
        echo "<p><strong>Jenis Kelamin:</strong> $jenis_kelamin</p>";
        echo "<br><a href='form.html'>Kembali ke Form</a>";
    }
} else {
    echo "<h3>Form belum dikirim!</h3>";
}
?>
