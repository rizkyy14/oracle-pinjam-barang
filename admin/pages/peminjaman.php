<div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-10 border-b border-slate-50 flex justify-between items-center">
        <h2 class="text-2xl font-black text-slate-900">Antrean Persetujuan</h2>
        <span class="bg-slate-100 text-slate-600 px-5 py-2 rounded-full text-xs font-bold uppercase tracking-widest">Live Updates</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                    <th class="px-10 py-6">Informasi Peminjam</th>
                    <th class="px-10 py-6">Tanggal Pinjam</th>
                    <th class="px-10 py-6 text-center">Status</th>
                    <th class="px-10 py-6 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php
                $sql = "SELECT p.*, u.nama_lengkap, u.nomor_induk 
                        FROM peminjaman p 
                        JOIN users u ON p.user_id = u.id 
                        ORDER BY p.tgl_pinjam DESC";
                $stmt = oci_parse($conn, $sql);
                oci_execute($stmt);
                while ($row = oci_fetch_array($stmt, OCI_ASSOC)):
                ?>
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-10 py-8">
                        <p class="font-black text-slate-900"><?php echo $row['NAMA_LENGKAP']; ?></p>
                        <p class="text-xs text-slate-400 font-bold"><?php echo $row['NOMOR_INDUK']; ?></p>
                    </td>
                    <td class="px-10 py-8 text-slate-600 font-bold"><?php echo $row['TGL_PINJAM']; ?></td>
                    <td class="px-10 py-8 text-center">
    <?php 
        $status = strtolower($row['STATUS']);
        // Tentukan kelas warna berdasarkan status
        if ($status == 'pending') {
            $warna_kelas = 'bg-amber-50 text-amber-600 border-amber-100';
        } elseif ($status == 'disetujui') {
            $warna_kelas = 'bg-emerald-50 text-emerald-600 border-emerald-100';
        } elseif ($status == 'ditolak') {
            $warna_kelas = 'bg-rose-50 text-rose-600 border-rose-100';
        } else {
            $warna_kelas = 'bg-slate-50 text-slate-600 border-slate-100';
        }
    ?>
    <span class="px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border <?php echo $warna_kelas; ?>">
        <?php echo $row['STATUS']; ?>
    </span>
</td>
                    <td class="px-10 py-8 text-right">
                        <a href="?page=detail_pinjam&id=<?php echo $row['ID']; ?>" 
                           class="inline-flex items-center gap-2 bg-indigo-50 text-indigo-600 px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                            Detail <i class="fas fa-arrow-right"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>