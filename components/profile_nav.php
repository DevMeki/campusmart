<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- SideNavBar -->
<aside id="profile-sidebar"
    class="fixed left-0 top-16 h-[calc(100vh-64px)] w-64 flex flex-col bg-surface-container-low dark:bg-on-surface border-r border-outline-variant z-40 transition-transform duration-300 transform -translate-x-full lg:translate-x-0 overflow-y-auto p-4">
    <div class="mb-8 px-4 py-2">
        <h2 class="text-primary font-headline-md font-headline-md">Vendor Portal</h2>
        <p class="text-on-surface-variant text-label-sm">Manage your campus store</p>
    </div>
    <nav class="flex flex-col gap-2">
        <a class="flex items-center gap-3 <?php echo ($current_page == 'dashboard.php') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-high'; ?> rounded-lg px-4 py-3 font-label-md active:scale-[0.98] transition-all"
            href="dashboard.php">
            <span class="material-symbols-outlined" <?php echo ($current_page == 'dashboard.php') ? 'style="font-variation-settings: \'FILL\' 1;"' : ''; ?>>dashboard</span>
            <span>Dashboard</span>
        </a>
        <a class="flex items-center gap-3 <?php echo ($current_page == 'my_products.php') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-high'; ?> rounded-lg px-4 py-3 font-label-md active:scale-[0.98] transition-all"
            href="my_products.php">
            <span class="material-symbols-outlined" <?php echo ($current_page == 'my_products.php') ? 'style="font-variation-settings: \'FILL\' 1;"' : ''; ?>>inventory_2</span>
            <span>My Products</span>
        </a>
        <a class="flex items-center gap-3 <?php echo ($current_page == 'sales.php') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-high'; ?> rounded-lg px-4 py-3 font-label-md active:scale-[0.98] transition-all"
            href="sales.php">
            <span class="material-symbols-outlined" <?php echo ($current_page == 'sales.php') ? 'style="font-variation-settings: \'FILL\' 1;"' : ''; ?>>payments</span>
            <span>Sales</span>
        </a>
        <a class="flex items-center gap-3 <?php echo ($current_page == 'offers.php') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-high'; ?> rounded-lg px-4 py-3 font-label-md active:scale-[0.98] transition-all"
            href="offers.php">
            <span class="material-symbols-outlined" <?php echo ($current_page == 'offers.php') ? 'style="font-variation-settings: \'FILL\' 1;"' : ''; ?>>local_offer</span>
            <span>Offers</span>
        </a>
        <a class="flex items-center gap-3 <?php echo ($current_page == 'setting.php') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-high'; ?> rounded-lg px-4 py-3 font-label-md active:scale-[0.98] transition-all"
            href="setting.php">
            <span class="material-symbols-outlined" <?php echo ($current_page == 'setting.php') ? 'style="font-variation-settings: \'FILL\' 1;"' : ''; ?>>settings</span>
            <span>Settings</span>
        <a class="flex items-center gap-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg px-4 py-3 font-label-md active:scale-[0.98] transition-all"
            href="../api/auth/logout.php">
            <span class="material-symbols-outlined">logout</span>
            <span>Logout</span>
        </a>
    </nav>
    <a href="product_upload.php"
        class="mt-auto mx-4 bg-primary text-on-primary py-3 px-4 rounded-xl font-label-md active:scale-95 transition-transform flex items-center justify-center gap-2">
        <span class="material-symbols-outlined">add</span>
        List New Item
    </a>
</aside>

<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden transition-opacity duration-300 opacity-0"></div>

<script>
    const sidebar = document.getElementById('profile-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const menuBtn = document.getElementById('menu-btn');

    function toggleSidebar() {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
        setTimeout(() => {
            overlay.classList.toggle('opacity-0');
        }, 10);
    }

    if (menuBtn) {
        menuBtn.addEventListener('click', toggleSidebar);
    }
    overlay.addEventListener('click', toggleSidebar);
</script>
