<?php
// config.php

$username = "pinjambarang"; 
$password = "ris1234";      
$database = "(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST=localhost)(PORT=1521))(CONNECT_DATA=(SERVICE_NAME=FREEPDB1)))";

// Gunakan @ untuk menyembunyikan peringatan error sistem yang berantakan di layar
$conn = @oci_connect($username, $password, $database);

if (!$conn) {
    // JANGAN gunakan die(). Kita simpan error ke variabel untuk debugging saja.
    $e = oci_error();
    $db_error = htmlentities($e['message']);
    // Log error secara internal (opsional)
    error_log("Koneksi Oracle Gagal: " . $db_error);
}

// Fungsi helper tetap ada, tapi tambahkan pengecekan koneksi
function execute_query($conn, $sql, $params = []) {
    if (!$conn) return false; // Kembalikan false jika koneksi tidak ada
    
    $stmt = oci_parse($conn, $sql);
    if (!$stmt) return false;

    foreach ($params as $key => $val) {
        // Gunakan referensi langsung ke variabel agar bind bekerja dengan benar
        oci_bind_by_name($stmt, $key, $params[$key]);
    }
    
    $success = @oci_execute($stmt);
    return $success ? $stmt : false;
}
?>