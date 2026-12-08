<?php
// Data dinamis simulasi untuk Aktivitas CleanZone
$namaUser = "Mahasiswa";

// Daftar Semua Aktivitas & Informasi
$aktivitasList = [
    [
        'id' => 'act-1',
        'kategori' => 'pesanan', // pesanan, chat, notifikasi
        'judul' => 'Kurir Sedang Menuju Lokasi Anda',
        'subjudul' => 'Estimasi tiba 12 menit',
        'waktu' => 'Baru Saja',
        'active' => true,
        'badge' => 'Kurir OTW',
        'badge_class' => 'bg-sky-50 text-sky-600 border border-sky-100',
        'gradient' => 'from-blue-500 to-indigo-600',
        'glow' => 'shadow-blue-500/25',
        'detail_nama' => 'Admin CleanZone / Driver Shuttle',
        'detail_telepon' => '0812 3337 539',
        'detail_alamat' => 'Asrama - Baskin Layaknwa, No. 3812, Belantas, Medan',
        'subtotal' => 'Rp 30.000',
        'ongkir' => 'Rp 10.000',
        'biaya_layanan' => 'Rp 2.000',
        'total' => 'Rp 42.000',
        'action_btn' => null,
        'icon' => '<svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 16H3a1 1 0 01-1-1v-4a1 1 0 011-1h4l3-3h4a1 1 0 011 1v7" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="6.5" cy="17.5" r="2.5" stroke="white" stroke-width="1.8" fill="white" fill-opacity="0.2"/>
            <circle cx="17.5" cy="17.5" r="2.5" stroke="white" stroke-width="1.8" fill="white" fill-opacity="0.2"/>
            <path d="M14 11h4l2.5 3.5V17h-2.5M10 8h3v3h-3z" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M2 12h2M1 9h3" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
        </svg>'
    ],
    [
        'id' => 'act-2',
        'kategori' => 'pesanan',
        'judul' => 'Pesanan #08330771 Sedang Proses Pencucian',
        'subjudul' => 'Estimasi selesai esok hari',
        'waktu' => '15 menit yang lalu',
        'active' => false,
        'badge' => 'Pencucian',
        'badge_class' => 'bg-teal-50 text-teal-600 border border-teal-100',
        'gradient' => 'from-teal-400 to-emerald-600',
        'glow' => 'shadow-emerald-500/25',
        'detail_nama' => 'CleanZone Washer Station 02',
        'detail_telepon' => '0812 3337 539',
        'detail_alamat' => 'Workshop CleanZone Kampus Politeknik Negeri Lhokseumawe',
        'subtotal' => 'Rp 30.000',
        'ongkir' => 'Rp 10.000',
        'biaya_layanan' => 'Rp 2.000',
        'total' => 'Rp 42.000',
        'action_btn' => 'Lihat Detail',
        'icon' => '<svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="4" y="3" width="16" height="18" rx="2.5" stroke="white" stroke-width="1.8"/>
            <circle cx="12" cy="13" r="5" stroke="white" stroke-width="1.8" fill="white" fill-opacity="0.2"/>
            <path d="M12 10a3 3 0 013 3" stroke="white" stroke-width="1.6" stroke-linecap="round"/>
            <circle cx="8" cy="6.5" r="1" fill="white"/>
            <circle cx="11" cy="6.5" r="1" fill="white"/>
        </svg>'
    ],
    [
        'id' => 'act-3',
        'kategori' => 'chat',
        'judul' => 'Chat Baru Dari Admin CleanZone',
        'subjudul' => 'Mohon konfirmasi lokasi penjemputan',
        'waktu' => '28 menit yang lalu',
        'active' => false,
        'badge' => 'Chat CS',
        'badge_class' => 'bg-purple-50 text-purple-600 border border-purple-100',
        'gradient' => 'from-purple-500 to-indigo-600',
        'glow' => 'shadow-purple-500/25',
        'detail_nama' => 'Customer Care CleanZone',
        'detail_telepon' => '0812 3337 539 (WhatsApp)',
        'detail_alamat' => 'Lobby Asrama Mahasiswa CleanZone Support Desk',
        'subtotal' => 'Rp 30.000',
        'ongkir' => 'Rp 10.000',
        'biaya_layanan' => 'Rp 2.000',
        'total' => 'Rp 42.000',
        'action_btn' => 'Buka Chat',
        'icon' => '<svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="white" fill-opacity="0.15"/>
        </svg>'
    ],
    [
        'id' => 'act-4',
        'kategori' => 'notifikasi',
        'judul' => 'Promo Laundry Kilat Diskon 50%',
        'subjudul' => 'Gunakan kode promo: KILAT50',
        'waktu' => '2 jam yang lalu',
        'active' => false,
        'badge' => 'Promo Spesial',
        'badge_class' => 'bg-amber-50 text-amber-600 border border-amber-100',
        'gradient' => 'from-amber-400 to-orange-500',
        'glow' => 'shadow-orange-500/25',
        'detail_nama' => 'Voucher Diskon Mahasiswa',
        'detail_telepon' => 'Promo Code: KILAT50',
        'detail_alamat' => 'Berlaku di seluruh asrama & kosan sekitar kampus',
        'subtotal' => 'Rp 30.000',
        'ongkir' => 'Rp 10.000',
        'biaya_layanan' => 'Rp 2.000',
        'total' => 'Rp 27.000 (Diskon 50%)',
        'action_btn' => null,
        'icon' => '<svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2l2.4 2.4 3.4-.4 1.4 3.1 3.2 1.3-.4 3.4 2.4 2.4-2.4 2.4.4 3.4-3.2 1.3-1.4 3.1-3.4-.4L12 22l-2.4-2.4-3.4.4-1.4-3.1-3.2-1.3.4-3.4L2 12l2.4-2.4-.4-3.4 3.2-1.3 1.4-3.1 3.4.4L12 2z" stroke="white" stroke-width="1.6" fill="white" fill-opacity="0.2"/>
            <path d="M9 15l6-6M9.5 9.5h.01M14.5 14.5h.01" stroke="white" stroke-width="2" stroke-linecap="round"/>
        </svg>'
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivitas & Informasi - CleanZone</title>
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
                    <a href="PesananSaya.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-brandBlue font-medium text-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Pesanan Saya
                    </a>
                    <!-- Aktivitas Aktif -->
                    <a href="Aktivitas.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-sky-50 text-brandBlue font-semibold text-sm">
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

        <!-- KONTEN UTAMA & DETAIL PANEL KANAN -->
        <main class="flex-1 p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-7xl mx-auto">

            <!-- KOLOM KIRI (AKTIVITAS & INFORMASI) - 8 Kolom -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Header Judul Halaman -->
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Aktivitas & Informasi</h1>

                <!-- Kategori / Filter Tabs (4 Kotak Tombol Sesuai Gambar) -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                    <!-- Tab: Semua (Active Default) -->
                    <button type="button" onclick="filterKategori('semua')" id="tab-semua" 
                            class="filter-tab p-4 rounded-2xl border-2 border-[#38BDF8] bg-white text-[#0284C7] shadow-sm flex flex-col items-center justify-center gap-2 hover:border-[#38BDF8] transition-all duration-200">
                        <div class="w-8 h-8 rounded-xl bg-sky-50 flex items-center justify-center text-[#0284C7]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                        </div>
                        <span class="text-xs font-bold">Semua</span>
                    </button>

                    <!-- Tab: Pesanan -->
                    <button type="button" onclick="filterKategori('pesanan')" id="tab-pesanan" 
                            class="filter-tab p-4 rounded-2xl border border-slate-100 bg-white text-slate-600 shadow-xs flex flex-col items-center justify-center gap-2 hover:border-slate-300 transition-all duration-200">
                        <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="text-xs font-semibold">Pesanan</span>
                    </button>

                    <!-- Tab: Chat -->
                    <button type="button" onclick="filterKategori('chat')" id="tab-chat" 
                            class="filter-tab p-4 rounded-2xl border border-slate-100 bg-white text-slate-600 shadow-xs flex flex-col items-center justify-center gap-2 hover:border-slate-300 transition-all duration-200">
                        <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </div>
                        <span class="text-xs font-semibold">Chat</span>
                    </button>

                    <!-- Tab: Notifikasi -->
                    <button type="button" onclick="filterKategori('notifikasi')" id="tab-notifikasi" 
                            class="filter-tab p-4 rounded-2xl border border-slate-100 bg-white text-slate-600 shadow-xs flex flex-col items-center justify-center gap-2 hover:border-slate-300 transition-all duration-200">
                        <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-slate-500 relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-rose-500"></span>
                        </div>
                        <span class="text-xs font-semibold">Notifikasi</span>
                    </button>
                </div>

                <!-- Daftar Kartu Aktivitas -->
                <div class="space-y-4" id="activity-cards-container">
                    <?php foreach($aktivitasList as $index => $item): ?>
                    <div onclick="pilihAktivitas(<?php echo $index; ?>)" 
                         id="act-card-<?php echo $index; ?>"
                         data-kategori="<?php echo $item['kategori']; ?>"
                         class="act-card cursor-pointer p-5 rounded-2xl transition-all duration-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4 <?php echo $item['active'] ? 'active border-2 border-[#38BDF8] bg-white shadow-sm ring-2 ring-sky-100' : 'border border-slate-100 bg-white shadow-sm hover:border-slate-200 hover:shadow-md'; ?>">
                        
                        <!-- Sisi Kiri: Logo Ikon Gradien & Konten Teks -->
                        <div class="flex items-center gap-4">
                            <!-- Wadah Ikon Logo Berwarna -->
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br <?php echo $item['gradient']; ?> flex items-center justify-center text-white shadow-md <?php echo $item['glow']; ?> shrink-0">
                                <?php echo $item['icon']; ?>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm tracking-tight"><?php echo $item['judul']; ?></h3>
                                <p class="text-xs text-slate-400 mt-0.5"><?php echo $item['subjudul']; ?></p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Timestamp & Tombol Aksi Opsional -->
                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2 shrink-0">
                            <span class="text-xs text-slate-400 font-medium"><?php echo $item['waktu']; ?></span>
                            <?php if($item['action_btn']): ?>
                            <button type="button" onclick="event.stopPropagation(); pilihAktivitas(<?php echo $index; ?>); aksiAktivitas(<?php echo $index; ?>)" class="px-4 py-1.5 border border-[#0284C7] text-[#0284C7] text-xs font-semibold rounded-xl hover:bg-sky-50 transition">
                                <?php echo $item['action_btn']; ?>
                            </button>
                            <?php endif; ?>
                        </div>

                    </div>
                    <?php endforeach; ?>
                </div>

            </div>

            <!-- KOLOM KANAN (DETAIL AKTIVITAS TERBARU) - 4 Kolom -->
            <div class="lg:col-span-4">
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-5 sticky top-8">
                    
                    <h2 class="font-bold text-slate-900 text-lg">Detail Aktivitas Terbaru</h2>

                    <!-- Hero Banner Ilustrasi Kurir / Aktivitas -->
                    <div id="detail-hero-box" class="bg-[#E1F3FE]/80 rounded-2xl p-6 flex flex-col items-center justify-center text-center border border-sky-100/60">
                        <!-- Ilustrasi Vektor Kurir Motor Sesuai Gambar -->
                        <div class="w-20 h-20 rounded-2xl bg-white shadow-sm flex items-center justify-center text-[#0284C7] mb-3">
                            <svg class="w-12 h-12 text-[#0284C7]" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="6.5" cy="17.5" r="2.5" stroke="#0284C7" stroke-width="2"/>
                                <circle cx="17.5" cy="17.5" r="2.5" stroke="#0284C7" stroke-width="2"/>
                                <path d="M5 16H3a1 1 0 01-1-1v-4a1 1 0 011-1h4l3-3h4a1 1 0 011 1v7" stroke="#0284C7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14 11h4l2.5 3.5V17h-2.5" stroke="#0284C7" stroke-width="2" stroke-linecap="round"/>
                                <rect x="9" y="7" width="5" height="4" rx="0.5" fill="#38BDF8"/>
                                <circle cx="15.5" cy="4.5" r="1.5" fill="#0284C7"/>
                            </svg>
                        </div>
                        <h3 id="detail-judul" class="font-bold text-slate-900 text-sm">Kurir Sedang Menuju Lokasi Anda</h3>
                        <p id="detail-subjudul" class="text-xs text-slate-400 mt-1 font-medium">Estimasi tiba 12 menit</p>
                    </div>

                    <!-- Alamat Penjemputan -->
                    <div class="space-y-1.5 text-xs">
                        <p class="font-bold text-slate-800">Alamat Penjemputan</p>
                        <div class="text-slate-600 space-y-1 bg-slate-50/70 p-3.5 rounded-xl border border-slate-100">
                            <p class="font-medium text-slate-700">Telepon: <span id="detail-telepon" class="font-normal text-slate-600">0912 3337539</span></p>
                            <p class="font-medium text-slate-700">Alamat Lengkap: <span id="detail-alamat" class="font-normal text-slate-600">Asrama Layakna, CAndia, Ayavos, lotan undry & Stil.</span></p>
                        </div>
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="pt-2">
                        <p class="font-bold text-xs text-slate-800 mb-2.5">Rincian Biaya</p>
                        
                        <div class="space-y-1.5 text-xs">
                            <div class="flex justify-between text-slate-500">
                                <span>Subtotal Layanan</span>
                                <span id="detail-subtotal" class="font-medium text-slate-800">Rp 30.000</span>
                            </div>
                            <div class="flex justify-between text-slate-500">
                                <span>Biaya Pengantaran (Single)</span>
                                <span id="detail-ongkir" class="font-medium text-slate-800">Rp 10.000</span>
                            </div>
                            <div class="flex justify-between text-slate-500">
                                <span>Biaya Layanan</span>
                                <span class="font-medium text-slate-800">Rp 2.000</span>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 my-3"></div>

                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-800 text-sm">Total</span>
                            <span id="detail-total" class="font-extrabold text-slate-900 text-base">Rp 42.000</span>
                        </div>
                    </div>

                    <!-- Tombol Aksi Bawah -->
                    <div class="space-y-2 pt-1">
                        <button type="button" onclick="hubungiKurir()" 
                                class="w-full py-3 bg-[#38BDF8] hover:bg-[#0284C7] active:scale-98 text-white font-bold text-xs rounded-xl shadow-xs transition text-center block tracking-wide">
                            Hubungi Kurir
                        </button>
                        <a href="PesananSaya.php" 
                           class="w-full py-2.5 border border-slate-200 hover:bg-slate-50 active:scale-98 text-slate-700 font-semibold text-xs rounded-xl transition text-center block">
                            Lihat Pesanan
                        </a>
                    </div>

                </div>
            </div>

        </main>

    </div>

    <!-- Script Interaktif untuk Filter Tabs & Switch Detail Aktivitas -->
    <script>
        const aktivitasData = <?php echo json_encode($aktivitasList); ?>;

        function filterKategori(kat) {
            // Update tampilan tab tombol
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.className = "filter-tab p-4 rounded-2xl border border-slate-100 bg-white text-slate-600 shadow-xs flex flex-col items-center justify-center gap-2 hover:border-slate-300 transition-all duration-200";
            });

            const activeTab = document.getElementById('tab-' + kat);
            if (activeTab) {
                activeTab.className = "filter-tab p-4 rounded-2xl border-2 border-[#38BDF8] bg-white text-[#0284C7] shadow-sm flex flex-col items-center justify-center gap-2 hover:border-[#38BDF8] transition-all duration-200";
            }

            // Filter kartu aktivitas
            const cards = document.querySelectorAll('.act-card');
            cards.forEach(card => {
                const cardKat = card.getAttribute('data-kategori');
                if (kat === 'semua' || cardKat === kat) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        function pilihAktivitas(index) {
            // Reset status active semua kartu
            document.querySelectorAll('.act-card').forEach(card => {
                card.className = "act-card cursor-pointer p-5 rounded-2xl transition-all duration-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border border-slate-100 bg-white shadow-sm hover:border-slate-200 hover:shadow-md";
            });

            // Set active kartu yang diklik
            const activeCard = document.getElementById('act-card-' + index);
            if (activeCard) {
                activeCard.className = "act-card cursor-pointer p-5 rounded-2xl transition-all duration-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4 active border-2 border-[#38BDF8] bg-white shadow-sm ring-2 ring-sky-100";
            }

            // Update Panel Kanan
            const data = aktivitasData[index];
            if (data) {
                document.getElementById('detail-judul').innerText = data.judul;
                document.getElementById('detail-subjudul').innerText = data.subjudul;
                document.getElementById('detail-telepon').innerText = data.detail_telepon;
                document.getElementById('detail-alamat').innerText = data.detail_alamat;
                document.getElementById('detail-subtotal').innerText = data.subtotal;
                document.getElementById('detail-ongkir').innerText = data.ongkir;
                document.getElementById('detail-total').innerText = data.total;
            }
        }

        function hubungiKurir() {
            window.open('https://wa.me/628123337539?text=Halo%20kurir%20CleanZone%2C%20tolong%20konfirmasi%20status%20pesanan%20saya.', '_blank', 'noopener');
        }

        function aksiAktivitas(index) {
            const data = aktivitasData[index];
            if (!data) return;
            if (data.kategori === 'chat') {
                window.open('https://wa.me/628123337539?text=Halo%20Admin%20CleanZone%2C%20mohon%20konfirmasi%20lokasi%20penjemputan%20saya.', '_blank', 'noopener');
            } else if (data.kategori === 'pesanan') {
                window.location.href = 'PesananSaya.php';
            } else if (data.kategori === 'notifikasi') {
                window.location.href = 'PesanLaundry.php?layanan=kilat&kupon=KILAT50';
            }
        }
    </script>
    <script src="avatar.js"></script>
</body>
</html>
