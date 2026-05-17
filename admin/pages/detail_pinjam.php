<?php
$id_pinjam = $_GET['id'];
$query = oci_parse($conn, "SELECT p.*, u.* FROM peminjaman p JOIN users u ON p.user_id = u.id WHERE p.id = :id");
oci_bind_by_name($query, ':id', $id_pinjam);
oci_execute($query);
$d = oci_fetch_array($query, OCI_ASSOC);

$daftar_barang = json_decode($d['DAFTAR_BARANG'], true);
$status = strtolower($d['STATUS']); // Ambil status untuk pengecekan kunci
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h2 class="text-3xl font-black text-slate-900">Detail Pengajuan</h2>
        <p class="text-slate-500 font-medium">ID Pinjam: #INV-<?php echo $id_pinjam; ?></p>
    </div>
    <a href="?page=peminjaman" class="bg-white text-slate-500 w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm border border-slate-100 hover:bg-rose-50 hover:text-rose-500 transition-all">
        <i class="fas fa-times text-xl"></i>
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-6">
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <h3 class="text-xl font-black mb-6 text-slate-800">Item yang Dipinjam</h3>
            <div class="space-y-4">
                <?php foreach($daftar_barang as $item): ?>
                <div class="flex justify-between items-center p-5 bg-slate-50 rounded-[1.5rem] border border-slate-100">
                    <span class="font-bold text-slate-700"><?php echo $item['nama']; ?></span>
                    <span class="bg-indigo-100 text-indigo-600 px-4 py-1 rounded-full font-black text-sm">x<?php echo $item['qty']; ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <h3 class="text-xl font-black mb-4 text-slate-800">Keperluan Peminjaman</h3>
            <p class="text-slate-600 leading-relaxed font-medium"><?php echo $d['KETERANGAN']; ?></p>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 text-center">
            <h3 class="font-black text-xs uppercase tracking-[0.2em] text-slate-400 mb-4">Status Saat Ini</h3>
            <?php if($status == 'pending'): ?>
                <span class="inline-block px-6 py-3 bg-amber-50 text-amber-600 rounded-2xl font-black uppercase text-xs tracking-widest border border-amber-100">MENUNGGU KONFIRMASI</span>
            <?php elseif($status == 'disetujui'): ?>
                <span class="inline-block px-6 py-3 bg-emerald-50 text-emerald-600 rounded-2xl font-black uppercase text-xs tracking-widest border border-emerald-100">DISETUJUI</span>
            <?php else: ?>
                <span class="inline-block px-6 py-3 bg-rose-50 text-rose-600 rounded-2xl font-black uppercase text-xs tracking-widest border border-rose-100">DITOLAK</span>
            <?php endif; ?>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <?php if($status == 'pending'): ?>
                <h3 class="font-black text-slate-800 mb-6">Berikan Respon</h3>
                <form action="proses_update_status.php" method="POST" class="space-y-3">
                    <input type="hidden" name="id_pinjam" value="<?php echo $id_pinjam; ?>">
                    <button name="status" value="disetujui" class="w-full bg-emerald-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-check"></i> SETUJUI
                    </button>
                    <button name="status" value="ditolak" class="w-full bg-rose-50 text-rose-600 py-4 rounded-2xl font-bold hover:bg-rose-100 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-times"></i> TOLAK
                    </button>
                </form>
            <?php elseif($status == 'disetujui'): ?>
                <div class="text-center">
                    <p class="text-sm text-slate-400 font-medium mb-6 italic">Peminjaman telah disetujui. Silakan cetak bukti untuk peminjam.</p>
                    <a href="cetak_invoice.php?id=<?php echo $id_pinjam; ?>" target="_blank" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-print"></i> CETAK INVOICE
                    </a>
                </div>
            <?php else: ?>
                <div class="text-center py-4">
                    <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        <i class="fas fa-ban"></i>
                    </div>
                    <p class="text-slate-500 font-bold">Permohonan Ditolak</p>
                    <p class="text-xs text-slate-400 mt-2">Data ini sudah dikunci dan tidak dapat diubah kembali.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>