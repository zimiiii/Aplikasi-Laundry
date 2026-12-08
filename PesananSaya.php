<?php
// Data dinamis simulasi untuk PesananSaya CleanZone
$namaUser = "Mahasiswa";

// Daftar Pesanan Aktif (Dalam Proses)
$pesananAktifList = [
    [
        'id' => '#0B3DD771',
        'layanan' => 'Cuci Kilat Express 6 Jam',
        'kategori' => 'Pakaian Kiloan',
        'berat' => '1 Kg',
        'harga_satuan' => 'Rp 30.000 / Kg',
        'tanggal_pesan' => '15 Maret 2026, 10:00 WIB',
        'estimasi_selesai' => 'Hari ini, 16:00 WIB (6 Jam)',
        'outlet' => 'CleanZone Express Hub Kampus',
        'total' => 'Rp 42.000',
        'subtotal' => 'Rp 30.000',
        'ongkir' => 'Rp 10.000',
        'biaya_layanan' => 'Rp 2.000',
        'status_badge' => 'Sedang Diproses',
        'badge_class' => 'bg-emerald-50 text-emerald-600 border border-emerald-200/70',
        'kurir_status' => 'Kurir Sedang Menuju Lokasi Anda',
        'progress_step' => 2, // 1: Dijemput, 2: Dicuci, 3: Pengeringan, 4: Pengantaran
        'step_name' => 'Sedang Dicuci',
        'telepon' => '0812 3337 539',
        'alamat' => 'Asrama - Baskin Layaknwa, No. 3812, Belantas, Medan',
        'catatan' => 'Tolong hubungi via WhatsApp saat driver sudah standby di lobby.',
        'gradient' => 'from-amber-400 to-orange-500',
        'glow' => 'shadow-orange-500/25',
        'icon' => '<svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="12.5" cy="13.5" r="7.5" fill="white" fill-opacity="0.2" stroke="white" stroke-width="1.8"/>
            <path d="M12.5 6V3.5M10 3.5H15" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M18 7.5L19.5 6" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M3 11H5M2 14H4M3 17H5" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M13.5 8.5L9.5 13.5H13L11.5 18.5L16.5 13H13L13.5 8.5Z" fill="white" stroke="white" stroke-width="0.8" stroke-linejoin="round"/>
        </svg>'
    ],
    [
        'id' => '#0B3DD765',
        'layanan' => 'Cuci Kilat',
        'kategori' => 'Pakaian Kiloan',
        'berat' => '1.5 Kg',
        'harga_satuan' => 'Rp 28.000 / Kg',
        'tanggal_pesan' => '15 Maret 2026, 12:00 PM',
        'estimasi_selesai' => 'Hari ini, 18:00 WIB',
        'outlet' => 'CleanZone Stasiun Asrama Barat',
        'total' => 'Rp 42.000',
        'subtotal' => 'Rp 30.000',
        'ongkir' => 'Rp 10.000',
        'biaya_layanan' => 'Rp 2.000',
        'status_badge' => 'Menunggu Kurir',
        'badge_class' => 'bg-amber-50 text-amber-600 border border-amber-200/70',
        'kurir_status' => 'Mencari Kurir Shuttle Terdekat...',
        'progress_step' => 1,
        'step_name' => 'Menunggu Kurir',
        'telepon' => '0812 3337 539',
        'alamat' => 'Asrama - Baskin Layaknwa, No. 3812, Belantas, Lotan Laundry & Still',
        'catatan' => 'Catatan khusus: sus potihan konson...',
        'gradient' => 'from-amber-400 to-orange-500',
        'glow' => 'shadow-orange-500/25',
        'icon' => '<svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="12.5" cy="13.5" r="7.5" fill="white" fill-opacity="0.2" stroke="white" stroke-width="1.8"/>
            <path d="M12.5 6V3.5M10 3.5H15" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M18 7.5L19.5 6" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M3 11H5M2 14H4M3 17H5" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M13.5 8.5L9.5 13.5H13L11.5 18.5L16.5 13H13L13.5 8.5Z" fill="white" stroke="white" stroke-width="0.8" stroke-linejoin="round"/>
        </svg>'
    ],
    [
        'id' => '#0B3DD750',
        'layanan' => 'Cuci Kilat',
        'kategori' => 'Pakaian Kiloan',
        'berat' => '1 Kg',
        'harga_satuan' => 'Rp 30.000 / Kg',
        'tanggal_pesan' => '15 Maret 2026, 12:00 PM',
        'estimasi_selesai' => 'Hari ini, 17:30 WIB',
        'outlet' => 'CleanZone Asrama Hub',
        'total' => 'Rp 42.000',
        'subtotal' => 'Rp 30.000',
        'ongkir' => 'Rp 10.000',
        'biaya_layanan' => 'Rp 2.000',
        'status_badge' => 'Sedang Dijemput',
        'badge_class' => 'bg-emerald-50 text-emerald-600 border border-emerald-200/70',
        'kurir_status' => 'Kurir Menuju Lokasi Penjemputan',
        'progress_step' => 1,
        'step_name' => 'Sedang Dijemput',
        'telepon' => '0812 3337 539',
        'alamat' => 'Asrama - Baskin Layaknwa, No. 3. 3812, Ayavos, Lotan Liaaundry & Stil.',
        'catatan' => 'Total: Sallbtotal Layanan hilaga Rp. 42.000',
        'gradient' => 'from-blue-500 to-indigo-600',
        'glow' => 'shadow-blue-500/25',
        'icon' => '<svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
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
    ]
];

