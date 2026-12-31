<?php
    include ('config.php');

    $kode_jk = $_POST['jenis_kelamin'] ?? '';
    $koneksi = new database();
    $koneksi->edit_data_peminjam(
        $_POST['kode_peminjam'] ?? '',
        $_POST['nama_peminjam'] ?? '',
        $kode_jk,
        $_POST['tanggal_lahir'] ?? '',
        $_POST['alamat'] ?? '',
        $_POST['pekerjaan'] ?? ''
    );
    header('Location: tampilkan_data_peminjam.php');
    exit;
?>