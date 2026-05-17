<?php
include 'config.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!$conn) {
        die("Koneksi database bermasalah.");
    }

    $nama       = $_POST['nama_lengkap'];
    $induk      = $_POST['nomor_induk'];
    $email      = $_POST['email'];
    $user_type  = $_POST['user_type'];
    $jurusan    = ($user_type == 'mahasiswa') ? $_POST['jurusan'] : null;
    $prodi      = ($user_type == 'mahasiswa') ? $_POST['prodi'] : null;
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nomor_induk, nama_lengkap, email, password, user_type, jurusan, prodi, role) 
            VALUES (:induk, :nama, :email, :pass, :utype, :jur, :prodi, 'user')";

    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':induk', $induk);
    oci_bind_by_name($stmt, ':nama', $nama);
    oci_bind_by_name($stmt, ':email', $email);
    oci_bind_by_name($stmt, ':pass', $password);
    oci_bind_by_name($stmt, ':utype', $user_type);
    oci_bind_by_name($stmt, ':jur', $jurusan);
    oci_bind_by_name($stmt, ':prodi', $prodi);

    $execute = oci_execute($stmt);

    // Bagian Popup Sukses/Gagal
    echo "<!DOCTYPE html><html><head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head><body>";
    if ($execute) {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Registrasi Berhasil!',
                text: 'Akun kamu sudah terdaftar, silakan login.',
                confirmButtonColor: '#4f46e5',
                confirmButtonText: 'Mantap!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'index.php';
                }
            });
        </script>";
    } else {
        $e = oci_error($stmt);
        $msg = addslashes($e['message']);
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Waduh, Gagal!',
                text: 'Error: $msg',
                confirmButtonColor: '#ef4444'
            }).then(() => {
                window.history.back();
            });
        </script>";
    }
    echo "</body></html>";

    oci_free_statement($stmt);
    oci_close($conn);
}