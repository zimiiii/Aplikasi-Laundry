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

document.addEventListener('DOMContentLoaded', sinkronkanAvatarSidebar);
window.addEventListener('storage', event => {
    if (event.key === 'cleanzone_avatar') {
        sinkronkanAvatarSidebar();
    }
});
