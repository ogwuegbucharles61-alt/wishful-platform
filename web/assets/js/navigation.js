document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('wishfulSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const openBtn = document.getElementById('sidebarToggle');
    const closeBtn = document.getElementById('sidebarClose');

    // Function to Open Sidebar
    if (openBtn) {
        openBtn.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.add('active');
            overlay.style.display = 'block';
            // Small timeout to allow display:block to trigger before opacity transition
            setTimeout(() => { overlay.classList.add('active'); }, 10);
        });
    }

    // Function to Close Sidebar
    function closeMenu() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        setTimeout(() => { overlay.style.display = 'none'; }, 400);
    }

    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (overlay) overlay.addEventListener('click', closeMenu);
});