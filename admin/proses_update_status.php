<?php
session_start();
include '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pinjam = $_POST['id_pinjam'];
    $status    = $_POST['status']; // 'approved' atau 'rejected'
    $admin_id  = $_SESSION['user_id']; // ID Admin yang memproses

    $sql = "UPDATE peminjaman SET 
            status = :stat, 
            admin_id = :aid, 
            tgl_update = CURRENT_TIMESTAMP 
            WHERE id = :id";

    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':stat', $status);
    oci_bind_by_name($stmt, ':aid', $admin_id);
    oci_bind_by_name($stmt, ':id', $id_pinjam);

    echo "<!DOCTYPE html><html><head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head><body>";

    if (oci_execute($stmt)) {
        oci_commit($conn);
        $icon = ($status == 'disetujui') ? 'success' : 'info';
        $msg  = ($status == 'disetujui') ? 'Peminjaman disetujui!' : 'Peminjaman ditolak.';
        
        echo "<script>
            Swal.fire({
                icon: '$icon',
                title: '$msg',
                text: '" . ($status == 'disetujui' ? 'Invoice siap dicetak.' : '') . "',
                confirmButtonColor: '#4f46e5'
            }).then(() => {
                window.location.href = 'dashboard.php?page=peminjaman';
            });
        </script>";
    } else {
        $e = oci_error($stmt);
        echo "<script>alert('Gagal update: " . $e['message'] . "'); window.history.back();</script>";
    }
    echo "</body></html>";
    oci_free_statement($stmt);
}