// Daftar Pesanan Selesai (Riwayat)
$pesananSelesaiList = [
    [
        'id' => '#0B3DD620',
        'layanan' => 'Cuci Satuan - Jas & Gaun',
        'kategori' => 'Cuci Satuan',
        'berat' => '2 Pcs',
        'harga_satuan' => 'Rp 20.000 / Pcs',
        'tanggal_pesan' => '12 Maret 2026, 14:00 WIB',
        'estimasi_selesai' => '13 Maret 2026, 14:00 WIB (Selesai)',
        'outlet' => 'CleanZone Premium Station',
        'total' => 'Rp 52.000',
        'subtotal' => 'Rp 40.000',
        'ongkir' => 'Rp 10.000',
        'biaya_layanan' => 'Rp 2.000',
        'status_badge' => 'Selesai',
        'badge_class' => 'bg-slate-100 text-slate-700 border border-slate-200',
        'kurir_status' => 'Pakaian Telah Diserahkan di Kamar Asrama',
        'progress_step' => 4,
        'step_name' => 'Selesai',
        'telepon' => '0812 3337 539',
        'alamat' => 'Asrama - Baskin Layaknwa, No. 3812',
        'catatan' => 'Selesai rapi, wangi tahan lama.',
        'gradient' => 'from-purple-500 to-indigo-600',
        'glow' => 'shadow-purple-500/25',
        'icon' => '<svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 5C12 3.8 12.9 3 14 3C15.1 3 16 3.8 16 5C16 5.8 15.4 6.5 14.7 6.8L12 8" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M3.5 11.5L12 7.5L20.5 11.5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5.5 11.5L6.5 20C6.6 20.6 7.1 21 7.7 21H16.3C16.9 21 17.4 20.6 17.5 20L18.5 11.5" fill="white" fill-opacity="0.25" stroke="white" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M8 11.5L12 16.5L16 11.5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M12 11V14" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <circle cx="12" cy="18.5" r="0.9" fill="white"/>
            <path d="M19.5 2L20.2 3.8L22 4.5L20.2 5.2L19.5 7L18.8 5.2L17 4.5L18.8 3.8L19.5 2Z" fill="white"/>
            <circle cx="4.5" cy="5.5" r="1" fill="white" fill-opacity="0.8"/>
        </svg>'
    ]
];

