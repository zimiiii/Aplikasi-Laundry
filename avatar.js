function sinkronkanAvatarSidebar() {
    const avatar = localStorage.getItem('cleanzone_avatar');
    document.querySelectorAll('.sidebar-avatar').forEach(element => {
        element.replaceChildren();
        if (avatar) {
            const image = document.createElement('img');
            image.src = avatar;
            image.alt = 'Foto profil';
            image.className = 'w-full h-full object-cover';
            element.appendChild(image);
            element.classList.add('overflow-hidden');
        } else {
            element.textContent = 'U';
            element.classList.remove('overflow-hidden');
        }
    });
}

function sinkronkanNamaProfil(nama) {
    if (typeof nama !== 'string') {
        const profil = JSON.parse(localStorage.getItem('cleanzone_profile') || 'null');
        nama = profil && typeof profil.nama === 'string' ? profil.nama : '';
    }

    nama = nama.trim();
    if (!nama) return;

    document.querySelectorAll('.sidebar-user-name, .profile-display-name').forEach(element => {
        element.textContent = nama;
    });
}

function sinkronkanDataProfil() {
    sinkronkanAvatarSidebar();
    sinkronkanNamaProfil();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', sinkronkanDataProfil);
} else {
    sinkronkanDataProfil();
}

window.addEventListener('storage', event => {
    if (event.key === 'cleanzone_avatar') {
        sinkronkanAvatarSidebar();
    }
    if (event.key === 'cleanzone_profile') {
        sinkronkanNamaProfil();
    }
});

function setMobileSidebarState(open) {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('mobile-sidebar-backdrop');
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    if (!sidebar) return;

    if (open) {
        sidebar.classList.remove('-translate-x-full');
        sidebar.classList.add('translate-x-0');
        if (backdrop) backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    } else {
        sidebar.classList.add('-translate-x-full');
        sidebar.classList.remove('translate-x-0');
        if (backdrop) backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    }

    if (toggleBtn) {
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
}

function toggleMobileSidebar() {
    const sidebar = document.getElementById('app-sidebar');
    if (!sidebar) return;
    const isClosed = sidebar.classList.contains('-translate-x-full');
    setMobileSidebarState(isClosed);
}

function closeMobileSidebar() {
    setMobileSidebarState(false);
}

document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        closeMobileSidebar();
    }
});

window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024) {
        setMobileSidebarState(false);
    }
});
