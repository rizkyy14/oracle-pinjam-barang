<?php
session_start();
include 'config.php';

// Aktifkan laporan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id     = $_SESSION['user_id'];
    $keperluan   = $_POST['keperluan'];
    $data_barang = $_POST['data_barang'];
    $tgl_pinjam  = $_POST['tgl_pinjam'];  // Dari input readonly
    $tgl_kembali = $_POST['tgl_kembali'];

    // 2. Handle Upload Lampiran
    $nama_file = null;
    if (isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] == 0) {
        $target_dir = "uploads/surat_keterangan_peminjaman_barang/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        $ext = pathinfo($_FILES["lampiran"]["name"], PATHINFO_EXTENSION);
        $nama_file = "SRT_" . time() . "." . $ext;
        move_uploaded_file($_FILES["lampiran"]["tmp_name"], $target_dir . $nama_file);
    }

    // 3. Query Insert - Gunakan v_ sebagai prefix bind agar aman
    $sql = "INSERT INTO peminjaman (
                user_id, 
                daftar_barang, 
                keterangan, 
                lampiran, 
                status, 
                tgl_pinjam,
                tgl_kembali
            ) VALUES (
                :v_uid, 
                :v_barang, 
                :v_kep, 
                :v_lamp, 
                'pending', 
                TO_DATE(:v_tgl_pinjam, 'YYYY-MM-DD'),
                TO_DATE(:v_tgl_kembali, 'YYYY-MM-DD')
            )";

    $stmt = oci_parse($conn, $sql);

    // Binding dengan variabel yang sudah pasti ada nilainya
oci_bind_by_name($stmt, ':v_uid', $user_id);
    oci_bind_by_name($stmt, ':v_barang', $data_barang);
    oci_bind_by_name($stmt, ':v_kep', $keperluan);
    oci_bind_by_name($stmt, ':v_lamp', $nama_file);
    oci_bind_by_name($stmt, ':v_tgl_pinjam', $tgl_pinjam);
    oci_bind_by_name($stmt, ':v_tgl_kembali', $tgl_kembali);

    $execute = oci_execute($stmt); // Gunakan manual commit

    echo "<!DOCTYPE html><html><head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head><body>";

    if ($execute) {
        oci_commit($conn); // Simpan permanen ke DB
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data peminjaman telah tersimpan.',
                confirmButtonColor: '#4f46e5'
            }).then(() => { window.location.href = 'index.php'; });
        </script>";
    } else {
        $e = oci_error($stmt);
        oci_rollback($conn); // Batalkan jika gagal
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Database Error',
                text: 'Pesan: " . addslashes($e['message']) . "',
                confirmButtonColor: '#ef4444'
            }).then(() => { window.history.back(); });
        </script>";
    }
    echo "</body></html>";

    oci_free_statement($stmt);
    oci_close($conn);
}