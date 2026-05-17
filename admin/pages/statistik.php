<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
        <h3 class="text-slate-400 font-black text-[10px] uppercase tracking-[0.2em] mb-4">Total Pinjam</h3>
        <p class="text-5xl font-black text-slate-900 leading-none">
            <?php
                $s = oci_parse($conn, "SELECT COUNT(*) AS JML FROM peminjaman");
                oci_execute($s); $r = oci_fetch_array($s, OCI_ASSOC);
                echo $r['JML'];
            ?>
        </p>
    </div>

    <div class="bg-indigo-600 p-8 rounded-[2.5rem] shadow-xl shadow-indigo-100 text-white relative overflow-hidden">
        <div class="absolute right-0 bottom-0 opacity-10"><i class="fas fa-clock text-9xl"></i></div>
        <h3 class="text-indigo-200 font-black text-[10px] uppercase tracking-[0.2em] mb-4 text-white/70">Butuh Approval</h3>
        <p class="text-5xl font-black leading-none">
            <?php
                $s = oci_parse($conn, "SELECT COUNT(*) AS JML FROM peminjaman WHERE status = 'pending'");
                oci_execute($s); $r = oci_fetch_array($s, OCI_ASSOC);
                echo $r['JML'];
            ?>
        </p>
    </div>

    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
        <h3 class="text-slate-400 font-black text-[10px] uppercase tracking-[0.2em] mb-4">Ketersediaan Stok</h3>
        <p class="text-5xl font-black text-slate-900 leading-none">
            <?php
                $s = oci_parse($conn, "SELECT SUM(stok) AS JML FROM barang");
                oci_execute($s); $r = oci_fetch_array($s, OCI_ASSOC);
                echo $r['JML'] ?? 0;
            ?>
        </p>
    </div>
</div>

<div class="bg-white p-10 rounded-[3rem] border border-slate-100">
    <div class="flex items-center gap-6">
        <div class="bg-emerald-100 text-emerald-600 w-16 h-16 rounded-[1.5rem] flex items-center justify-center text-2xl">
            <i class="fas fa-check-circle"></i>
        </div>
        <div>
            <h2 class="text-3xl font-black text-slate-900">Sistem Siap Digunakan.</h2>
            <p class="text-slate-500 font-medium">Halo Admin, semua koneksi database Oracle Polmed terpantau stabil.</p>
        </div>
    </div>
</div>