<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Ambil data user terbaru
$userId = $_SESSION['user_id'];
$query = oci_parse($conn, "SELECT * FROM users WHERE id = :id");
oci_bind_by_name($query, ':id', $userId);
oci_execute($query);
$u = oci_fetch_array($query, OCI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya | ATKelola</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 antialiased">
    <nav class="p-6">
        <div class="max-w-4xl mx-auto flex justify-between items-center bg-white/70 backdrop-blur-xl p-4 rounded-[2rem] border border-white shadow-sm">
            <a href="index.php" class="flex items-center gap-3 px-4 py-2 hover:bg-slate-100 rounded-2xl transition">
                <i class="fas fa-arrow-left text-indigo-600"></i>
                <span class="font-bold text-slate-800">Kembali</span>
            </a>
            <span class="font-black text-indigo-600 uppercase tracking-widest text-xs">Informasi Profil</span>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto p-6 space-y-6">
        <div class="bg-white rounded-[3rem] p-10 shadow-sm border border-slate-100 overflow-hidden relative">
            <div class="absolute top-0 right-0 p-10 opacity-5">
                <i class="fas fa-user-shield text-9xl"></i>
            </div>
            
            <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
                <div class="w-32 h-32 bg-indigo-600 rounded-[2.5rem] flex items-center justify-center text-white text-5xl font-black shadow-2xl shadow-indigo-200">
                    <?php echo substr($u['NAMA_LENGKAP'], 0, 1); ?>
                </div>
                <div class="text-center md:text-left">
                    <h1 class="text-3xl font-black text-slate-900"><?php echo $u['NAMA_LENGKAP']; ?></h1>
                    <p class="text-indigo-600 font-bold uppercase tracking-widest text-xs mt-2"><?php echo $u['USER_TYPE']; ?> | <?php echo $u['NOMOR_INDUK']; ?></p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12 pt-10 border-t border-slate-50">
                <div class="space-y-1">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Alamat Email</p>
                    <p class="text-lg font-bold text-slate-700"><?php echo $u['EMAIL']; ?></p>
                </div>
                <div class="space-y-1">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Program Studi / Jurusan</p>
                    <p class="text-lg font-bold text-slate-700"><?php echo $u['PRODI'] ?: '-'; ?> / <?php echo $u['JURUSAN'] ?: '-'; ?></p>
                </div>
            </div>
        </div>

        <div class="flex gap-4">
            <button class="flex-1 bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm font-bold text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-center">
                <i class="fas fa-key mb-2 block text-xl"></i> Ubah Password
            </button>
            <a href="logout.php" class="flex-1 bg-rose-50 p-6 rounded-[2rem] border border-rose-100 shadow-sm font-bold text-rose-500 hover:bg-rose-100 transition-all text-center">
                <i class="fas fa-sign-out-alt mb-2 block text-xl"></i> Keluar Akun
            </a>
        </div>
    </main>
</body>
</html>