foreach ($pesananAktifList as &$pesanan) {
    $pesanan['status_badge'] = 'Selesai';
    $pesanan['badge_class'] = 'bg-emerald-50 text-emerald-600 border border-emerald-200/70';
    $pesanan['kurir_status'] = 'Pesanan telah selesai dan diterima.';
    $pesanan['progress_step'] = 4;
    $pesanan['step_name'] = 'Selesai';
    $pesanan['estimasi_selesai'] = 'Selesai';
}
unset($pesanan);

$pesananSelesaiList = array_merge($pesananAktifList, $pesananSelesaiList);
$pesananAktifList = [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - CleanZone</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brandBlue: '#0D47A1',
                        brandSky: '#38BDF8',
                        brandTeal: '#38B2AC',
                        brandLight: '#81D4FA',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen">

    <!-- Container Utama Desktop (Layout Grid) -->
    <div class="min-h-screen flex">

        <!-- SIDEBAR KIRI (Identik dengan index.php) -->
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-6 sticky top-0 h-screen shrink-0">
            <div>
                <!-- Logo -->
                <div class="w-full mb-10">
                    <a href="index.php">
                        <img src="Foto/Logo.png" alt="Logo CleanZone" class="w-full h-auto object-contain">
                    </a>
                </div>

                <!-- Menu Navigasi Sidebar -->
                <nav class="space-y-2">
                    <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-brandBlue font-medium text-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Beranda
                    </a>
                    <a href="PesanLaundry.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-brandBlue font-medium text-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Pesan Laundry
                    </a>
                    <!-- Pesanan Saya Aktif -->
                    <a href="PesananSaya.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-sky-50 text-brandBlue font-semibold text-sm">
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
                <a href="index.php" class="w-full py-2 bg-sky-50 hover:bg-sky-100 text-brandBlue text-xs font-semibold rounded-lg transition block text-center">
                    Keluar
                </a>
            </div>
        </aside>

        <!-- KONTEN UTAMA & DETAIL PANEL -->
        <main class="flex-1 p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-7xl mx-auto">

            <!-- KOLOM KIRI (DAFTAR PESANAN) - 8 Kolom -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Header Halaman & Tab Navigasi -->
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pesanan Saya</h1>
                    
                    <!-- Tabs: Dalam Proses & Selesai -->
                    <div class="flex items-center gap-8 border-b border-slate-200 mt-4 text-sm font-semibold">
                        <button type="button" onclick="gantiTab('aktif')" id="tab-aktif" 
                                class="pb-3 border-b-2 border-transparent text-slate-400 hover:text-slate-600 font-medium transition">
                            Dalam Proses
                        </button>
                        <button type="button" onclick="gantiTab('selesai')" id="tab-selesai" 
                                class="pb-3 border-b-2 border-[#0284C7] text-[#0284C7] font-bold transition">
                            Selesai
                        </button>
                    </div>
                </div>

                <!-- Bagian Daftar Pesanan Aktif -->
                <div id="section-aktif" class="space-y-4 hidden">
                    <h2 class="text-xs font-bold text-slate-600 uppercase tracking-wider">Daftar Pesanan (Pesanan Aktif)</h2>
                    <p class="text-sm text-slate-400">Tidak ada pesanan dalam proses.</p>

                    <?php foreach($pesananAktifList as $index => $item): ?>
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-200 space-y-4">
                        
                        <!-- Header Kartu: Judul Layanan & Badge Status -->
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                            <div>
                                <h3 class="font-bold text-slate-900 text-base"><?php echo $item['layanan']; ?></h3>
                                <div class="text-[11px] text-slate-400 mt-1 space-y-0.5">
                                    <p>Kode/ID Pesanan: <span class="font-semibold text-slate-700"><?php echo $item['id']; ?></span></p>
                                    <p>Pemesanan: <?php echo $item['tanggal_pesan']; ?></p>
                                    <p>Estimasi selesai: <span class="font-medium text-slate-600"><?php echo $item['estimasi_selesai']; ?></span></p>
                                </div>
                            </div>
                            <span class="inline-flex self-start px-3 py-1 rounded-full text-xs font-bold <?php echo $item['badge_class']; ?>">
                                <?php echo $item['status_badge']; ?>
                            </span>
                        </div>

                        <!-- Baris Rincian Item Cucian dengan Logo Ikon Modern -->
                        <div class="p-3.5 rounded-xl bg-slate-50/70 border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <!-- Wadah Ikon Logo Berwarna -->
                                <div class="w-11 h-11 rounded-xl bg-gradient-to-br <?php echo $item['gradient']; ?> flex items-center justify-center text-white shadow-sm <?php echo $item['glow']; ?> shrink-0">
                                    <?php echo $item['icon']; ?>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-xs">Pakaian</h4>
                                    <p class="text-[11px] text-slate-400 font-medium"><?php echo $item['kategori']; ?></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-slate-800 text-xs block"><?php echo $item['berat']; ?></span>
                                <span class="text-[11px] text-slate-400 font-medium"><?php echo $item['harga_satuan']; ?></span>
                            </div>
                        </div>

                        <!-- Outlet / Penjemputan -->
                        <div class="text-xs text-slate-500">
                            <p class="text-[11px] text-slate-400">Nama Outlet / Layanan</p>
                            <p class="font-semibold text-slate-700 mt-0.5"><?php echo $item['outlet']; ?></p>
                            <p class="text-[11px] text-slate-400 mt-1 truncate max-w-xl"><?php echo $item['alamat']; ?></p>
                        </div>

                        <!-- Footer: Total Harga & Aksi Tombol -->
                        <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase font-semibold">Total Harga</p>
                                <p class="text-lg font-extrabold text-slate-900"><?php echo $item['total']; ?></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="muatDetailPesanan(<?php echo $index; ?>, 'aktif')" 
                                        class="px-5 py-2 bg-[#38BDF8] hover:bg-[#0284C7] active:scale-95 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Lacak
                                </button>
                                <button type="button" onclick="muatDetailPesanan(<?php echo $index; ?>, 'aktif')" 
                                        class="px-5 py-2 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs rounded-xl transition">
                                    Detail
                                </button>
                            </div>
                        </div>

                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Bagian Riwayat Pesanan Selesai (Hidden Default) -->
                <div id="section-selesai" class="space-y-4">
                    <h2 class="text-xs font-bold text-slate-600 uppercase tracking-wider">Riwayat Pesanan (Selesai)</h2>
                    <div id="pesanan-baru-container" class="space-y-4"></div>

                    <?php foreach($pesananSelesaiList as $index => $item): ?>
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-200 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                            <div>
                                <h3 class="font-bold text-slate-900 text-base"><?php echo $item['layanan']; ?></h3>
                                <div class="text-[11px] text-slate-400 mt-1 space-y-0.5">
                                    <p>Kode/ID Pesanan: <span class="font-semibold text-slate-700"><?php echo $item['id']; ?></span></p>
                                    <p>Pemesanan: <?php echo $item['tanggal_pesan']; ?></p>
                                    <p>Status: <span class="font-medium text-emerald-600">Selesai & Diterima</span></p>
                                </div>
                            </div>
                            <span class="inline-flex self-start px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200/60">
                                Selesai
                            </span>
                        </div>

                        <div class="p-3.5 rounded-xl bg-slate-50/70 border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-gradient-to-br <?php echo $item['gradient']; ?> flex items-center justify-center text-white shadow-sm <?php echo $item['glow']; ?> shrink-0">
                                    <?php echo $item['icon']; ?>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-xs"><?php echo $item['layanan']; ?></h4>
                                    <p class="text-[11px] text-slate-400 font-medium"><?php echo $item['kategori']; ?></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-slate-800 text-xs block"><?php echo $item['berat']; ?></span>
                                <span class="text-[11px] text-slate-400 font-medium"><?php echo $item['harga_satuan']; ?></span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase font-semibold">Total Pembayaran</p>
                                <p class="text-lg font-extrabold text-slate-900"><?php echo $item['total']; ?></p>
                            </div>
                            <button type="button" onclick="cetakInvoice(<?php echo $index; ?>)" 
                                    class="px-5 py-2 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs rounded-xl transition">
                                Lihat Invoice
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>

            <!-- KOLOM KANAN (DETAIL PESANAN & STATUS TRACKER) - 4 Kolom -->
            <div class="lg:col-span-4" id="panel-detail-pesanan">
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-5 sticky top-8">
                    
                    <div>
                        <h2 class="font-bold text-slate-900 text-lg">Detail Pesanan</h2>
                        <p id="detail-id" class="text-xs text-slate-400 font-medium mt-0.5">ID Pesanan: #0B3DD771</p>
                    </div>

                    <!-- Alamat Penjemputan & Pengantaran -->
                    <div class="space-y-1.5 text-xs">
                        <p class="font-bold text-slate-800">Alamat Penjemputan & Pengantaran</p>
                        <div class="text-slate-600 space-y-1 bg-slate-50/70 p-3 rounded-xl border border-slate-100">
                            <p class="font-medium text-slate-700">Nama: <span id="detail-nama" class="font-normal text-slate-600">Admin</span></p>
                            <p class="font-medium text-slate-700">Nomor Telepon: <span id="detail-telepon" class="font-normal text-slate-600">0912 3337539</span></p>
                            <p class="font-medium text-slate-700">Alamat Lengkap: <span id="detail-alamat" class="font-normal text-slate-600">Asrama Layaknwa, CAndia, Ayavos, lotan Liaundry & Stil.</span></p>
                            <p class="font-medium text-slate-700">Catatan khusus: <span id="detail-catatan" class="font-normal text-slate-500 italic">Tolong telepon saat di lobby.</span></p>
                        </div>
                    </div>

                    <!-- Ringkasan Layanan & Berat -->
                    <div class="flex items-center justify-between p-3 rounded-xl bg-sky-50/50 border border-sky-100 text-xs">
                        <span id="detail-layanan" class="font-bold text-slate-800">Cuci Kilat Express 6 Jam</span>
                        <span id="detail-berat" class="font-bold text-[#0284C7] bg-white px-2 py-0.5 rounded-md shadow-xs">1 Kg</span>
                    </div>

                    <!-- Status Kurir & Tracker Progress Bar -->
                    <div class="space-y-3 pt-1">
                        <div class="flex items-center gap-2 text-xs font-semibold text-[#0284C7] bg-[#E1F3FE]/70 p-2.5 rounded-xl border border-sky-100">
                            <svg class="w-5 h-5 text-[#0284C7] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                            <span id="detail-kurir-status">Kurir Sedang Menuju Lokasi Anda</span>
                        </div>

                        <!-- Progress Dots Sesuai Gambar -->
                        <div class="py-2">
                            <div class="relative flex items-center justify-between">
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-1 bg-slate-200 -z-0"></div>
                                <div id="progress-bar-fill" class="absolute left-0 top-1/2 -translate-y-1/2 w-1/2 h-1 bg-[#38BDF8] -z-0 transition-all duration-300"></div>

                                <!-- Step 1: Penjemputan -->
                                <div class="w-4 h-4 rounded-full bg-[#38BDF8] border-2 border-white shadow-xs z-10"></div>
                                <!-- Step 2: Dicuci -->
                                <div class="w-4 h-4 rounded-full bg-[#38BDF8] border-2 border-white shadow-xs z-10"></div>
                                <!-- Step 3: Pengeringan -->
                                <div class="w-4 h-4 rounded-full bg-slate-300 border-2 border-white shadow-xs z-10"></div>
                                <!-- Step 4: Diantar -->
                                <div class="w-4 h-4 rounded-full bg-slate-300 border-2 border-white shadow-xs z-10"></div>
                            </div>
                            <div class="flex justify-between text-[10px] text-slate-400 font-medium mt-2">
                                <span>Dijemput</span>
                                <span class="font-bold text-[#0284C7]">Dicuci</span>
                                <span>Kering</span>
                                <span>Selesai</span>
                            </div>
                        </div>

                        <p class="text-xs text-center font-bold text-slate-700 bg-slate-50 py-1.5 rounded-lg border border-slate-100">
                            Status: <span id="detail-step-name" class="text-brandBlue font-extrabold">Sedang Dicuci</span>
                        </p>
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="pt-2">
                        <p class="font-bold text-xs text-slate-800 mb-2.5">Rincian Biaya</p>
                        
                        <div class="space-y-1.5 text-xs">
                            <div class="flex justify-between text-slate-500">
                                <span>Subtotal</span>
                                <span id="detail-subtotal" class="font-medium text-slate-800">Rp 30.000</span>
                            </div>
                            <div class="flex justify-between text-slate-500">
                                <span>Biaya Pengantaran</span>
                                <span id="detail-ongkir" class="font-medium text-slate-800">Rp 10.000</span>
                            </div>
                            <div class="flex justify-between text-slate-500">
                                <span>Biaya Layanan</span>
                                <span class="font-medium text-slate-800">Rp 2.000</span>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 my-3"></div>

                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-800 text-sm">Total Pembayaran</span>
                            <span id="detail-total" class="font-extrabold text-slate-900 text-base">Rp 42.000</span>
                        </div>
                    </div>

                    <!-- Tombol Aksi Bawah -->
                    <div class="space-y-2 pt-1">
                        <button type="button" onclick="hubungiAdmin()" 
                                class="w-full py-3 bg-[#38BDF8] hover:bg-[#0284C7] active:scale-98 text-white font-bold text-xs rounded-xl shadow-xs transition text-center block tracking-wide">
                            Hubungi Admin
                        </button>
                        <button type="button" id="tombol-batal-pesanan" onclick="batalPesanan()" 
                                class="w-full py-2.5 border border-rose-200 text-rose-500 hover:bg-rose-50 active:scale-98 font-semibold text-xs rounded-xl transition text-center block">
                            Batal Pesanan
                        </button>
                    </div>

                </div>
            </div>

        </main>

    </div>

    <!-- Script Interaktif untuk Tabs & Switch Detail Pesanan -->
    <script>
        const dataAktif = <?php echo json_encode($pesananAktifList); ?>;
        const dataSelesai = <?php echo json_encode($pesananSelesaiList); ?>;
        let pesananTerpilih = null;
        let tipePesananTerpilih = 'selesai';

        const pesananBaru = JSON.parse(localStorage.getItem('cleanzone_orders') || '[]');
        if (!Array.isArray(pesananBaru)) {
            throw new Error('Data riwayat pesanan tidak valid.');
        }
        pesananBaru.forEach((data) => {
            data.status_badge = 'Selesai';
            data.badge_class = 'bg-emerald-50 text-emerald-600 border border-emerald-200/70';
            data.gradient = 'from-emerald-400 to-teal-500';
            data.glow = 'shadow-emerald-500/25';
            data.harga_satuan = data.subtotal;
            data.estimasi_selesai = 'Selesai';
            data.biaya_layanan = 'Rp 2.000';
            data.kurir_status = 'Pesanan telah selesai dan diterima.';
            data.progress_step = 4;
            data.step_name = 'Selesai';
            dataSelesai.unshift(data);
        });
        localStorage.setItem('cleanzone_orders', JSON.stringify(pesananBaru));

        if (localStorage.getItem('cleanzone_reward_override_granted') !== 'true') {
            localStorage.setItem('cleanzone_reward_override', 'active');
            localStorage.setItem('cleanzone_reward_override_granted', 'true');
        }

        function renderPesananBaru() {
            const container = document.getElementById('pesanan-baru-container');
            if (!container) return;
            container.innerHTML = '';
            pesananBaru.forEach((data, index) => {
                const kartu = document.createElement('div');
                kartu.className = 'bg-white p-5 rounded-2xl border border-emerald-200 shadow-sm space-y-4';
                const detailIndex = dataSelesai.findIndex(item => item.id === data.id);
                kartu.innerHTML = `
                    <div class="flex items-start justify-between gap-2">
                        <div><h3 class="font-bold text-slate-900 text-base">${data.layanan}</h3>
                        <p class="text-[11px] text-slate-400 mt-1">Kode/ID Pesanan: <span class="font-semibold text-slate-700">${data.id}</span></p>
                        <p class="text-[11px] text-slate-400">Pemesanan: ${data.tanggal_pesan}</p></div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600">${data.status_badge}</span>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                        <div><p class="text-[10px] text-slate-400 uppercase">Total Pembayaran</p><p class="text-lg font-extrabold text-slate-900">${data.total}</p></div>
                        <button type="button" class="px-5 py-2 bg-[#38BDF8] text-white font-bold text-xs rounded-xl" onclick="muatDetailPesanan(${detailIndex}, 'selesai')">Lihat Detail</button>
                    </div>`;
                container.appendChild(kartu);
            });
        }
        renderPesananBaru();

        function gantiTab(tab) {
            const tabAktif = document.getElementById('tab-aktif');
            const tabSelesai = document.getElementById('tab-selesai');
            const sectionAktif = document.getElementById('section-aktif');
            const sectionSelesai = document.getElementById('section-selesai');

            if (tab === 'aktif') {
                tabAktif.className = "pb-3 border-b-2 border-[#0284C7] text-[#0284C7] font-bold transition";
                tabSelesai.className = "pb-3 border-b-2 border-transparent text-slate-400 hover:text-slate-600 font-medium transition";
                sectionAktif.classList.remove('hidden');
                sectionSelesai.classList.add('hidden');
                muatDetailPesanan(0, 'selesai');
            } else {
                tabSelesai.className = "pb-3 border-b-2 border-[#0284C7] text-[#0284C7] font-bold transition";
                tabAktif.className = "pb-3 border-b-2 border-transparent text-slate-400 hover:text-slate-600 font-medium transition";
                sectionSelesai.classList.remove('hidden');
                sectionAktif.classList.add('hidden');
                muatDetailPesanan(0, 'selesai');
            }
        }

        function muatDetailPesanan(index, tipe) {
            let data;
            if (typeof index === 'string') {
                const daftar = (tipe === 'aktif') ? dataAktif : dataSelesai;
                data = daftar.find(item => item.id === index);
            } else {
                data = (tipe === 'aktif') ? dataAktif[index] : dataSelesai[index];
            }
            if (!data) return;
            pesananTerpilih = data;
            tipePesananTerpilih = tipe;

            const tombolBatal = document.getElementById('tombol-batal-pesanan');
            const statusDiproses = tipe === 'aktif' && (
                Number(data.progress_step) >= 2 ||
                /dicuci|pengeringan|pengantaran|diantar|selesai|diproses/i.test(data.step_name || data.status_badge || '')
            );
            if (tombolBatal) {
                if (tipe !== 'aktif') {
                    tombolBatal.disabled = true;
                    tombolBatal.className = 'w-full py-2.5 border border-slate-200 text-slate-400 bg-slate-50 font-semibold text-xs rounded-xl transition text-center block cursor-not-allowed';
                    tombolBatal.innerText = 'Pesanan Tidak Dapat Dibatalkan';
                    tombolBatal.title = 'Pesanan yang sudah selesai tidak dapat dibatalkan.';
                } else if (statusDiproses) {
                    tombolBatal.disabled = true;
                    tombolBatal.className = 'w-full py-2.5 border border-slate-200 text-slate-400 bg-slate-50 font-semibold text-xs rounded-xl transition text-center block cursor-not-allowed';
                    tombolBatal.innerText = 'Tidak Dapat Dibatalkan';
                    tombolBatal.title = 'Pesanan tidak dapat dibatalkan setelah proses pencucian dimulai.';
                } else {
                    tombolBatal.disabled = false;
                    tombolBatal.className = 'w-full py-2.5 border border-rose-200 text-rose-500 hover:bg-rose-50 active:scale-98 font-semibold text-xs rounded-xl transition text-center block';
                    tombolBatal.innerText = 'Batal Pesanan';
                    tombolBatal.title = 'Batalkan pesanan sebelum proses pencucian dimulai.';
                }
            }

            document.getElementById('detail-id').innerText = 'ID Pesanan: ' + data.id;
            document.getElementById('detail-telepon').innerText = data.telepon;
            document.getElementById('detail-alamat').innerText = data.alamat;
            document.getElementById('detail-catatan').innerText = data.catatan;
            document.getElementById('detail-layanan').innerText = data.layanan;
            document.getElementById('detail-berat').innerText = data.berat;
            document.getElementById('detail-kurir-status').innerText = data.kurir_status;
            document.getElementById('detail-step-name').innerText = data.step_name;
            document.getElementById('detail-subtotal').innerText = data.subtotal;
            document.getElementById('detail-ongkir').innerText = data.ongkir;
            document.getElementById('detail-total').innerText = data.total;

            const progressBarFill = document.getElementById('progress-bar-fill');
            if (progressBarFill) {
                if (data.progress_step === 1) progressBarFill.style.width = '25%';
                else if (data.progress_step === 2) progressBarFill.style.width = '50%';
                else if (data.progress_step === 3) progressBarFill.style.width = '75%';
                else progressBarFill.style.width = '100%';
            }

            if (window.innerWidth < 1024) {
                document.getElementById('panel-detail-pesanan')?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }

        function cetakInvoice(index) {
            const data = dataSelesai[index];
            if (!data) return;
            const jendela = window.open('', '_blank', 'width=700,height=700');
            jendela.document.write(`<!doctype html><html><head><title>Invoice ${data.id}</title><style>body{font-family:Arial;padding:40px;color:#334155}.box{border:1px solid #e2e8f0;border-radius:16px;padding:24px}.row{display:flex;justify-content:space-between;margin:10px 0}.total{font-size:20px;font-weight:bold;color:#0284C7}@media print{button{display:none}}</style></head><body><button onclick="window.print()">Cetak Invoice</button><h2>CleanZone Laundry</h2><div class="box"><p><b>ID Pesanan:</b> ${data.id}</p><p><b>Layanan:</b> ${data.layanan}</p><p><b>Tanggal:</b> ${data.tanggal_pesan}</p><div class="row"><span>Subtotal</span><b>${data.subtotal}</b></div><div class="row"><span>Pengantaran</span><b>${data.ongkir}</b></div><div class="row"><span>Layanan</span><b>${data.biaya_layanan}</b></div><hr><div class="row total"><span>Total</span><b>${data.total}</b></div></div></body></html>`);
            jendela.document.close();
        }

        function hubungiAdmin() {
            const pesan = encodeURIComponent('Halo CleanZone, saya ingin menanyakan pesanan ' + (pesananTerpilih?.id || '-'));
            window.open('https://wa.me/628123337539?text=' + pesan, '_blank', 'noopener');
        }

        function batalPesanan() {
            if (!pesananTerpilih || tipePesananTerpilih !== 'aktif') {
                alert('Pesanan selesai tidak dapat dibatalkan.');
                return;
            }
            const statusDiproses = Number(pesananTerpilih.progress_step) >= 2 ||
                /dicuci|pengeringan|pengantaran|diantar|selesai|diproses/i.test(
                    pesananTerpilih.step_name || pesananTerpilih.status_badge || ''
                );
            if (statusDiproses) {
                alert('Pesanan tidak dapat dibatalkan karena status sedang diproses atau sedang dicuci.');
                return;
            }
            const konfirmasi = confirm('Apakah kamu yakin ingin membatalkan pesanan ini?');
            if (konfirmasi) {
                const tersimpan = JSON.parse(localStorage.getItem('cleanzone_orders') || '[]');
                const tersisa = tersimpan.filter(item => item.id !== pesananTerpilih.id);
                localStorage.setItem('cleanzone_orders', JSON.stringify(tersisa));
                alert('Pesanan berhasil dibatalkan.');
                window.location.reload();
            }
        }

        muatDetailPesanan(0, 'aktif');
    </script>
    <script src="avatar.js"></script>
</body>
</html>
