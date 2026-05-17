<div class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-black text-slate-900">Manajemen Barang</h2>
        <p class="text-slate-500 font-medium mt-1">Kelola stok dan inventaris ATK Polmed.</p>
    </div>
    <button class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Barang
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php
    $sql = "SELECT * FROM barang ORDER BY id DESC";
    $stmt = oci_parse($conn, $sql);
    oci_execute($stmt);
    while ($row = oci_fetch_array($stmt, OCI_ASSOC)):
    ?>
    <div class="bg-white rounded-[2.5rem] p-6 border border-slate-100 shadow-sm hover:border-indigo-200 transition-all group">
        <div class="h-48 overflow-hidden rounded-3xl mb-6 relative">
            <img src="<?php echo $row['GAMBAR']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
            <div class="absolute top-4 left-4">
                <span class="bg-white/90 backdrop-blur-md px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest text-indigo-600 border border-white">
                    STOK: <?php echo $row['STOK']; ?>
                </span>
            </div>
        </div>
        
        <h3 class="text-xl font-black text-slate-900 mb-1"><?php echo $row['NAMA_BARANG']; ?></h3>
        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-6"><?php echo $row['KODE_BARANG']; ?></p>
        
        <div class="flex gap-3">
            <button class="flex-1 bg-slate-50 text-slate-600 py-3 rounded-xl font-bold text-xs hover:bg-indigo-50 hover:text-indigo-600 transition-all">EDIT</button>
            <button class="flex-1 bg-slate-50 text-rose-500 py-3 rounded-xl font-bold text-xs hover:bg-rose-50 transition-all">HAPUS</button>
        </div>
    </div>
    <?php endwhile; ?>
</div>