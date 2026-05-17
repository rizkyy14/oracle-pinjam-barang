<div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-10 border-b border-slate-50 flex justify-between items-center text-wrap">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Data Pengguna</h2>
            <p class="text-slate-500 text-sm font-medium mt-1">Total pengguna terdaftar di sistem ATKelola.</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                    <th class="px-10 py-6">Nama & Identitas</th>
                    <th class="px-10 py-6">Kontak</th>
                    <th class="px-10 py-6">Tipe User</th>
                    <th class="px-10 py-6">Hak Akses</th>
                    <th class="px-10 py-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php
                $sql = "SELECT * FROM users ORDER BY user_type DESC";
                $stmt = oci_parse($conn, $sql);
                oci_execute($stmt);
                while ($row = oci_fetch_array($stmt, OCI_ASSOC)):
                ?>
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-10 py-6">
                        <p class="font-black text-slate-900"><?php echo $row['NAMA_LENGKAP']; ?></p>
                        <p class="text-xs text-slate-400 font-bold"><?php echo $row['NOMOR_INDUK']; ?></p>
                    </td>
                    <td class="px-10 py-6">
                        <p class="text-sm font-bold text-slate-600"><?php echo $row['EMAIL']; ?></p>
                    </td>
                    <td class="px-10 py-6">
                        <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-black uppercase tracking-widest">
                            <?php echo $row['USER_TYPE']; ?>
                        </span>
                    </td>
                    <td class="px-10 py-6">
                        <span class="px-3 py-1 <?php echo $row['ROLE'] == 'admin' ? 'bg-indigo-50 text-indigo-600' : 'bg-slate-50 text-slate-400'; ?> rounded-lg text-[10px] font-black uppercase tracking-widest">
                            <?php echo $row['ROLE']; ?>
                        </span>
                    </td>
                    <td class="px-10 py-6 text-right">
                        <button class="text-slate-400 hover:text-indigo-600 p-2 transition-colors">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>