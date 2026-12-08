<?php
// Data dinamis simulasi backend PHP untuk CleanZone
$namaUser = "Mahasiswa";
$lokasiJemput = "Asrama Kampus Politeknik Negeri Lhokseumawe";
$pesananAktif = [
    'layanan' => 'Cuci Kilat Express 6 Jam',
    'status' => 'Sedang Dicuci',
    'estimasi' => '14:00 WIB',
    'progress_persen' => '50%',
    'tagihan' => 'Rp 42.000',
    'status_badge' => 'In Progress'
];
$ringkasanBulan = [
    'total_cucian' => '18.5 Kg',
    'kenaikan' => '+4.2 Kg',
    'transaksi_selesai' => '6 Transaksi'
];
$daftarLayanan = [
    [
        'id' => 'cuci-kiloan',
        'nama' => 'Cuci Kiloan',
        'desc' => 'Mulai Rp6.000/Kg',
        'tag' => 'Hemat Kampus',
        'active' => false,
        'gradient' => 'from-blue-500 to-indigo-600',
        'glow' => 'shadow-blue-500/25',
        'tag_class' => 'bg-blue-50 text-blue-700 border border-blue-100',
        'icon' => '<svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4.5 9.5H19.5L18 16.5C17.8 17.4 17 18 16.1 18H7.9C7 18 6.2 17.4 6 16.5L4.5 9.5Z" fill="white" fill-opacity="0.2" stroke="white" stroke-width="1.7" stroke-linejoin="round"/>
            <path d="M9 12V16M12 12V16M15 12V16" stroke="white" stroke-width="1.3" stroke-linecap="round"/>
            <path d="M6.5 9.5C6 7.2 7.8 5.2 10.2 5.2C11.5 5.2 12.6 6 13.2 7C13.8 6.1 14.9 5.5 16.1 5.5C18.3 5.5 19.8 7.2 19.2 9.5H6.5Z" fill="white" fill-opacity="0.95"/>
            <circle cx="12" cy="14" r="2.2" fill="white"/>
            <path d="M12 14L12.9 13.1" stroke="#2563EB" stroke-width="1.2" stroke-linecap="round"/>
            <path d="M5 20.5H19" stroke="white" stroke-width="2" stroke-linecap="round"/>
            <path d="M12 18V20.5" stroke="white" stroke-width="2"/>
            <circle cx="18" cy="3.2" r="1.2" fill="white"/>
            <circle cx="6" cy="4" r="0.8" fill="white" fill-opacity="0.8"/>
        </svg>'
    ],
    [
        'id' => 'cuci-satuan',
        'nama' => 'Cuci Satuan',
        'desc' => 'Jas, Bedcover, Sepatu',
        'tag' => 'Paling Diminati',
        'active' => true,
        'gradient' => 'from-purple-500 to-indigo-600',
        'glow' => 'shadow-purple-500/25',
        'tag_class' => 'bg-purple-50 text-purple-700 border border-purple-100',
        'icon' => '<svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 5C12 3.8 12.9 3 14 3C15.1 3 16 3.8 16 5C16 5.8 15.4 6.5 14.7 6.8L12 8" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M3.5 11.5L12 7.5L20.5 11.5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5.5 11.5L6.5 20C6.6 20.6 7.1 21 7.7 21H16.3C16.9 21 17.4 20.6 17.5 20L18.5 11.5" fill="white" fill-opacity="0.25" stroke="white" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M8 11.5L12 16.5L16 11.5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M12 11V14" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <circle cx="12" cy="18.5" r="0.9" fill="white"/>
            <path d="M19.5 2L20.2 3.8L22 4.5L20.2 5.2L19.5 7L18.8 5.2L17 4.5L18.8 3.8L19.5 2Z" fill="white"/>
            <circle cx="4.5" cy="5.5" r="1" fill="white" fill-opacity="0.8"/>
        </svg>'
    ],
    [
        'id' => 'cuci-kilat',
        'nama' => 'Cuci Kilat',
        'desc' => 'Express 6 Jam Bersih',
        'tag' => 'Butuh Cepat',
        'active' => false,
        'gradient' => 'from-amber-400 to-orange-500',
        'glow' => 'shadow-orange-500/25',
        'tag_class' => 'bg-amber-50 text-amber-700 border border-amber-100',
        'icon' => '<svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="12.5" cy="13.5" r="7.5" fill="white" fill-opacity="0.2" stroke="white" stroke-width="1.8"/>
            <path d="M12.5 6V3.5M10 3.5H15" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M18 7.5L19.5 6" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M3 11H5M2 14H4M3 17H5" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M13.5 8.5L9.5 13.5H13L11.5 18.5L16.5 13H13L13.5 8.5Z" fill="white" stroke="white" stroke-width="0.8" stroke-linejoin="round"/>
        </svg>'
    ],
    [
        'id' => 'cuci-setrika',
        'nama' => 'Cuci & Setrika',
        'desc' => 'Wangi & Rapi Lemari',
        'tag' => 'Siap Kuliah',
        'active' => false,
        'gradient' => 'from-teal-400 to-emerald-600',
        'glow' => 'shadow-emerald-500/25',
        'tag_class' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
        'icon' => '<svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8 3.5C8 4.5 9 5 9 6M12 2.5C12 3.8 13 4.2 13 5.5M16 3.5C16 4.5 17 5 17 6" stroke="white" stroke-width="1.6" stroke-linecap="round"/>
            <path d="M5.5 12V8C5.5 6.9 6.4 6 7.5 6H13.5C14.6 6 15.5 6.9 15.5 8V11.5" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M3.5 16.5C3.5 13.5 5 11.5 8 11.5H15.5C18.2 11.5 20.3 13.2 21.2 15.2C21.6 16.1 21 17 20 17H4C3.7 17 3.5 16.8 3.5 16.5Z" fill="white" fill-opacity="0.25" stroke="white" stroke-width="1.8" stroke-linejoin="round"/>
            <circle cx="11" cy="14" r="1.3" fill="white"/>
            <path d="M3 19.5H19" stroke="white" stroke-width="2" stroke-linecap="round"/>
            <path d="M5 21.5H7M10 21.5H13M16 21.5H18" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M19.5 7L20.1 8.4L21.5 9L20.1 9.6L19.5 11L18.9 9.6L17.5 9L18.9 8.4L19.5 7Z" fill="white"/>
        </svg>'
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanZone - Layanan Laundry Kampus</title>
    <!-- Tailwind CSS CDN untuk styling modern -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brandBlue: '#0D47A1',
                        brandTeal: '#38B2AC',
                        brandLight: '#81D4FA',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">

    <!-- Container Utama Desktop (Layout Grid) -->
    <div class="min-h-screen flex">

        <!-- SIDEBAR KIRI -->
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-6 sticky top-0 h-screen">
            <div>
                <!-- Logo -->
                <div class="w-full mb-10">
                    <img src="Foto/Logo.png" alt="Logo CleanZone" class="w-full h-auto object-contain">
                </div>

                <!-- Menu Navigasi Sidebar -->
                <nav class="space-y-2">
                    <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-sky-50 text-brandBlue font-semibold text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Beranda
                    </a>
                    <a href="PesanLaundry.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-brandBlue font-medium text-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Pesan Laundry
                    </a>
                    <a href="PesananSaya.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-brandBlue font-medium text-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Pesanan Saya
                    </a>
                    <a href="Aktivitas.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-brandBlue font-medium text-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Aktivitas
                    </a>
                    <a href="Profil.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-brandBlue font-medium text-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Profil
                    </a>
                </nav>
            </div>

            <!-- User Profile Box di Sidebar Bawah -->
            <div class="pt-6 border-t border-slate-100">
                <div class="flex items-center gap-3 mb-3">
                    <div class="sidebar-avatar w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-600">
                        U
                    </div>
                    <div>
                        <p class="sidebar-user-name text-xs font-bold text-slate-700">USER</p>
                        <p class="text-[11px] text-slate-400">Mahasiswa Aktif</p>
                    </div>
                </div>
                <button type="button" onclick="keluarAplikasi()" class="w-full py-2 bg-sky-50 hover:bg-sky-100 text-brandBlue text-xs font-semibold rounded-lg transition">
                    Keluar
                </button>
            </div>
        </aside>

        <!-- KONTEN UTAMA TENGAH & KANAN -->
        <main class="flex-1 p-8 grid grid-cols-1 xl:grid-cols-3 gap-8 max-w-7xl mx-auto">

            <!-- KONTEN UTAMA (2 Kolom di Kiri untuk Layar Besar) -->
            <div class="xl:col-span-2 space-y-6">

                <!-- Header Sapaan & Lokasi Jemput -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Halo, <?php echo $namaUser; ?>! 👋</h2>
                        <p class="text-sm text-slate-500 mt-1">Mau laundry apa hari ini? Pakaian bersih wangi siap jemput di kosan.</p>
                    </div>
                    <div class="bg-emerald-50 border border-emerald-100 px-4 py-2.5 rounded-xl flex items-center gap-2 self-start md:self-auto">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <div>
                            <p class="text-[10px] uppercase font-bold text-emerald-600 tracking-wider">Lokasi Jemput</p>
                            <p class="text-xs font-medium text-slate-700"><?php echo $lokasiJemput; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Banner Promo Utama -->
                <img src="Foto/Cuci.png" alt="Promo layanan cuci kilat" class="w-full h-90 rounded-3xl shadow-lg shadow-sky-100">

                <!-- Pilihan Layanan Favorit -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-bold text-slate-800 text-lg">Pilih Layanan Favorit</h4>
                        <a href="PesanLaundry.php" class="text-xs font-semibold text-brandBlue hover:underline">Lihat Semua Tarif →</a>
                    </div>
                    <p class="text-xs text-slate-400 mb-5">Pilihan paket fleksibel sesuai jadwal kuliah kamu</p>
                    
                    <!-- Grid 4 Kolom Layanan (Looping PHP) -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <?php foreach($daftarLayanan as $layanan): ?>
                        <div onclick="pilihLayananBeranda('<?php echo $layanan['id']; ?>')" class="group relative p-4 rounded-2xl border transition-all duration-300 text-center flex flex-col justify-between cursor-pointer hover:-translate-y-1 hover:shadow-lg <?php echo $layanan['active'] ? 'border-brandBlue bg-gradient-to-b from-sky-50/80 to-white shadow-md ring-2 ring-brandBlue/20' : 'border-slate-100 hover:border-slate-300 bg-white shadow-sm'; ?>">
                            <?php if($layanan['active']): ?>
                            <span class="absolute top-2.5 right-2.5 flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brandBlue opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-brandBlue"></span>
                            </span>
                            <?php endif; ?>
                            
                            <!-- Icon Logo Layanan yang Diperbarui -->
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br <?php echo $layanan['gradient']; ?> flex items-center justify-center shadow-md <?php echo $layanan['glow']; ?> mb-3.5 group-hover:scale-110 group-hover:rotate-1 transition-all duration-300">
                                <?php echo $layanan['icon']; ?>
                            </div>
                            
                            <div>
                                <h5 class="font-bold text-slate-800 text-sm group-hover:text-brandBlue transition-colors"><?php echo $layanan['nama']; ?></h5>
                                <p class="text-[11px] text-slate-500 mt-1"><?php echo $layanan['desc']; ?></p>
                            </div>
                            
                            <div>
                                <span class="mt-3.5 inline-block text-[10px] font-bold px-2.5 py-1 rounded-full transition-colors <?php echo $layanan['active'] ? 'bg-brandBlue text-white shadow-sm' : $layanan['tag_class']; ?>">
                                    <?php echo $layanan['tag']; ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Bagian Kupon & Antar Jemput -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Kupon Khusus -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-rose-500 bg-rose-50 px-2.5 py-1 rounded-full uppercase">Kupon Khusus</span>
                            <h5 class="font-bold text-slate-800 mt-2">Voucher KILAT50</h5>
                            <p class="text-xs text-slate-500 mt-1">Potongan 50% hingga Rp15.000 untuk order Cuci Kilat pertama kamu.</p>
                        </div>
                        <div class="mt-4 flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-mono font-bold bg-slate-100 px-2 py-1 rounded text-slate-700">KILAT50</span>
                            <button type="button" onclick="pakaiKupon()" class="text-xs font-semibold text-brandBlue hover:underline">Pakai Kupon →</button>
                        </div>
                    </div>

                    <!-- Antar Jemput Gratis -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full uppercase">Antar-Jemput Gratis</span>
                            <h5 class="font-bold text-slate-800 mt-2">Jadwal Shuttle Asrama</h5>
                            <p class="text-xs text-slate-500 mt-1">Driver standby di Lobby Asrama Putra & Putri setiap jam 08.00 & 16.00 WIB.</p>
                        </div>
                        <div class="mt-4 flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs text-slate-500">Radius max 3 Km Kampus</span>
                            <a href="https://www.google.com/maps/search/?api=1&query=Politeknik+Negeri+Lhokseumawe+Asrama" target="_blank" rel="noopener" class="text-xs font-semibold text-brandBlue hover:underline">Lihat Rute →</a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- PANEL INFORMASI KANAN (Sidebar Status & Ringkasan) -->
            <div class="space-y-6">

                <!-- Kotak Pesanan Aktif -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-bold text-slate-800">Pesanan Aktif</h4>
                        <span class="text-[10px] font-bold bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-full"><?php echo $pesananAktif['status_badge']; ?></span>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-sky-100 flex items-center justify-center text-lg">🧺</div>
                            <div>
                                <h5 class="font-bold text-slate-800 text-sm"><?php echo $pesananAktif['layanan']; ?></h5>
                                <p class="text-xs text-slate-400">Estimasi Selesai: <?php echo $pesananAktif['estimasi']; ?></p>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mt-4">
                            <div class="flex justify-between text-[10px] font-semibold text-slate-500 mb-1">
                                <span>Dicuci</span>
                                <span>Pengeringan</span>
                                <span>Pengantaran</span>
                            </div>
                            <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                                <div class="bg-brandBlue h-full rounded-full" style="width: 50%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-400">Total Tagihan</p>
                            <p class="font-extrabold text-brandBlue text-base"><?php echo $pesananAktif['tagihan']; ?></p>
                        </div>
                        <a href="PesananSaya.php" class="px-4 py-2 border border-brandBlue text-brandBlue text-xs font-semibold rounded-xl hover:bg-sky-50 transition block text-center">
                            Lacak Status
                        </a>
                    </div>
                </div>

                <!-- Ringkasan Bulan Ini -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
                    <h4 class="font-bold text-slate-800">Ringkasan Bulan Ini</h4>
                    
                    <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50">
                        <div class="flex items-center gap-3">
                            <span class="p-2 bg-sky-100 rounded-lg text-brandBlue">📦</span>
                            <div>
                                <p class="text-[11px] text-slate-400 font-medium">Total Cucian</p>
                                <p class="font-bold text-slate-800 text-sm"><?php echo $ringkasanBulan['total_cucian']; ?></p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-md"><?php echo $ringkasanBulan['kenaikan']; ?></span>
                    </div>

                    <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50">
                        <div class="flex items-center gap-3">
                            <span class="p-2 bg-emerald-100 rounded-lg text-emerald-600">✅</span>
                            <div>
                                <p class="text-[11px] text-slate-400 font-medium">Pesanan Selesai</p>
                                <p class="font-bold text-slate-800 text-sm"><?php echo $ringkasanBulan['transaksi_selesai']; ?></p>
                            </div>
                        </div>
                        <span class="text-xs text-slate-400">Bulan Ini</span>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-slate-600">Ada kendala pakaian?</p>
                        </div>
                        <a href="https://wa.me/628123337539?text=Halo%20CleanZone%2C%20saya%20butuh%20bantuan%20terkait%20laundry." target="_blank" rel="noopener" class="text-xs font-bold text-brandBlue hover:underline flex items-center gap-1">
                            Bantuan CS CleanZone 💬
                        </a>
                    </div>
                </div>

            </div>

        </main>

    </div>

<script>
function pilihLayananBeranda(id) {
    const mapping = {
        'cuci-kiloan': 'kiloan',
        'cuci-satuan': 'satuan',
        'cuci-kilat': 'kilat',
        'cuci-setrika': 'setrika'
    };
    window.location.href = 'PesanLaundry.php?layanan=' + (mapping[id] || 'kiloan');
}

function pakaiKupon() {
    localStorage.setItem('cleanzone_coupon', 'KILAT50');
    window.location.href = 'PesanLaundry.php?layanan=kilat&kupon=KILAT50';
}

function keluarAplikasi() {
    if (confirm('Keluar dari aplikasi?')) {
        localStorage.removeItem('cleanzone_profile');
        window.location.reload();
    }
}
</script>
<script src="avatar.js"></script>
</body>
</html>