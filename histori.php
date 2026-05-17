<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Histori Pinjam | ATKelola</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 antialiased">
    <nav class="p-6">
        <div class="max-w-5xl mx-auto flex justify-between items-center bg-white/70 backdrop-blur-xl p-4 rounded-[2rem] border border-white shadow-sm">
            <a href="index.php" class="flex items-center gap-3 px-4 py-2 hover:bg-slate-100 rounded-2xl transition">
                <i class="fas fa-arrow-left text-indigo-600"></i>
                <span class="font-bold text-slate-800">Kembali</span>
            </a>
            <h1 class="font-black text-slate-900">Riwayat Peminjaman</h1>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-6">
        <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                            <th class="px-10 py-6">ID Pinjam</th>
                            <th class="px-10 py-6">Tgl Pinjam</th>
                            <th class="px-10 py-6">Status</th>
                            <th class="px-10 py-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
    <?php
    // Gunakan nama bind variable yang lebih deskriptif seperti :user_id_peminjam
    $sql = "SELECT * FROM peminjaman WHERE user_id = :id_user ORDER BY tgl_pinjam DESC";
    $stmt = oci_parse($conn, $sql);
    
    // Pastikan variabel $userId sudah ada isinya dari $_SESSION['user_id']
    $userId = $_SESSION['user_id'];
    
    // Bind dengan nama yang sama persis dengan di dalam string SQL
    oci_bind_by_name($stmt, ':id_user', $userId);
    
    // Eksekusi
    $result = oci_execute($stmt);

    // Cek jika eksekusi gagal
    if (!$result) {
        $e = oci_error($stmt);
        echo "<tr><td colspan='4' class='p-10 text-center text-rose-500'>Error: " . $e['message'] . "</td></tr>";
    } else {
        $found = false;
        while ($row = oci_fetch_array($stmt, OCI_ASSOC + OCI_RETURN_NULLS)):
            $found = true;
            $status = strtolower($row['STATUS'] ?? 'pending');
    ?>
    <tr class="hover:bg-slate-50/50 transition-colors">
        <td class="px-10 py-8">
            <span class="font-black text-slate-900">#INV-<?php echo $row['ID']; ?></span>
        </td>
        <td class="px-10 py-8">
            <p class="font-bold text-slate-600"><?php echo $row['TGL_PINJAM']; ?></p>
        </td>
        <td class="px-10 py-8">
            <?php if($status == 'pending'): ?>
                <span class="px-4 py-2 rounded-full text-[10px] font-black bg-amber-50 text-amber-600 border border-amber-100">MENUNGGU</span>
            <?php elseif($status == 'disetujui'): ?>
                <span class="px-4 py-2 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-600 border border-emerald-100">DISETUJUI</span>
            <?php else: ?>
                <span class="px-4 py-2 rounded-full text-[10px] font-black bg-rose-50 text-rose-600 border border-rose-100">DITOLAK</span>
            <?php endif; ?>
        </td>
        <td class="px-10 py-8 text-right">
            <?php if($status == 'disetujui'): ?>
                <a href="admin/cetak_invoice.php?id=<?php echo $row['ID']; ?>" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-bold text-sm underline">
                    Cetak Bukti
                </a>
            <?php else: ?>
                <span class="text-slate-300 italic text-xs">Belum tersedia</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php 
        endwhile; 
        
        if (!$found) {
            echo "<tr><td colspan='4' class='p-20 text-center text-slate-400 font-medium'>Belum ada riwayat peminjaman.</td></tr>";
        }
    }
    oci_free_statement($stmt);
    ?>
</tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>