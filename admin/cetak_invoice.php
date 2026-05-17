<?php
include '../config.php';
$id = $_GET['id'];

// Query lengkap untuk invoice
$sql = "SELECT p.*, u.nama_lengkap, u.nomor_induk, u.prodi, u.email, adm.nama_lengkap as nama_admin 
        FROM peminjaman p 
        JOIN users u ON p.user_id = u.id 
        LEFT JOIN users adm ON p.admin_id = adm.id
        WHERE p.id = :id";
$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ':id', $id);
oci_execute($stmt);
$d = oci_fetch_array($stmt, OCI_ASSOC);
$barang = json_decode($d['DAFTAR_BARANG'], true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice - <?php echo $d['ID']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-12 shadow-lg rounded-sm border-t-8 border-indigo-600">
        <div class="flex justify-between items-start border-b-2 pb-8 mb-8">
            <div>
                <h1 class="text-3xl font-black text-indigo-600 uppercase">ATKelola Invoice</h1>
                <p class="text-slate-500 font-bold">No. Referensi: #INV-<?php echo $d['ID']; ?></p>
            </div>
            <div class="text-right text-sm text-slate-500">
                <p class="font-black text-slate-800">Manajemen Informatika</p>
                <p>Politeknik Negeri Medan</p>
                <p>Medan, Indonesia</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-10 mb-10">
            <div>
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Peminjam:</h4>
                <p class="font-bold text-lg"><?php echo $d['NAMA_LENGKAP']; ?></p>
                <p class="text-slate-600"><?php echo $d['NOMOR_INDUK']; ?> - <?php echo $d['PRODI']; ?></p>
                <p class="text-slate-600"><?php echo $d['EMAIL']; ?></p>
            </div>
            <div class="text-right">
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Periode Pinjam:</h4>
                <p class="font-bold"><?php echo $d['TGL_PINJAM']; ?> s/d</p>
                <p class="font-bold text-indigo-600"><?php echo $d['TGL_KEMBALI']; ?></p>
            </div>
        </div>

        <table class="w-full mb-10 text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 uppercase text-xs font-black">
                    <th class="p-4 border">Item Perlengkapan</th>
                    <th class="p-4 border text-center">Jumlah (Qty)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($barang as $item): ?>
                <tr>
                    <td class="p-4 border font-bold text-slate-700"><?php echo $item['nama']; ?></td>
                    <td class="p-4 border text-center font-black text-indigo-600"><?php echo $item['qty']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="grid grid-cols-2 gap-10">
            <div class="text-sm text-slate-500 italic">
                <p>* Harap mengembalikan barang tepat waktu sesuai tanggal kembali yang tertera.</p>
                <p>* Kerusakan barang menjadi tanggung jawab peminjam.</p>
            </div>
            <div class="text-center">
                <p class="text-sm text-slate-400 mb-12 uppercase font-black">Menyetujui, Admin MI</p>
                <p class="font-black text-lg underline"><?php echo $d['NAMA_ADMIN'] ?? 'Admin Sistem'; ?></p>
                <p class="text-xs text-slate-400 italic">Dicetak secara elektronik pada <?php echo date('d/m/Y H:i'); ?></p>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t text-center no-print">
            <button onclick="window.print()" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:shadow-lg transition">Cetak PDF / Print</button>
        </div>
    </div>
</body>
</html>