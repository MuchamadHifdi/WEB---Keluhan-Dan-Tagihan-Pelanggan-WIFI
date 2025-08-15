<?php
include "../../inc/koneksi.php"; // Sesuaikan path sesuai lokasi file koneksi.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_keluhan = $_POST['id_keluhan'];
    $ditangani_oleh = $_POST['ditangani_oleh'];

    // Query untuk mengupdate kolom "ditangani_oleh"
    $query_update = "UPDATE tb_keluhanplg SET ditangani_oleh = '$ditangani_oleh', status = 'Diproses' WHERE id_keluhan = '$id_keluhan'";

    // Jalankan query dan cek koneksi
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>
        alert('Keluhan berhasil diperbarui!');
        window.location.href = '?page=kelola-keluhan';
    </script>";
    
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
