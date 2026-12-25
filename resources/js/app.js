// Sidebar responsif (mobile)
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const menuBtn = document.getElementById('menu-btn');

function toggleSidebar() {
    sidebar?.classList.toggle('-translate-x-full');
    overlay?.classList.toggle('hidden');
}

menuBtn?.addEventListener('click', toggleSidebar);
overlay?.addEventListener('click', toggleSidebar);