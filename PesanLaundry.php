<?php
// Data dinamis simulasi untuk halaman Pesan Laundry CleanZone
$namaUser = "Mahasiswa";
$lokasiDefault = "Asrama - Baskin Layaknwa, No. 3812, Belantas, Med";

// Daftar Layanan
$layananList = [
    [
        'id' => 'kiloan',
        'nama' => 'Cuci Kiloan',
        'harga' => 6000,
        'unit' => '/ Kg',
        'desc' => 'Mulai Rp6.000/Kg',
        'gradient' => 'from-blue-500 to-indigo-600',
        'glow' => 'shadow-blue-500/25',
        'active' => false,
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
    ],
    [
        'id' => 'satuan',
        'nama' => 'Cuci Satuan',
        'harga' => 10000,
        'unit' => '/ Pcs',
        'desc' => 'Jas, Bedcover, Sepatu',
        'gradient' => 'from-purple-500 to-indigo-600',
        'glow' => 'shadow-purple-500/25',
        'active' => true,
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
    ],
    [
        'id' => 'kilat',
        'nama' => 'Cuci Kilat',
        'harga' => 30000,
        'unit' => '/ Kg',
        'desc' => 'Layanan Express',
        'gradient' => 'from-amber-400 to-orange-500',
        'glow' => 'shadow-orange-500/25',
        'active' => false,
        'icon' => '<svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="12.5" cy="13.5" r="7.5" fill="white" fill-opacity="0.2" stroke="white" stroke-width="1.8"/>
            <path d="M12.5 6V3.5M10 3.5H15" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M18 7.5L19.5 6" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M3 11H5M2 14H4M3 17H5" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M13.5 8.5L9.5 13.5H13L11.5 18.5L16.5 13H13L13.5 8.5Z" fill="white" stroke="white" stroke-width="0.8" stroke-linejoin="round"/>
        </svg>'
    ],
    [
        'id' => 'setrika',
        'nama' => 'Cuci Setrika',
        'harga' => 10000,
        'unit' => '/ Kg',
        'desc' => 'Wangi & Rapi Lemari',
        'gradient' => 'from-teal-400 to-emerald-600',
        'glow' => 'shadow-emerald-500/25',
        'active' => false,
        'icon' => '<svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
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
    <title>Pesan Laundry - CleanZone</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brandBlue: '#0D47A1',
                        brandSky: '#38BDF8',
                        brandSkyLight: '#E1F3FE',
                        brandTeal: '#38B2AC',
                        brandDark: '#1E293B',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F4F9FD] font-sans text-slate-800 antialiased min-h-screen">

    <!-- Container Utama Desktop Layout -->
    <div class="min-h-screen flex">

        <!-- SIDEBAR KIRI -->
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-6 sticky top-0 h-screen">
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
                    <a href="PesanLaundry.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-sky-50 text-brandBlue font-semibold text-sm">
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
                <a href="index.php" class="w-full py-2 bg-sky-50 hover:bg-sky-100 text-brandBlue text-xs font-semibold rounded-lg transition block text-center">
                    Keluar
                </a>
            </div>
        </aside>

        <!-- KONTEN UTAMA & SIDEBAR RINGKASAN -->
        <main class="flex-1 p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-7xl mx-auto">

            <!-- BAGIAN KIRI (KONTEN FORM & HERO BANNER) - 8 Kolom -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Judul Halaman -->
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pesan Laundry</h1>

                <!-- Banner Utama Promo Cuci Kilat -->
                <div class="w-full rounded-2xl overflow-hidden shadow-sm border border-slate-100">
                    <img src="Foto/Cuci.png" alt="Promo Cuci Kilat Cepat dan Dapat" class="w-full h-auto object-cover rounded-2xl block">
                </div>

                <!-- Baris Pilihan Layanan & Detail Penjemputan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Kartu: Pilih Layanan -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-bold text-slate-800 text-sm">Pilih Layanan</h2>
                            <span class="text-[10px] text-slate-400 font-medium">Klik untuk memilih</span>
                        </div>

                        <!-- Pilihan layanan -->
                        <div class="grid grid-cols-2 gap-3" id="service-options">
                            <?php foreach($layananList as $item): ?>
                            <div onclick="selectService('<?php echo $item['id']; ?>', '<?php echo $item['nama']; ?>', <?php echo $item['harga']; ?>, '<?php echo $item['unit']; ?>')" 
                                 id="card-<?php echo $item['id']; ?>"
                                 class="service-card group relative cursor-pointer p-3.5 rounded-2xl transition-all duration-300 text-center flex flex-col items-center justify-center hover:-translate-y-0.5 hover:shadow-md <?php echo $item['active'] ? 'active border-2 border-[#38BDF8] bg-[#DDF1FB] ring-2 ring-sky-200/50 shadow-xs' : 'border border-slate-100 bg-[#F8FBFE] hover:border-slate-300'; ?>">
                                
                                <!-- Badge Centang Hijau/Biru untuk Layanan Aktif -->
                                <span class="check-badge absolute top-2 right-2 w-4 h-4 rounded-full bg-[#0284C7] text-white flex items-center justify-center text-[10px] font-bold shadow-xs <?php echo $item['active'] ? '' : 'hidden'; ?>">
                                    ✓
                                </span>

                                <!-- Wadah Logo Ikon dengan Gradient & Glow -->
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br <?php echo $item['gradient']; ?> flex items-center justify-center text-white shadow-md <?php echo $item['glow']; ?> mb-2.5 group-hover:scale-110 transition-transform duration-300">
                                    <?php echo $item['icon']; ?>
                                </div>

                                <span class="text-xs font-bold text-slate-800 tracking-tight group-hover:text-brandBlue transition-colors"><?php echo $item['nama']; ?></span>
                                <span class="text-[10px] text-slate-400 font-medium mt-0.5"><?php echo $item['desc']; ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Kartu: Detail Penjemputan & Pengantaran -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between">
                        <h2 class="font-bold text-slate-800 text-sm mb-4">Detail Penjemputan & Pengantaran</h2>

                        <div class="space-y-3.5">
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1.5">Alamat Penjemputan</label>
                                <input type="text" id="input-alamat" value="<?php echo $lokasiDefault; ?>" oninput="updateRingkasan()" class="w-full border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-700 bg-white focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1.5">Catatan khusus</label>
                                <textarea id="input-catatan" placeholder="Catatan khusus yang potihan konson..." class="w-full border border-slate-200 rounded-xl p-3 text-xs text-slate-700 bg-white focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 h-20 resize-none transition"></textarea>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Kartu: Detail Paket & Berat -->
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                    <h2 class="font-bold text-slate-800 text-sm mb-4">Detail Paket & Berat</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                        
                        <!-- Stepper Berat -->
                        <div>
                            <label id="label-berat-title" class="block text-xs font-medium text-slate-500 mb-2">Berat</label>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="ubahBerat(-1)" class="w-9 h-9 rounded-xl bg-[#E1F3FE] hover:bg-sky-200 text-[#0284C7] font-bold text-lg flex items-center justify-center transition select-none">
                                    -
                                </button>
                                <input type="number" id="input-berat" value="1" min="1" step="1" oninput="ubahBeratManual(this.value)" onblur="normalisasiBerat()" class="w-20 h-9 border border-slate-200 rounded-xl text-center font-bold text-slate-800 text-sm focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400">
                                <button type="button" onclick="ubahBerat(1)" class="w-9 h-9 rounded-xl bg-[#38BDF8] hover:bg-[#0284C7] text-white font-bold text-lg flex items-center justify-center transition shadow-sm select-none">
                                    +
                                </button>
                                <select id="select-satuan-berat" onchange="ubahSatuanBerat(this.value)" class="border border-slate-200 rounded-lg px-2 py-2 text-xs text-slate-700 bg-white focus:outline-none focus:border-sky-400 cursor-pointer">
                                    <option value="kg" selected>Kg</option>
                                    <option value="gram">Gram</option>
                                    <option value="ons">Ons</option>
                                </select>
                            </div>
                        </div>

                        <!-- Dropdown Layanan -->
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-2">Layanan</label>
                            <div class="relative">
                                <select id="select-kecepatan" onchange="updateRingkasan()" class="w-full appearance-none border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-700 bg-white focus:outline-none focus:border-sky-400 cursor-pointer pr-8">
                                    <option value="6jam">Express 6 Jam</option>
                                    <option value="3jam">Super Express 3 Jam</option>
                                    <option value="24jam" selected>Reguler 24 Jam</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Dropdown Tipe -->
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-2">Tipe</label>
                            <div class="relative">
                                <select id="select-tipe" class="w-full appearance-none border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-700 bg-white focus:outline-none focus:border-sky-400 cursor-pointer pr-8">
                                    <option value="reguler" selected>Reguler</option>
                                    <option value="delicate">Delicate Care</option>
                                    <option value="parfum">Extra Parfum</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- BAGIAN KANAN (RINGKASAN PESANAN) - 4 Kolom -->
            <div class="lg:col-span-4">
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-5 sticky top-8">
                    
                    <h2 class="font-bold text-slate-800 text-lg">Ringkasan Pesanan</h2>

                    <!-- Detail Layanan -->
                    <div>
                        <p class="text-xs font-medium text-slate-500 mb-2">Detail Layanan</p>
                        <div class="border border-slate-200 rounded-2xl p-3.5 flex items-center gap-3 bg-white">
                            <div id="summary-icon" class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center shrink-0 text-white shadow-sm shadow-purple-500/25">
                                <?php echo $layananList[1]['icon']; ?>
                            </div>
                            <div>
                                <h3 id="summary-nama-layanan" class="font-bold text-slate-800 text-xs">Cuci Satuan Reguler 24 Jam</h3>
                                <p id="summary-harga-satuan" class="text-[11px] text-slate-400 font-medium mt-0.5">Rp 10.000 / Pcs</p>
                            </div>
                        </div>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <p class="text-xs font-medium text-slate-500 mb-2">Metode Pembayaran</p>
                        
                        <div class="space-y-2.5">
                            <!-- Opsi 1: QRIS / E-Wallet / M-Banking -->
                            <div onclick="pilihPembayaran('qris')" id="pay-qris" 
                                 class="border border-slate-200 rounded-xl p-3 flex items-center justify-between cursor-pointer hover:border-slate-300 transition">
                                <div class="flex items-center gap-2.5">
                                    <span class="bg-black text-white text-[9px] font-black px-1.5 py-0.5 rounded tracking-tighter">QRIS</span>
                                    <div>
                                        <p class="font-bold text-xs text-slate-800">Qris/O-Wallet/M-Banking</p>
                                        <p class="text-[10px] text-slate-400">Bayar digital via QR Code</p>
                                    </div>
                                </div>
                                <div id="radio-qris" class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center">
                                </div>
                            </div>

                            <!-- Opsi 2: Bayar di Tempat (COD) - ACTIVE Sesuai Gambar -->
                            <div onclick="pilihPembayaran('cod')" id="pay-cod" 
                                 class="border-2 border-emerald-400 bg-white rounded-xl p-3 flex items-center justify-between cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                    <p class="font-bold text-xs text-slate-800">Bayar di Tempat (COD)</p>
                                </div>
                                <div id="radio-cod" class="w-5 h-5 rounded-full bg-emerald-500 flex items-center justify-center text-white text-xs font-bold shadow-xs">
                                    ✓
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="pt-2">
                        <p class="font-bold text-xs text-slate-800 mb-3">Rincian Biaya</p>
                        
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between text-slate-600">
                                <span>Subtotal Layanan</span>
                                <span id="label-subtotal" class="font-medium text-slate-800">Rp 10.000</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span id="label-area-antar">Biaya Pengantaran (Luar Kampus)</span>
                                <span id="label-biaya-antar" class="font-medium text-slate-800">Rp 10.000</span>
                            </div>
                            <div class="flex justify-between text-emerald-700">
                                <span>Diskon Reward (Rp 5.000)</span>
                                <span id="label-diskon-reward" class="font-medium">- Rp 0</span>
                            </div>
                            <p id="label-status-reward" class="text-[10px] text-slate-400">Progres Reward: 0/7 pesanan tersimpan</p>
                        </div>

                        <!-- Garis Pemisah & Total -->
                        <div class="border-t border-slate-100 my-4"></div>

                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-800 text-sm">Total</span>
                            <span id="label-total" class="font-extrabold text-slate-900 text-base">Rp 20.000</span>
                        </div>
                    </div>

                    <!-- Tombol Pesan Sekarang -->
                    <button type="button" onclick="konfirmasiPesanan()" 
                            class="w-full py-3.5 bg-[#38BDF8] hover:bg-[#0284C7] active:scale-[0.98] text-white font-bold text-xs tracking-wider rounded-2xl shadow-md shadow-sky-400/25 transition-all uppercase text-center block">
                        PESAN SEKARANG
                    </button>

                </div>
            </div>

        </main>

    </div>

    <!-- Modal Konfirmasi Pesanan Berhasil -->
    <div id="modal-pesanan" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl text-center animate-in fade-in zoom-in-95 duration-200">
            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                ✓
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-2">Pesanan Berhasil Dibuat!</h3>
            <p class="text-xs text-slate-500 mb-6">Driver CleanZone akan segera menjemput pakaian kamu di lokasi yang telah ditentukan.</p>
            
            <div class="bg-slate-50 rounded-2xl p-4 text-left text-xs space-y-2 mb-6 border border-slate-100">
                <div class="flex justify-between"><span class="text-slate-400">Layanan:</span> <span id="modal-layanan" class="font-bold text-slate-700">Cuci Satuan Reguler 24 Jam</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Berat/Jumlah:</span> <span id="modal-berat" class="font-bold text-slate-700">1 Pcs</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Total Biaya:</span> <span id="modal-total" class="font-bold text-brandBlue">Rp 20.000</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Pembayaran:</span> <span id="modal-metode" class="font-bold text-emerald-600">Bayar di Tempat (COD)</span></div>
            </div>

            <div id="modal-qris" class="hidden bg-white rounded-2xl p-4 mb-6 border border-sky-100">
                <p class="text-xs font-bold text-slate-800 mb-3">Scan QR untuk Pembayaran</p>
                <div class="mx-auto w-48 h-48 p-3 bg-white border-2 border-slate-900 rounded-xl">
                    <div id="qr-dummy-grid" class="grid grid-cols-21 grid-rows-21 w-full h-full"></div>
                </div>
                <p class="mt-3 text-[11px] text-slate-500">QR ini hanya simulasi dan belum terhubung ke gateway pembayaran.</p>
            </div>

            <div class="flex gap-3">
                <button onclick="tutupModal()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                    Tutup
                </button>
                <a href="PesananSaya.php" class="flex-1 py-3 bg-[#38BDF8] hover:bg-[#0284C7] text-white text-xs font-bold rounded-xl transition text-center flex items-center justify-center">
                    Lihat Pesanan
                </a>
            </div>
        </div>
    </div>

    <!-- Script Interaktif untuk Logika Kalkulasi & Pilihan -->
    <script>
        const serviceIcons = {
            'kiloan': {
                gradient: 'from-blue-500 to-indigo-600',
                glow: 'shadow-blue-500/25',
                svg: `<?php echo addslashes($layananList[0]['icon']); ?>`
            },
            'satuan': {
                gradient: 'from-purple-500 to-indigo-600',
                glow: 'shadow-purple-500/25',
                svg: `<?php echo addslashes($layananList[1]['icon']); ?>`
            },
            'kilat': {
                gradient: 'from-amber-400 to-orange-500',
                glow: 'shadow-orange-500/25',
                svg: `<?php echo addslashes($layananList[2]['icon']); ?>`
            },
            'setrika': {
                gradient: 'from-teal-400 to-emerald-600',
                glow: 'shadow-emerald-500/25',
                svg: `<?php echo addslashes($layananList[3]['icon']); ?>`
            }
        };

        let beratGram = 1000;
        let jumlahPcs = 1;
        let hargaDasar = 10000;
        let hargaSatuan = 10000;
        let idLayanan = 'satuan';
        let namaLayanan = "Cuci Satuan";
        let unitLayanan = "/ Pcs";
        let satuanBerat = "kg";
        const biayaAntarKampus = 2000;
        const biayaAntarLuarKampus = 10000;
        let biayaAntar = biayaAntarLuarKampus;
        let metodeBayar = "cod";
        let diskonKupon = 0;

        function ubahBerat(delta) {
            if (unitLayanan === '/ Pcs') {
                jumlahPcs = Math.max(1, jumlahPcs + delta);
            } else {
                const kenaikanGram = satuanBerat === 'kg' ? 1000 : 100;
                beratGram = Math.max(100, beratGram + (delta * kenaikanGram));
            }
            updateLabelBerat();
            updateRingkasan();
        }

        function ubahBeratManual(nilai) {
            if (nilai === '') return;
            const jumlah = Number(nilai);
            if (!Number.isFinite(jumlah) || jumlah <= 0) return;

            if (unitLayanan === '/ Pcs') {
                jumlahPcs = Math.max(1, Math.round(jumlah));
            } else {
                const pengaliGram = satuanBerat === 'kg' ? 1000 : satuanBerat === 'ons' ? 100 : 1;
                beratGram = Math.max(100, Math.round(jumlah * pengaliGram));
            }
            updateRingkasan();
        }

        function normalisasiBerat() {
            updateLabelBerat();
            updateRingkasan();
        }

        function ubahSatuanBerat(satuan) {
            satuanBerat = idLayanan === 'kiloan' ? 'kg' : satuan;
            updateLabelBerat();
            updateRingkasan();
        }

        function updateLabelBerat() {
            const inputBerat = document.getElementById('input-berat');
            const judulBerat = document.getElementById('label-berat-title');
            const selectSatuanBerat = document.getElementById('select-satuan-berat');
            if (unitLayanan === '/ Pcs') {
                judulBerat.innerText = 'Jumlah';
                inputBerat.min = '1';
                inputBerat.step = '1';
                inputBerat.value = jumlahPcs;
                selectSatuanBerat.classList.add('hidden');
            } else {
                judulBerat.innerText = 'Berat';
                if (idLayanan === 'kiloan') {
                    satuanBerat = 'kg';
                    selectSatuanBerat.value = 'kg';
                    selectSatuanBerat.classList.add('hidden');
                } else {
                    selectSatuanBerat.value = satuanBerat;
                    selectSatuanBerat.classList.remove('hidden');
                }
                if (satuanBerat === 'kg') {
                    inputBerat.min = '0.1';
                    inputBerat.step = 'any';
                    inputBerat.value = beratGram / 1000;
                } else if (satuanBerat === 'ons') {
                    inputBerat.min = '1';
                    inputBerat.step = 'any';
                    inputBerat.value = beratGram / 100;
                } else {
                    inputBerat.min = '100';
                    inputBerat.step = '1';
                    inputBerat.value = beratGram;
                }
            }
        }

        function hitungSubtotal() {
            return unitLayanan === '/ Pcs'
                ? jumlahPcs * hargaSatuan
                : Math.round(beratGram * hargaSatuan / 1000);
        }

        function updateDiskonReward(subtotal) {
            const pesananTersimpan = JSON.parse(localStorage.getItem('cleanzone_orders') || '[]');
            if (!Array.isArray(pesananTersimpan)) {
                throw new Error('Data riwayat pesanan tidak valid.');
            }

            const jumlahRewardTersedia = Math.floor(pesananTersimpan.length / 7);
            const jumlahRewardTerpakai = pesananTersimpan.filter(pesanan => pesanan.reward_redeemed === true).length;
            const rewardMilestoneAktif = jumlahRewardTersedia > jumlahRewardTerpakai;
            const rewardOverrideAktif = localStorage.getItem('cleanzone_reward_override') === 'active'
                && !pesananTersimpan.some(pesanan => pesanan.reward_override_redeemed === true);
            const rewardAktif = rewardOverrideAktif || rewardMilestoneAktif;
            const diskonReward = rewardAktif ? Math.min(5000, subtotal) : 0;

            document.getElementById('label-diskon-reward').innerText = '- ' + formatRupiah(diskonReward);
            document.getElementById('label-status-reward').innerText = rewardAktif
                ? 'Reward Rp 5.000 aktif untuk pesanan ini.'
                : 'Progres Reward: ' + (pesananTersimpan.length % 7) + '/7 pesanan tersimpan';

            return {
                diskon: diskonReward,
                overrideAktif: rewardOverrideAktif,
                milestoneAktif: rewardMilestoneAktif
            };
        }

        function getJumlahPesanan() {
            if (unitLayanan === '/ Pcs') return jumlahPcs + ' Pcs';
            if (satuanBerat === 'kg') {
                return (beratGram / 1000).toLocaleString('id-ID', { maximumFractionDigits: 3 }) + ' Kg';
            }
            if (satuanBerat === 'ons') return (beratGram / 100).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' Ons';
            return beratGram + ' g';
        }

        function updateHargaSatuan() {
            const kecepatan = document.getElementById('select-kecepatan').value;
            const pengaliKecepatan = kecepatan === '3jam' ? 2 : kecepatan === '6jam' ? 1.5 : 1;
            hargaSatuan = Math.round(hargaDasar * pengaliKecepatan);

            const hargaTampilan = unitLayanan === '/ Kg' && satuanBerat !== 'kg'
                ? Math.round(hargaSatuan / 10)
                : hargaSatuan;
            const unitTampilan = unitLayanan === '/ Kg' && satuanBerat !== 'kg'
                ? satuanBerat === 'ons' ? '/ Ons' : '/ 100 g'
                : unitLayanan;
            document.getElementById('summary-harga-satuan').innerText = formatRupiah(hargaTampilan) + ' ' + unitTampilan;
        }

        function selectService(id, nama, harga, unit) {
            // Hapus status active dari semua kartu layanan
            document.querySelectorAll('.service-card').forEach(card => {
                card.className = "service-card group relative cursor-pointer p-3.5 rounded-2xl transition-all duration-300 text-center flex flex-col items-center justify-center hover:-translate-y-0.5 hover:shadow-md border border-slate-100 bg-[#F8FBFE] hover:border-slate-300";
                const check = card.querySelector('.check-badge');
                if (check) check.classList.add('hidden');
            });

            // Beri status active pada kartu yang diklik
            const activeCard = document.getElementById('card-' + id);
            if (activeCard) {
                activeCard.className = "service-card group relative cursor-pointer p-3.5 rounded-2xl transition-all duration-300 text-center flex flex-col items-center justify-center hover:-translate-y-0.5 hover:shadow-md active border-2 border-[#38BDF8] bg-[#DDF1FB] ring-2 ring-sky-200/50 shadow-xs";
                const check = activeCard.querySelector('.check-badge');
                if (check) check.classList.remove('hidden');
            }

            namaLayanan = nama;
            idLayanan = id;
            hargaDasar = harga;
            unitLayanan = unit;
            const selectKecepatan = document.getElementById('select-kecepatan');
            const opsiReguler = Array.from(selectKecepatan.options).find(option => option.value === '24jam');
            const layananKilat = id === 'kilat';
            opsiReguler.hidden = layananKilat;
            opsiReguler.disabled = layananKilat;
            if (layananKilat && selectKecepatan.value === '24jam') {
                selectKecepatan.value = '6jam';
            }
            updateLabelBerat();

            // Update Icon di Ringkasan Pesanan
            const summaryIcon = document.getElementById('summary-icon');
            if (summaryIcon && serviceIcons[id]) {
                summaryIcon.className = "w-10 h-10 rounded-xl bg-gradient-to-br " + serviceIcons[id].gradient + " flex items-center justify-center shrink-0 text-white shadow-sm " + serviceIcons[id].glow;
                summaryIcon.innerHTML = serviceIcons[id].svg;
            }

            updateRingkasan();
        }

        function pilihPembayaran(metode) {
            metodeBayar = metode;
            const qrisCard = document.getElementById('pay-qris');
            const codCard = document.getElementById('pay-cod');
            const radioQris = document.getElementById('radio-qris');
            const radioCod = document.getElementById('radio-cod');

            if (metode === 'cod') {
                codCard.className = "border-2 border-emerald-400 bg-white rounded-xl p-3 flex items-center justify-between cursor-pointer transition";
                radioCod.className = "w-5 h-5 rounded-full bg-emerald-500 flex items-center justify-center text-white text-xs font-bold shadow-xs";
                radioCod.innerHTML = "✓";

                qrisCard.className = "border border-slate-200 rounded-xl p-3 flex items-center justify-between cursor-pointer hover:border-slate-300 transition";
                radioQris.className = "w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center";
                radioQris.innerHTML = "";
            } else {
                qrisCard.className = "border-2 border-[#38BDF8] bg-sky-50/30 rounded-xl p-3 flex items-center justify-between cursor-pointer transition";
                radioQris.className = "w-5 h-5 rounded-full bg-[#38BDF8] flex items-center justify-center text-white text-xs font-bold shadow-xs";
                radioQris.innerHTML = "✓";

                codCard.className = "border border-slate-200 rounded-xl p-3 flex items-center justify-between cursor-pointer hover:border-slate-300 transition";
                radioCod.className = "w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center";
                radioCod.innerHTML = "";
            }
        }

        function updateRingkasan() {
            const kecepatan = document.getElementById('select-kecepatan').options[document.getElementById('select-kecepatan').selectedIndex].text;
            document.getElementById('summary-nama-layanan').innerText = namaLayanan + ' ' + kecepatan;
            updateHargaSatuan();

            const subtotal = hitungSubtotal();
            const reward = updateDiskonReward(subtotal);
            const ongkir = updateBiayaAntar();
            const total = Math.max(0, subtotal + ongkir - diskonKupon - reward.diskon);

            document.getElementById('label-subtotal').innerText = formatRupiah(subtotal);
            document.getElementById('label-total').innerText = formatRupiah(total);
        }

        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function updateBiayaAntar() {
            const alamat = document.getElementById('input-alamat').value;
            const diDalamKampus = alamat.toLowerCase().includes('kampus');
            biayaAntar = diDalamKampus ? biayaAntarKampus : biayaAntarLuarKampus;

            document.getElementById('label-area-antar').innerText = diDalamKampus
                ? 'Biaya Pengantaran (Dalam Kampus)'
                : 'Biaya Pengantaran (Luar Kampus)';
            document.getElementById('label-biaya-antar').innerText = formatRupiah(biayaAntar);
            return biayaAntar;
        }

        function buatQrDummy() {
            const grid = document.getElementById('qr-dummy-grid');
            grid.innerHTML = '';
            grid.style.gridTemplateColumns = 'repeat(21, 1fr)';
            grid.style.gridTemplateRows = 'repeat(21, 1fr)';
            grid.style.display = 'grid';

            for (let y = 0; y < 21; y++) {
                for (let x = 0; x < 21; x++) {
                    const finder = (x < 7 && y < 7) || (x > 13 && y < 7) || (x < 7 && y > 13);
                    const finderOuter = finder && ((x % 7 === 0 || y % 7 === 0 || (y === 6) || (x === 6) || (x === 14) || (y === 14)));
                    const finderInner = finder && (
                        (x >= 2 && x <= 4 && y >= 2 && y <= 4) ||
                        (x >= 16 && x <= 18 && y >= 2 && y <= 4) ||
                        (x >= 2 && x <= 4 && y >= 16 && y <= 18)
                    );
                    const hitam = finderInner || (finder && !finderOuter) || (!finder && ((x * 7 + y * 11 + x * y) % 5 < 2));
                    const sel = document.createElement('span');
                    sel.style.background = hitam ? '#0f172a' : '#ffffff';
                    grid.appendChild(sel);
                }
            }
        }

        function konfirmasiPesanan() {
            const subtotal = hitungSubtotal();
            const alamat = document.getElementById('input-alamat').value.trim();
            if (!alamat) {
                alert('Alamat penjemputan wajib diisi.');
                document.getElementById('input-alamat').focus();
                return;
            }
            const reward = updateDiskonReward(subtotal);
            const diskonReward = reward.diskon;
            const ongkir = updateBiayaAntar();
            const total = Math.max(0, subtotal + ongkir - diskonKupon - diskonReward);

            document.getElementById('modal-layanan').innerText = document.getElementById('summary-nama-layanan').innerText;
            document.getElementById('modal-berat').innerText = getJumlahPesanan();
            document.getElementById('modal-total').innerText = formatRupiah(total);
            document.getElementById('modal-metode').innerText = metodeBayar === 'cod' ? 'Bayar di Tempat (COD)' : 'QRIS / E-Wallet';
            const areaQris = document.getElementById('modal-qris');
            if (metodeBayar === 'qris') {
                areaQris.classList.remove('hidden');
                buatQrDummy();
            } else {
                areaQris.classList.add('hidden');
            }

            const pesanan = {
                id: '#' + Math.random().toString(36).substring(2, 10).toUpperCase(),
                layanan: document.getElementById('summary-nama-layanan').innerText,
                kategori: namaLayanan,
                berat: getJumlahPesanan(),
                tanggal_pesan: new Date().toLocaleString('id-ID'),
                estimasi_selesai: 'Menunggu penjemputan kurir',
                outlet: 'CleanZone Express Hub Kampus',
                total: formatRupiah(total),
                subtotal: formatRupiah(subtotal),
                diskon_reward: formatRupiah(diskonReward),
                reward_redeemed: reward.milestoneAktif && diskonReward > 0,
                reward_override_redeemed: reward.overrideAktif && diskonReward > 0,
                ongkir: formatRupiah(ongkir),
                status_badge: 'Menunggu Kurir',
                kurir_status: 'Mencari Kurir Shuttle Terdekat...',
                progress_step: 1,
                step_name: 'Menunggu Kurir',
                telepon: '0812 3337 539',
                alamat: alamat,
                catatan: document.getElementById('input-catatan').value.trim() || 'Tidak ada catatan khusus.',
                metode_pembayaran: metodeBayar === 'cod' ? 'Bayar di Tempat (COD)' : 'QRIS / E-Wallet'
            };
            const pesananTersimpan = JSON.parse(localStorage.getItem('cleanzone_orders') || '[]');
            pesananTersimpan.unshift(pesanan);
            localStorage.setItem('cleanzone_orders', JSON.stringify(pesananTersimpan));
            if (reward.overrideAktif && diskonReward > 0) {
                localStorage.setItem('cleanzone_reward_override', 'used');
            }

            const modal = document.getElementById('modal-pesanan');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModal() {
            const modal = document.getElementById('modal-pesanan');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        const params = new URLSearchParams(window.location.search);
        const layananAwal = params.get('layanan');
        if (layananAwal && document.getElementById('card-' + layananAwal)) {
            const dataLayanan = {
                kiloan: ['Cuci Kiloan', 6000, '/ Kg'],
                satuan: ['Cuci Satuan', 10000, '/ Pcs'],
                kilat: ['Cuci Kilat', 30000, '/ Kg'],
                setrika: ['Cuci Setrika', 10000, '/ Kg']
            };
            const [nama, harga, unit] = dataLayanan[layananAwal];
            selectService(layananAwal, nama, harga, unit);
        }

        if (params.get('kupon') === 'KILAT50' || localStorage.getItem('cleanzone_coupon') === 'KILAT50') {
            diskonKupon = Math.min(15000, hitungSubtotal() * 0.5);
            localStorage.removeItem('cleanzone_coupon');
        }

        if (localStorage.getItem('cleanzone_reward_override_granted') !== 'true') {
            localStorage.setItem('cleanzone_reward_override', 'active');
            localStorage.setItem('cleanzone_reward_override_granted', 'true');
        }

        // Jalankan kalkulasi inisial saat pertama dibuka
        updateLabelBerat();
        updateRingkasan();
    </script>
    <script src="avatar.js"></script>
</body>
</html>
