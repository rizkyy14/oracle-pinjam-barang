<?php
session_start();
include '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$page = $_GET['page'] ?? 'statistik';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | ATKelola</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-item-active { background: rgba(79, 70, 229, 0.1); color: #4f46e5; border-right: 4px solid #4f46e5; }
    </style>
</head>
<body class="bg-slate-50 antialiased text-slate-900">

<div class="flex min-h-screen">
    <aside class="w-72 bg-white border-r border-slate-200 hidden lg:flex flex-col sticky top-0 h-screen">
        <div class="p-8 flex items-center gap-3">
            <div class="bg-indigo-600 p-2 rounded-xl"><i class="fas fa-cube text-white"></i></div>
            <span class="font-extrabold text-xl tracking-tighter text-indigo-950 uppercase">ATKelola</span>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] px-4 mb-4">Menu Utama</p>
            <a href="?page=statistik" class="flex items-center gap-4 px-4 py-4 rounded-2xl font-bold transition-all hover:bg-indigo-50 <?php echo $page == 'statistik' ? 'sidebar-item-active' : 'text-slate-500'; ?>">
                <i class="fas fa-chart-pie"></i> Statistik
            </a>
            <a href="?page=peminjaman" class="flex items-center gap-4 px-4 py-4 rounded-2xl font-bold transition-all hover:bg-indigo-50 <?php echo $page == 'peminjaman' || $page == 'detail_pinjam' ? 'sidebar-item-active' : 'text-slate-500'; ?>">
                <i class="fas fa-exchange-alt"></i> Peminjaman
            </a>
            <a href="?page=barang" class="flex items-center gap-4 px-4 py-4 rounded-2xl font-bold transition-all hover:bg-indigo-50 <?php echo $page == 'barang' ? 'sidebar-item-active' : 'text-slate-500'; ?>">
                <i class="fas fa-box"></i> Stok Barang
            </a>
            <a href="?page=user" class="flex items-center gap-4 px-4 py-4 rounded-2xl font-bold transition-all hover:bg-indigo-50 <?php echo $page == 'user' ? 'sidebar-item-active' : 'text-slate-500'; ?>">
                <i class="fas fa-users"></i> Pengguna
            </a>
        </nav>

        <div class="p-6 border-t border-slate-100">
            <a href="../logout.php" class="flex items-center gap-4 px-4 py-4 rounded-2xl font-bold text-rose-500 hover:bg-rose-50 transition-all">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </div>
    </aside>

    <div class="flex-1">
        <header class="bg-white/80 backdrop-blur-md sticky top-0 z-40 border-b border-slate-100 px-8 py-4 flex justify-between items-center">
            <h1 class="font-black text-xl text-slate-800 capitalize"><?php echo str_replace('_', ' ', $page); ?></h1>
            <div class="flex items-center gap-4">
    <div class="text-right hidden sm:block">
        <p class="text-[10px] font-black text-indigo-600 uppercase tracking-widest"><?php echo $_SESSION['role']; ?></p>
        <p class="text-sm font-bold text-slate-900"><?php echo $_SESSION['nama_lengkap']; ?></p>
    </div>

    <div x-data="{ open: false }" class="relative">
        <button @click="open = !open" @click.outside="open = false" 
                class="w-12 h-12 rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold hover:bg-indigo-200 transition-all focus:outline-none">
            <?php echo substr($_SESSION['nama_lengkap'], 0, 1); ?>
        </button>

        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-75"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute right-0 mt-3 w-56 bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 py-3 z-50">
            
            <div class="px-6 py-3 border-b border-slate-50 mb-2 lg:hidden">
                <p class="text-xs font-black text-indigo-600 uppercase tracking-widest"><?php echo $_SESSION['role']; ?></p>
                <p class="text-sm font-bold text-slate-900 truncate"><?php echo $_SESSION['nama_lengkap']; ?></p>
            </div>
            
            <a href="../logout.php" class="flex items-center gap-3 px-6 py-3 text-sm font-bold text-rose-500 hover:bg-rose-50 transition-all">
                <i class="fas fa-sign-out-alt w-5"></i> Keluar
            </a>
        </div>
    </div>
</div>
        </header>

        <main class="p-8">
            <?php 
            switch ($page) {
                case 'user': include 'pages/user.php'; break;
                case 'barang': include 'pages/barang.php'; break;
                case 'peminjaman': include 'pages/peminjaman.php'; break;
                case 'detail_pinjam': include 'pages/detail_pinjam.php'; break;
                default: include 'pages/statistik.php'; break;
            }
            ?>
        </main>
    </div>
</div>

</body>
</html>