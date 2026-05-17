<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];
    $user_type = $_POST['user_type']; // Mahasiswa, Dosen, Teknisi, atau Staf

    // Query: Kita cari user berdasarkan Email DAN User Type
    // Kita juga ambil kolom ROLE dari database
    $sql = "SELECT * FROM USERS WHERE LOWER(EMAIL) = LOWER(:email) AND LOWER(USER_TYPE) = LOWER(:utype)";
    $stmt = oci_parse($conn, $sql);
    
    oci_bind_by_name($stmt, ':email', $email);
    oci_bind_by_name($stmt, ':utype', $user_type);
    oci_execute($stmt);

    $user = oci_fetch_array($stmt, OCI_ASSOC + OCI_RETURN_NULLS);

    echo "<!DOCTYPE html><html><head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head><body>";
    
    if ($user && password_verify($password, $user['PASSWORD'])) {
        // Simpan data penting ke session
        $_SESSION['user_id']      = $user['ID'];
        $_SESSION['nama_lengkap'] = $user['NAMA_LENGKAP'];
        $_SESSION['user_type']    = strtolower($user['USER_TYPE']); // staf, mahasiswa, dll
        $_SESSION['role']         = strtolower($user['ROLE']);      // admin atau user

        // Penentuan Redirect berdasarkan ROLE (bukan user_type)
        if ($_SESSION['role'] === 'admin') {
            $target = 'admin/dashboard.php';
        } else {
            $target = 'index.php';
        }

        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil!',
                text: 'Selamat datang, " . $user['NAMA_LENGKAP'] . "',
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                window.location.href = '$target';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: 'Email, Password, atau Tipe User salah!',
                confirmButtonColor: '#6366f1'
            }).then(() => {
                window.history.back();
            });
        </script>";
    }
    echo "</body></html>";

    oci_free_statement($stmt);
    oci_close($conn);
}