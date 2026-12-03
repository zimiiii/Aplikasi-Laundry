<?php
// Data dinamis profil pengguna CleanZone
$namaLengkap = "Mahasiswa CleanZone";
$username = "USER";
$role = "Mahasiswa Aktif";
$telepon = "0812 3337 539";
$email = "mahasiswa@kampus.ac.id";
$alamat = "Asrama - Baskin Layaknwa, No. 3812, Belantas, Medan";

// Statistik Pengguna
$statistik = [
    'pesanan_selesai' => 12,
    'metode_favorit' => 'OVO / QRIS',
    'total_cucian' => '32.5 Kg',
    'poin_loyalitas' => '450 Poin'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - CleanZone</title>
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
                <!-- Logo CleanZone -->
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
                    <a href="Aktivitas.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-brandBlue font-medium text-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Aktivitas
                    </a>
                    <!-- Profil Aktif -->
                    <a href="Profil.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-sky-50 text-brandBlue font-semibold text-sm">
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
                        <p class="text-xs font-bold text-slate-700 uppercase"><?php echo $username; ?></p>
                        <p class="text-[11px] text-slate-400"><?php echo $role; ?></p>
                    </div>
                </div>
                <a href="index.php" class="w-full py-2 bg-sky-50 hover:bg-sky-100 text-brandBlue text-xs font-semibold rounded-lg transition block text-center">
                    Keluar
                </a>
            </div>
        </aside>

        <!-- KONTEN UTAMA & DETAIL PENGATURAN -->
        <main class="flex-1 p-8 max-w-7xl mx-auto space-y-6">

            <!-- Judul Halaman (Sesuai Permintaan User) -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Profil</h1>
                    <p class="text-xs text-slate-400 mt-1">Kelola data pribadi, informasi akun, dan preferensi layanan kamu.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold border border-emerald-100">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Akun Terverifikasi
                </span>
            </div>

            <!-- Grid 2 Kolom (Form Data Pribadi & Keamanan/Statistik) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- KOLOM KIRI (KARTU EDIT DATA PRIBADI) - 7 Kolom -->
                <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-3xl border border-slate-100 shadow-sm flex flex-col justify-between">
                    
                    <!-- Avatar Pengguna dengan Tombol Edit & Kamera -->
                    <div class="flex flex-col items-center mb-6">
                        <div class="relative">
                            <!-- Lingkaran Avatar Utama -->
                            <div id="avatar-preview" class="w-24 h-24 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 shadow-inner overflow-hidden">
                                <svg class="w-14 h-14 text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            </div>
                            <input type="file" id="input-foto" accept="image/*" class="hidden">
                            <input type="file" id="input-foto-kamera" accept="image/*" capture="user" class="hidden">

                            <!-- Tombol Edit Pensil (Kanan Atas) -->
                            <button type="button" onclick="gantiAvatar()" title="Edit Profil" 
                                    class="absolute -top-1 -right-1 w-7 h-7 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-white flex items-center justify-center shadow-md transition-all duration-200 hover:scale-105">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>

                            <!-- Tombol Kamera Foto (Kanan Bawah) -->
                            <button type="button" onclick="gantiFoto()" title="Upload Foto" 
                                    class="absolute -bottom-1 -right-1 w-7 h-7 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-white flex items-center justify-center shadow-md transition-all duration-200 hover:scale-105">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </button>
                        </div>

                        <h2 class="text-base font-bold text-slate-900 mt-3 uppercase tracking-wider"><?php echo $username; ?></h2>
                        <span class="text-xs text-slate-400 font-medium"><?php echo $role; ?></span>
                    </div>

                    <!-- Form Input Data Pribadi dengan Ikon yang Diperbagus -->
                    <form id="form-profil" onsubmit="simpanProfil(event)" class="space-y-4">
                        
                        <!-- 1. Nama Lengkap -->
                        <div class="flex items-center gap-3.5 pb-3 border-b border-slate-100 group">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0284C7] flex items-center justify-center shrink-0 group-focus-within:bg-blue-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs font-bold text-slate-800">Nama Lengkap</label>
                                <input type="text" id="input-nama" value="<?php echo $namaLengkap; ?>" placeholder="(Nama Lengkap)" 
                                       class="w-full text-xs text-slate-600 bg-transparent focus:outline-none focus:text-slate-900 font-medium mt-0.5">
                            </div>
                        </div>

                        <!-- 2. Nomor Telepon -->
                        <div class="flex items-center gap-3.5 pb-3 border-b border-slate-100 group">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-focus-within:bg-emerald-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs font-bold text-slate-800">Nomor Telepon</label>
                                <input type="text" id="input-telepon" value="<?php echo $telepon; ?>" placeholder="(Nomor Telepon)" 
                                       class="w-full text-xs text-slate-600 bg-transparent focus:outline-none focus:text-slate-900 font-medium mt-0.5">
                            </div>
                        </div>

                        <!-- 3. Alamat Email -->
                        <div class="flex items-center gap-3.5 pb-3 border-b border-slate-100 group">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 group-focus-within:bg-purple-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs font-bold text-slate-800">Alamat Email</label>
                                <input type="email" id="input-email" value="<?php echo $email; ?>" placeholder="(Alamat Email)" 
                                       class="w-full text-xs text-slate-600 bg-transparent focus:outline-none focus:text-slate-900 font-medium mt-0.5">
                            </div>
                        </div>

                        <!-- 4. Alamat Rumah/Kos -->
                        <div class="flex items-center gap-3.5 pb-3 border-b border-slate-100 group">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 group-focus-within:bg-amber-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs font-bold text-slate-800">Alamat Rumah/Kos</label>
                                <input type="text" id="input-alamat" value="<?php echo $alamat; ?>" placeholder="(Alamat Pengiriman/Penjemputan)" 
                                       class="w-full text-xs text-slate-600 bg-transparent focus:outline-none focus:text-slate-900 font-medium mt-0.5">
                            </div>
                        </div>

                        <!-- Tombol Simpan Perubahan -->
                        <button type="submit" 
                                class="w-full py-3.5 bg-[#0284C7] hover:bg-[#0369a1] active:scale-98 text-white font-bold text-xs tracking-wider rounded-2xl shadow-md shadow-sky-500/25 transition mt-6 uppercase">
                            Simpan Perubahan
                        </button>
                    </form>

                </div>

                <!-- KOLOM KANAN (KEAMANAN, PENGATURAN & STATISTIK) - 5 Kolom -->
                <div class="lg:col-span-5 space-y-6">

                    <!-- Kartu: Keamanan & Pengaturan -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-3">
                        <h2 class="font-bold text-slate-900 text-sm mb-4">Keamanan & Pengaturan</h2>

                        <!-- 1. Ubah Kata Sandi -->
                        <a href="javascript:void(0)" onclick="bukaModalKeamanan('Ubah Kata Sandi')" 
                           class="flex items-center justify-between p-3 rounded-2xl hover:bg-slate-50 transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700 group-hover:text-brandBlue transition">Ubah Kata Sandi</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-brandBlue transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>

                        <!-- 2. Metode Pembayaran Tersimpan -->
                        <a href="javascript:void(0)" onclick="bukaModalKeamanan('Metode Pembayaran Tersimpan')" 
                           class="flex items-center justify-between p-3 rounded-2xl hover:bg-slate-50 transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#0284C7] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700 group-hover:text-brandBlue transition">Metode Pembayaran Tersimpan</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-brandBlue transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>

                        <!-- 3. Pengaturan Notifikasi -->
                        <a href="javascript:void(0)" onclick="bukaModalKeamanan('Pengaturan Notifikasi')" 
                           class="flex items-center justify-between p-3 rounded-2xl hover:bg-slate-50 transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700 group-hover:text-brandBlue transition">Pengaturan Notifikasi</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-brandBlue transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>

                        <!-- 4. Bantuan & Layanan Pelanggan -->
                        <a href="javascript:void(0)" onclick="bukaModalKeamanan('Bantuan & Layanan Pelanggan')" 
                           class="flex items-center justify-between p-3 rounded-2xl hover:bg-slate-50 transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700 group-hover:text-brandBlue transition">Bantuan & Layanan Pelanggan</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-brandBlue transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>

                        <!-- 5. Syarat & Ketentuan -->
                        <a href="javascript:void(0)" onclick="bukaModalKeamanan('Syarat & Ketentuan')" 
                           class="flex items-center justify-between p-3 rounded-2xl hover:bg-slate-50 transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700 group-hover:text-brandBlue transition">Syarat & Ketentuan</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-brandBlue transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>

                    <!-- Kartu: Statistik Penggunaan Sesuai Gambar -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-3">
                        <h2 class="font-bold text-slate-900 text-sm mb-4">Statistik Penggunaan</h2>

                        <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span class="text-xs font-semibold text-slate-700">Pesanan Selesai</span>
                            </div>
                            <span class="text-xs font-extrabold text-slate-900 bg-white px-3 py-1 rounded-lg border border-slate-200/60 shadow-2xs">
                                <?php echo $statistik['pesanan_selesai']; ?>
                            </span>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2 h-2 rounded-full bg-[#38BDF8]"></span>
                                <span class="text-xs font-semibold text-slate-700">Metode Pembayaran Favorit</span>
                            </div>
                            <span class="text-xs font-extrabold text-slate-900 bg-white px-3 py-1 rounded-lg border border-slate-200/60 shadow-2xs">
                                <?php echo $statistik['metode_favorit']; ?>
                            </span>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                                <span class="text-xs font-semibold text-slate-700">Total Pakaian Dicuci</span>
                            </div>
                            <span class="text-xs font-extrabold text-slate-900 bg-white px-3 py-1 rounded-lg border border-slate-200/60 shadow-2xs">
                                <?php echo $statistik['total_cucian']; ?>
                            </span>
                        </div>
                    </div>

                </div>

            </div>

        </main>

    </div>

    <!-- Script Interaktif untuk Profil -->
    <script>
        function simpanProfil(e) {
            e.preventDefault();
            const nama = document.getElementById('input-nama').value;
            const data = {
                nama: nama,
                telepon: document.getElementById('input-telepon').value,
                email: document.getElementById('input-email').value,
                alamat: document.getElementById('input-alamat').value
            };
            if (!data.nama || !data.telepon || !data.email || !data.alamat) {
                alert('Semua data profil wajib diisi.');
                return;
            }
            localStorage.setItem('cleanzone_profile', JSON.stringify(data));
            alert('Sukses! Perubahan profil untuk "' + nama + '" berhasil disimpan.');
        }

        function gantiAvatar() {
            document.getElementById('input-foto').click();
        }

        function gantiFoto() {
            document.getElementById('input-foto-kamera').click();
        }

        function bukaModalKeamanan(fitur) {
            const isi = {
                'Ubah Kata Sandi': '<label class="block text-left text-xs font-bold mb-1">Kata sandi baru</label><input id="password-baru" type="password" class="w-full border rounded-xl px-3 py-2 mb-3"><label class="block text-left text-xs font-bold mb-1">Konfirmasi kata sandi</label><input id="password-konfirmasi" type="password" class="w-full border rounded-xl px-3 py-2">',
                'Metode Pembayaran Tersimpan': '<p>QRIS / E-Wallet dan Bayar di Tempat (COD) tersedia saat membuat pesanan.</p>',
                'Pengaturan Notifikasi': '<label class="flex items-center justify-between text-sm"><span>Notifikasi pesanan</span><input id="notif-pesanan" type="checkbox" checked class="w-4 h-4"></label><label class="flex items-center justify-between text-sm mt-3"><span>Promo & informasi</span><input id="notif-promo" type="checkbox" checked class="w-4 h-4"></label>',
                'Bantuan & Layanan Pelanggan': '<p>Butuh bantuan? Hubungi Admin CleanZone melalui WhatsApp.</p><a target="_blank" rel="noopener" href="https://wa.me/628123337539" class="inline-block mt-3 px-4 py-2 rounded-xl bg-emerald-500 text-white text-xs font-bold">Buka WhatsApp</a>',
                'Syarat & Ketentuan': '<p class="text-left">Pengguna wajib memberikan alamat yang benar, menjaga pakaian, dan menyelesaikan pembayaran sesuai metode yang dipilih.</p>'
            };
            const backdrop = document.createElement('div');
            backdrop.className = 'fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4';
            backdrop.innerHTML = `<div class="bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl"><div class="flex items-center justify-between mb-4"><h3 class="font-bold text-slate-900">${fitur}</h3><button id="tutup-pengaturan" class="text-slate-400 text-xl">&times;</button></div><div class="text-xs text-slate-600 space-y-2">${isi[fitur] || ''}</div><button id="simpan-pengaturan" class="mt-5 w-full py-3 rounded-xl bg-[#0284C7] text-white text-xs font-bold">Simpan</button></div>`;
            document.body.appendChild(backdrop);
            backdrop.querySelector('#tutup-pengaturan').onclick = () => backdrop.remove();
            backdrop.querySelector('#simpan-pengaturan').onclick = () => {
                if (fitur === 'Ubah Kata Sandi') {
                    const satu = backdrop.querySelector('#password-baru').value;
                    const dua = backdrop.querySelector('#password-konfirmasi').value;
                    if (satu.length < 6 || satu !== dua) {
                        alert('Kata sandi minimal 6 karakter dan konfirmasi harus sama.');
                        return;
                    }
                }
                alert(fitur + ' berhasil disimpan.');
                backdrop.remove();
            };
        }

        function tampilkanFoto(file) {
            if (!file) return;
            const reader = new FileReader();
            reader.onload = () => {
                localStorage.setItem('cleanzone_avatar', reader.result);
                document.getElementById('avatar-preview').innerHTML = '<img src="' + reader.result + '" class="w-full h-full object-cover">';
                sinkronkanAvatarSidebar();
            };
            reader.readAsDataURL(file);
        }

        document.getElementById('input-foto').addEventListener('change', e => tampilkanFoto(e.target.files[0]));
        document.getElementById('input-foto-kamera').addEventListener('change', e => tampilkanFoto(e.target.files[0]));

        const profilTersimpan = JSON.parse(localStorage.getItem('cleanzone_profile') || 'null');
        if (profilTersimpan) {
            document.getElementById('input-nama').value = profilTersimpan.nama;
            document.getElementById('input-telepon').value = profilTersimpan.telepon;
            document.getElementById('input-email').value = profilTersimpan.email;
            document.getElementById('input-alamat').value = profilTersimpan.alamat;
        }
        const avatarTersimpan = localStorage.getItem('cleanzone_avatar');
        if (avatarTersimpan) {
            document.getElementById('avatar-preview').innerHTML = '<img src="' + avatarTersimpan + '" class="w-full h-full object-cover">';
        }
    </script>
    <script src="avatar.js"></script>
</body>
</html>
