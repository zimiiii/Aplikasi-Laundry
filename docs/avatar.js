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
