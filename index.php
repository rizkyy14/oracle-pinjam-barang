<?php 
session_start(); 
include 'config.php';

// Inisialisasi variabel kosong
$userData = [
    'NAMA_LENGKAP' => '',
    'NOMOR_INDUK' => '',
    'PRODI' => 'Umum',
    'EMAIL' => ''
];

// Jika sudah login, tarik data terbaru dari database
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $queryUser = oci_parse($conn, "SELECT * FROM users WHERE id = :id");
    oci_bind_by_name($queryUser, ':id', $userId);
    oci_execute($queryUser);
    
    $row = oci_fetch_array($queryUser, OCI_ASSOC);
    if ($row) {
        $userData = $row;
    }
    oci_free_statement($queryUser);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATKelola | Pinjam Perlengkapan Kantor Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .glass-nav { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(0,0,0,0.05); }
        .hero-gradient { background: radial-gradient(circle at 10% 20%, rgb(243, 248, 255) 0%, rgb(255, 255, 255) 100%); }
        .swiper-pagination-bullet-active { background: #4f46e5 !important; }
        .modal-active { opacity: 1 !important; pointer-events: auto !important; }
        .modal-content-active { transform: scale(1) !important; }
        .form-input { width: 100%; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1rem 1.25rem; outline: none; transition: all 0.3s; }
        .form-input:focus { border-color: #4f46e5; background-color: white; box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2); }
        .swiper { padding-bottom: 50px !important; }
        /* Pastikan slide memiliki lebar yang pas saat free mode */
.swiper-slide {
    width: 340px; /* Atur lebar kartu sesuai keinginanmu */
    height: auto;
}

/* Menghilangkan transisi kaku agar terasa lebih 'organic' */
.swiper-wrapper {
    transition-timing-function: ease-out;
}
    </style>
</head>
<body class="antialiased text-slate-900 bg-white overflow-x-hidden" x-data="katalogApp()">

<div id="authModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-300">
    <div id="modalContainer" class="bg-white w-full max-w-md p-6 md:p-8 rounded-[2.5rem] shadow-2xl relative transform scale-90 transition-all duration-300 mx-4 max-h-[90vh] overflow-y-auto">
        <button onclick="toggleModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-900 z-10"><i class="fas fa-times text-xl"></i></button>
        
        <div id="loginForm">
    <h2 class="text-3xl font-extrabold mb-2 text-indigo-950">Selamat Datang</h2>
    <p class="text-slate-500 mb-6 font-medium text-sm">Masuk untuk mulai meminjam barang.</p>
    
    <form action="proses_login.php" method="POST" class="space-y-4">
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-2">Masuk Sebagai</label>
            <select name="user_type" class="form-input text-sm cursor-pointer" required>
                <option value="mahasiswa">Mahasiswa</option>
                <option value="dosen">Dosen</option>
                <option value="teknisi">Teknisi</option>
                <option value="staf">Staf</option>
            </select>
        </div>

        <input type="email" name="email" placeholder="Email @polmed.ac.id" class="form-input" required>
        <input type="password" name="password" placeholder="Password" class="form-input" required>
        
        <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">Masuk</button>
    </form>
    <p class="text-center mt-6 text-sm text-slate-500 font-medium">Belum punya akun? <a href="javascript:void(0)" onclick="switchAuth()" class="text-indigo-600 font-bold">Daftar</a></p>
</div>

        <div id="registerForm" class="hidden">
            <h2 class="text-3xl font-extrabold mb-2 text-indigo-950">Buat Akun</h2>
            <p class="text-slate-500 mb-6 font-medium text-sm">Bergabunglah dengan ATKelola.</p>
            
            <form action="proses_register.php" method="POST" class="space-y-3">
                <select id="user_type" name="user_type" onchange="toggleFields()" class="form-input text-sm cursor-pointer" required>
                    <option value="mahasiswa">Mahasiswa Polmed</option>
                    <option value="dosen">Dosen / Pengajar</option>
                    <option value="teknisi">Teknisi / Laboran</option>
                    <option value="staf">Staf Administrasi</option>
                </select>

                <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" class="form-input text-sm" required>
                <input type="text" id="nomor_induk" name="nomor_induk" placeholder="NIM" class="form-input text-sm" required>
                <input type="email" name="email" placeholder="Email" class="form-input text-sm" required>
                
                <div id="studentFields" class="grid grid-cols-2 gap-2">
                    <input type="text" name="jurusan" placeholder="Jurusan" class="form-input text-sm">
                    <input type="text" name="prodi" placeholder="Prodi" class="form-input text-sm">
                </div>

                <input type="password" name="password" placeholder="Password" class="form-input text-sm" required>
                
                <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-black transition mt-2">Daftar</button>
            </form>
            <p class="text-center mt-4 text-xs text-slate-500 font-medium">Sudah punya akun? <a href="javascript:void(0)" onclick="switchAuth()" class="text-indigo-600 font-bold">Masuk</a></p>
        </div>
    </div>
</div>

<nav x-data="{ mobileMenu: false }" class="fixed w-full top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-white shadow-sm">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex items-center gap-3">
                <div class="bg-indigo-600 p-2 rounded-xl">
                    <i class="fas fa-cube text-white text-lg"></i>
                </div>
                <span class="font-extrabold text-xl tracking-tighter text-slate-900 uppercase">ATKelola</span>
            </div>

            <div class="hidden md:flex items-center gap-8 font-bold text-sm text-slate-600">
                <a href="#" class="hover:text-indigo-600 transition">Beranda</a>
                <a href="#katalog" class="hover:text-indigo-600 transition">Katalog</a>
                <a href="#lokasi" class="hover:text-indigo-600 transition">Lokasi</a>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.outside="open = false" 
                                class="flex items-center gap-3 bg-slate-50 px-4 py-2 rounded-2xl border border-slate-100 hover:bg-indigo-50 transition-all">
                            <span class="text-slate-900"><?php echo explode(' ', $userData['NAMA_LENGKAP'])[0]; ?></span>
                            <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center text-white text-xs">
                                <?php echo substr($userData['NAMA_LENGKAP'], 0, 1); ?>
                            </div>
                        </button>
                        <div x-show="open" x-transition class="absolute right-0 mt-3 w-56 bg-white rounded-3xl shadow-xl border border-slate-100 py-2 z-50">
                            <a href="profil.php" class="block px-6 py-3 hover:bg-indigo-50 text-slate-700">Profil Saya</a>
                            <a href="histori.php" class="block px-6 py-3 hover:bg-indigo-50 text-slate-700">Histori Pinjam</a>
                            <hr class="my-2 border-slate-50">
                            <a href="logout.php" class="block px-6 py-3 text-rose-500 hover:bg-rose-50">Keluar</a>
                        </div>
                    </div>
                <?php else: ?>
                    <button onclick="toggleModal()" class="bg-indigo-600 text-white px-8 py-3 rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">Masuk</button>
                <?php endif; ?>
            </div>

            <div class="md:hidden">
                <button @click="mobileMenu = !mobileMenu" class="text-slate-600 p-2 focus:outline-none">
                    <i class="fas" :class="mobileMenu ? 'fa-times' : 'fa-bars'"></i>
                </button>
            </div>
        </div>
    </div>

    <div x-show="mobileMenu" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="md:hidden bg-white border-t border-slate-50 px-6 py-8 space-y-6 shadow-xl">
        
        <div class="flex flex-col gap-4 font-bold text-slate-600">
            <a href="#beranda" @click="mobileMenu = false" class="hover:text-indigo-600">Beranda</a>
            <a href="#katalog" @click="mobileMenu = false" class="hover:text-indigo-600">Katalog</a>
            <a href="#prosedur" @click="mobileMenu = false" class="hover:text-indigo-600">Prosedur</a>
        </div>

        <hr class="border-slate-50">

        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                    <?php echo substr($userData['NAMA_LENGKAP'], 0, 1); ?>
                </div>
                <div>
                    <p class="font-bold text-slate-900"><?php echo $userData['NAMA_LENGKAP']; ?></p>
                    <p class="text-xs text-slate-400"><?php echo $userData['EMAIL']; ?></p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <a href="profil.php" class="bg-slate-50 text-center py-3 rounded-2xl font-bold text-sm text-slate-600">Profil</a>
                <a href="histori.php" class="bg-slate-50 text-center py-3 rounded-2xl font-bold text-sm text-slate-600">Histori</a>
                <a href="logout.php" class="col-span-2 bg-rose-50 text-center py-3 rounded-2xl font-bold text-sm text-rose-500">Keluar Akun</a>
            </div>
        <?php else: ?>
            <button onclick="toggleModal()" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-bold">Masuk ke Sistem</button>
        <?php endif; ?>
    </div>
</nav>

<div class="h-20"></div>

    <section id="home" class="pt-48 pb-20 hero-gradient">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <h1 class="text-5xl md:text-7xl font-black text-slate-950 leading-tight">Inventaris Kantor <br><span class="text-indigo-600">Jadi Mudah.</span></h1>
                <p class="text-slate-500 text-xl mt-8 leading-relaxed max-w-lg font-medium">Pantau, pilih, dan pinjam perlengkapan kerja Anda hanya dalam satu platform digital yang cepat dan efisien.</p>
                <div class="flex flex-wrap gap-4 mt-12">
                    <a href="#pinjam" class="bg-indigo-600 text-white px-10 py-5 rounded-[2rem] font-black text-lg shadow-2xl shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all">Mulai Pinjam</a>
                    <a href="#katalog" class="bg-white border border-slate-200 text-slate-900 px-10 py-5 rounded-[2rem] font-bold text-lg hover:bg-slate-50 transition-all">Lihat Koleksi</a>
                </div>
            </div>
            <div class="relative" data-aos="zoom-in">
                <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=1000&auto=format&fit=crop" class="rounded-[3rem] shadow-2xl w-full">
            </div>
        </div>
    </section>

    <section id="katalog" class="py-24 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-12" data-aos="fade-up">
            <h2 class="text-5xl font-black text-slate-950">Katalog Barang</h2>
            <p class="text-slate-500 text-lg mt-3 font-medium">Geser bebas untuk menemukan perlengkapan yang Anda butuhkan.</p>
        </div>

        <div class="swiper mySwiper !overflow-visible" data-aos="fade-up">
            <div class="swiper-wrapper">
    <?php
    // Pastikan koneksi aman
    if (!$conn) {
        echo "<p class='text-red-500'>Koneksi database gagal.</p>";
    } else {
        $sql = "SELECT * FROM barang WHERE status = 'tersedia' AND stok > 0 ORDER BY id DESC";
        $stmt = oci_parse($conn, $sql);
        oci_execute($stmt);

        while ($row = oci_fetch_array($stmt, OCI_ASSOC + OCI_RETURN_NULLS)) :
    ?>
    <div class="swiper-slide !w-80 bg-white rounded-[2.5rem] p-5 border border-slate-100 hover:border-indigo-200 transition-all group shadow-sm">
        <div class="h-64 overflow-hidden rounded-[2rem] mb-6">
            <img src="<?php echo $row['GAMBAR']; ?>" 
                 class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                 alt="<?php echo $row['NAMA_BARANG']; ?>">
        </div>
        <div class="px-2">
            <div class="flex justify-between items-center mb-4">
                <span class="bg-emerald-50 text-emerald-700 px-4 py-1 rounded-full text-[10px] font-black tracking-widest uppercase border border-emerald-100">
                    <?php echo $row['STOK']; ?> Tersedia
                </span>
                <span class="text-slate-400 font-bold text-xs tracking-widest"><?php echo $row['KODE_BARANG']; ?></span>
            </div>
            <h3 class="text-2xl font-black text-indigo-950 mb-2"><?php echo $row['NAMA_BARANG']; ?></h3>
            <p class="text-slate-500 text-sm font-medium mb-6 line-clamp-2"><?php echo $row['DESKRIPSI']; ?></p>
            
            <button 
                @click="pilihBarang('<?php echo $row['ID']; ?>', '<?php echo $row['NAMA_BARANG']; ?>', <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>)"
                class="w-full bg-slate-50 border border-slate-200 py-3.5 rounded-2xl font-bold text-slate-800 hover:bg-indigo-600 hover:text-white transition-all">
                Pilih Barang
            </button>
        </div>
    </div>
    <?php 
        endwhile; 
        oci_free_statement($stmt);
    } 
    ?>
</div>
            <div class="swiper-pagination !static mt-12"></div>
        </div>
    </div>
</section>

    <section id="pinjam" class="py-24 bg-slate-50">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-5xl font-black text-slate-950">Form Peminjaman</h2>
                <p class="text-slate-500 mt-4 text-lg font-medium">Ajukan permintaan barang dengan mengisi data di bawah.</p>
            </div>

            <section id="pinjam" class="py-24 bg-slate-50">
    <div class="max-w-4xl mx-auto px-6">

        <form action="proses_pinjam.php" method="POST" enctype="multipart/form-data" class="bg-white p-8 md:p-14 rounded-[3rem] shadow-xl border border-white">
            <input type="hidden" name="data_barang" :value="JSON.stringify(keranjang)">
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Nama Lengkap</label>
            <input type="text" name="nama" value="<?php echo $userData['NAMA_LENGKAP']; ?>" class="form-input bg-slate-100" readonly>
        </div>
                <div>
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">NIM / NIP / ID</label>
            <input type="text" name="nomor_induk" value="<?php echo $userData['NOMOR_INDUK']; ?>" class="form-input bg-slate-100" readonly>
        </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
        <div>
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Prodi / Divisi</label>
            <input type="text" name="prodi" value="<?php echo $userData['PRODI'] ?? 'Umum'; ?>" class="form-input bg-slate-100" readonly>
        </div>
        <div>
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Email Institusi</label>
            <input type="text" name="email" value="<?php echo $userData['EMAIL']; ?>" class="form-input bg-slate-100" readonly>
        </div>
    </div>

            <div class="mb-6 p-6 bg-indigo-50/50 rounded-3xl border border-indigo-100">
                <label class="block text-xs font-black text-indigo-400 uppercase tracking-widest mb-4 ml-2">Daftar Barang Pinjaman</label>
                
                <div class="space-y-3 mb-4">
                    <template x-for="(item, index) in keranjang" :key="index">
                        <div class="flex justify-between items-center bg-white p-3 rounded-xl shadow-sm border border-indigo-100">
                            <span class="font-bold text-slate-700" x-text="item.nama + ' (x' + item.qty + ')' "></span>
                            <button type="button" @click="hapusBarang(index)" class="text-rose-500 hover:text-rose-700 p-2 text-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </template>
                    
                    <div x-show="keranjang.length === 0" class="text-center py-4 text-slate-400 italic text-sm">
                        Belum ada barang dipilih. Silakan klik dari katalog di atas.
                    </div>
                </div>

                <input type="hidden" name="data_barang" :value="dataInput">
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
    <div>
        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Tanggal Pinjam</label>
        <input type="date" name="tgl_pinjam" value="<?php echo date('Y-m-d'); ?>" class="form-input bg-slate-100" readonly>
    </div>
    <div>
        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Estimasi Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" min="<?php echo date('Y-m-d'); ?>" class="form-input border-indigo-200 focus:ring-indigo-500" required>
    </div>
</div>
            
            <div class="mb-6">
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Keperluan Peminjaman</label>
                <textarea name="keperluan" rows="3" class="form-input" placeholder="Contoh: Praktikum Mata Kuliah Basis Data di Lab 3" required></textarea>
            </div>

            <div class="mb-10">
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Lampiran Surat (Opsional)</label>
                <div class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-3xl p-8 text-center hover:bg-indigo-50 hover:border-indigo-300 transition-all cursor-pointer relative">
                    <input type="file" name="lampiran" class="absolute inset-0 opacity-0 cursor-pointer z-10" id="fileInput" onchange="updateFileName()">
                    <div id="uploadPlaceholder">
                        <i class="fas fa-file-pdf text-indigo-500 text-3xl mb-3"></i>
                        <p class="text-slate-500 font-bold text-sm">Klik untuk upload surat (.pdf / .jpg)</p>
                    </div>
                    <p id="fileNameDisplay" class="text-indigo-600 font-black text-sm hidden"></p>
                </div>
            </div>

            <button type="submit" 
                :disabled="keranjang.length === 0"
                class="w-full bg-indigo-600 disabled:bg-slate-300 text-white py-5 rounded-[2rem] font-black text-xl shadow-xl hover:bg-indigo-700 transition-all">
                Ajukan Peminjaman
            </button>
        </form>
    </div>
</section>
        </div>
    </section>

    <section id="lokasi" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-20 items-center">
                <div data-aos="fade-right">
                    <h2 class="text-5xl font-black text-slate-950 leading-tight mb-8">Lokasi Kami.</h2>
                    <div class="space-y-6">
                        <div class="flex gap-5">
                            <div class="bg-indigo-100 w-14 h-14 rounded-2xl flex items-center justify-center text-indigo-600 text-xl flex-shrink-0"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <h4 class="font-black text-lg text-slate-900">Pusat Inventaris</h4>
                                <p class="text-slate-500 text-sm">Gedung Pusat Teknologi, Lt. 2, Medan, Sumatera Utara</p>
                            </div>
                        </div>
                        <div class="flex gap-5">
                            <div class="bg-indigo-100 w-14 h-14 rounded-2xl flex items-center justify-center text-indigo-600 text-xl flex-shrink-0"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <h4 class="font-black text-lg text-slate-900">Kontak Cepat</h4>
                                <p class="text-slate-500 text-sm">Telp: (061) 123456 | Email: help@atkelola.id</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="h-[450px] rounded-[3rem] overflow-hidden shadow-2xl border-8 border-slate-50" data-aos="zoom-in">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.115456251234!2d98.654321!3d3.56789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303130123456789%3A0x1234567890abcdef!2sPoliteknik%20Negeri%20Medan!5e0!3m2!1sid!2sid!4v1234567890" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-950 text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="flex items-center justify-center gap-3 mb-6">
                <div class="bg-indigo-600 p-2 rounded-xl"><i class="fas fa-cube text-white"></i></div>
                <span class="font-black text-3xl tracking-tighter uppercase">ATKelola</span>
            </div>
            <p class="text-slate-500 max-w-sm mx-auto mb-10 font-medium text-sm">Solusi manajemen perlengkapan kantor modern yang transparan dan memudahkan tim kerja di Politeknik Negeri Medan.</p>
            <div class="flex justify-center gap-6 mb-10">
                <a href="#" class="text-slate-500 hover:text-white transition text-xl"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-slate-500 hover:text-white transition text-xl"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="text-slate-500 hover:text-white transition text-xl"><i class="fab fa-twitter"></i></a>
            </div>
            <div class="pt-8 border-t border-slate-900 text-[10px] text-slate-700 font-black uppercase tracking-[0.4em]">
                © 2026 ATKelola Indonesia. Semua Hak Dilindungi.
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Initialize AOS
        AOS.init({ duration: 1000, once: true });

        // Initialize Swiper
        // Initialize Swiper
// Initialize Swiper
const swiper = new Swiper(".mySwiper", {
    slidesPerView: "auto", // Mengikuti lebar konten asli agar lebih luwes
    spaceBetween: 24,      // Jarak antar kartu
    freeMode: {
        enabled: true,
        sticky: false,      // Set ke true jika ingin tetap 'nempel' sedikit saat berhenti
        momentumBounce: false,
    },
    mousewheel: {
        forceToAxis: true,
    },
    // Pagination tetap ada sebagai indikator visual
    pagination: { 
        el: ".swiper-pagination", 
        clickable: true,
        dynamicBullets: true // Biar indikatornya mengecil kalau kebanyakan
    },
});

// Gabungkan semua logic ke dalam fungsi Alpine
    function katalogApp() {
    return {
        keranjang: [],
        
        pilihBarang(id, nama, isLoggedIn) {
            if (!isLoggedIn) {
                Swal.fire({
                    title: 'Mau Pinjam Barang?',
                    text: 'Silakan login terlebih dahulu untuk mengakses layanan ATKelola.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Login Sekarang'
                }).then((result) => {
                    if (result.isConfirmed) toggleModal();
                });
                return;
            }

            // Cek apakah barang sudah ada di keranjang
            let item = this.keranjang.find(i => i.id === id);
            if (item) {
                item.qty++;
            } else {
                this.keranjang.push({ id: id, nama: nama, qty: 1 });
            }
            
            // Notifikasi kecil (Toast)
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1500
            });
            Toast.fire({ icon: 'success', title: `${nama} ditambah` });
        },

        hapusBarang(index) {
            this.keranjang.splice(index, 1);
        },

        // Getter untuk teks tampilan di form
        get teksKeranjang() {
            return this.keranjang.map(i => `${i.nama} (x${i.qty})`).join(', ');
        },

        // Getter untuk ID yang dikirim ke PHP (format JSON)
        get dataInput() {
            return JSON.stringify(this.keranjang);
        }
    }
}

        // Modal Logic
        const modal = document.getElementById('authModal');
        const modalCont = document.getElementById('modalContainer');
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');

        function toggleModal() {
            modal.classList.toggle('modal-active');
            modalCont.classList.toggle('modal-content-active');
        }

        function switchAuth() {
            loginForm.classList.toggle('hidden');
            registerForm.classList.toggle('hidden');
        }

        // Close on outside click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) toggleModal();
        });

        function toggleFields() {
    const type = document.getElementById('user_type').value;
    const studentFields = document.getElementById('studentFields');
    const inputInduk = document.getElementById('nomor_induk');

    if (type === 'mahasiswa') {
        studentFields.style.display = 'grid'; // Munculkan Jurusan & Prodi
        inputInduk.placeholder = 'NIM';
    } else {
        studentFields.style.display = 'none'; // Sembunyikan untuk selain mahasiswa
        inputInduk.placeholder = (type === 'dosen') ? 'NIP' : 'ID Pegawai';
    }
}
toggleFields();

function showLoginAlert() {
    Swal.fire({
        title: 'Akses Dibatasi',
        text: 'Silakan login terlebih dahulu untuk meminjam barang.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#4f46e5',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Login Sekarang',
        cancelButtonText: 'Nanti Saja'
    }).then((result) => {
        if (result.isConfirmed) {
            toggleModal(); // Membuka modal login yang sudah ada
        }
    });
}

function updateFileName() {
    const input = document.getElementById('fileInput');
    const placeholder = document.getElementById('uploadPlaceholder');
    const display = document.getElementById('fileNameDisplay');
    
    if (input.files.length > 0) {
        placeholder.classList.add('hidden');
        display.classList.remove('hidden');
        display.innerText = "Terpilih: " + input.files[0].name;
    }
}
    </script>
</body>
</html>