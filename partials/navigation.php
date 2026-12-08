<?php
$activePage = $activePage ?? 'beranda';
$sidebarUserName = $sidebarUserName ?? 'USER';
$sidebarRole = $sidebarRole ?? 'Mahasiswa Aktif';
$useLogoutButton = $useLogoutButton ?? false;

$navItems = [
    [
        'key' => 'beranda',
        'href' => 'index.php',
        'label' => 'Beranda',
        'short' => 'Beranda',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>',
    ],
    [
        'key' => 'pesan',
        'href' => 'PesanLaundry.php',
        'label' => 'Pesan Laundry',
        'short' => 'Pesan',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
    ],
    [
        'key' => 'pesanan',
        'href' => 'PesananSaya.php',
        'label' => 'Pesanan Saya',
        'short' => 'Pesanan',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>',
    ],
    [
        'key' => 'aktivitas',
        'href' => 'Aktivitas.php',
        'label' => 'Aktivitas',
        'short' => 'Aktivitas',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
    ],
    [
        'key' => 'profil',
        'href' => 'Profil.php',
        'label' => 'Profil',
        'short' => 'Profil',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>',
    ],
];
?>
<!-- HEADER MOBILE & TABLET -->
<header class="lg:hidden sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200 px-4 py-3 flex items-center justify-between gap-3">
    <div class="flex items-center gap-3 min-w-0">
        <button type="button" id="mobile-menu-toggle" onclick="toggleMobileSidebar()" aria-label="Buka menu navigasi" aria-controls="app-sidebar" aria-expanded="false"
                class="w-10 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 flex items-center justify-center shrink-0 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <a href="index.php" class="flex items-center min-w-0">
            <img src="Foto/Logo.png" alt="Logo CleanZone" class="h-8 w-auto object-contain">
        </a>
    </div>
    <a href="Profil.php" class="flex items-center gap-2 shrink-0" aria-label="Buka Profil">
        <div class="sidebar-avatar w-9 h-9 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-600 text-sm">
            U
        </div>
    </a>
</header>

<!-- BACKDROP DRAWER MOBILE -->
<div id="mobile-sidebar-backdrop" onclick="closeMobileSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden"></div>

<!-- SIDEBAR KIRI (Drawer di Mobile/Tablet, Sticky di Desktop) -->
<aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-6 transform -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:z-auto shrink-0 overflow-y-auto">
    <div>
        <!-- Logo & Tombol Tutup Mobile -->
        <div class="flex items-center justify-between gap-2 mb-8 lg:mb-10">
            <a href="index.php" class="block flex-1">
                <img src="Foto/Logo.png" alt="Logo CleanZone" class="w-full h-auto object-contain">
            </a>
            <button type="button" onclick="closeMobileSidebar()" aria-label="Tutup menu navigasi"
                    class="lg:hidden w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center shrink-0 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Menu Navigasi Sidebar -->
        <nav class="space-y-2">
            <?php foreach ($navItems as $item):
                $isActive = ($item['key'] === $activePage);
                $linkClass = $isActive
                    ? 'flex items-center gap-3 px-4 py-3 rounded-xl bg-sky-50 text-brandBlue font-semibold text-sm'
                    : 'flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-brandBlue font-medium text-sm transition';
            ?>
            <a href="<?php echo $item['href']; ?>" onclick="closeMobileSidebar()" class="<?php echo $linkClass; ?>">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><?php echo $item['icon']; ?></svg>
                <?php echo $item['label']; ?>
            </a>
            <?php endforeach; ?>
        </nav>
    </div>

    <!-- User Profile Box di Sidebar Bawah -->
    <div class="pt-6 border-t border-slate-100 mt-6">
        <div class="flex items-center gap-3 mb-3">
            <div class="sidebar-avatar w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-600 shrink-0">
                U
            </div>
            <div class="min-w-0">
                <p class="sidebar-user-name text-xs font-bold text-slate-700 truncate"><?php echo htmlspecialchars($sidebarUserName); ?></p>
                <p class="text-[11px] text-slate-400 truncate"><?php echo htmlspecialchars($sidebarRole); ?></p>
            </div>
        </div>
        <?php if ($useLogoutButton): ?>
        <button type="button" onclick="keluarAplikasi()" class="w-full py-2 bg-sky-50 hover:bg-sky-100 text-brandBlue text-xs font-semibold rounded-lg transition">
            Keluar
        </button>
        <?php else: ?>
        <a href="index.php" class="w-full py-2 bg-sky-50 hover:bg-sky-100 text-brandBlue text-xs font-semibold rounded-lg transition block text-center">
            Keluar
        </a>
        <?php endif; ?>
    </div>
</aside>

<!-- NAVIGASI BAWAH KHUSUS LAYAR HP -->
<nav class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur border-t border-slate-200 px-1 py-1.5 grid grid-cols-5 gap-1" aria-label="Navigasi Cepat Mobile">
    <?php foreach ($navItems as $item):
        $isActive = ($item['key'] === $activePage);
        $bottomClass = $isActive
            ? 'flex flex-col items-center justify-center py-1.5 px-1 rounded-xl text-brandBlue bg-sky-50/80 font-semibold'
            : 'flex flex-col items-center justify-center py-1.5 px-1 rounded-xl text-slate-500 hover:text-brandBlue font-medium';
    ?>
    <a href="<?php echo $item['href']; ?>" class="<?php echo $bottomClass; ?>">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><?php echo $item['icon']; ?></svg>
        <span class="text-[10px] mt-0.5 leading-tight truncate max-w-full"><?php echo $item['short']; ?></span>
    </a>
    <?php endforeach; ?>
</nav>
