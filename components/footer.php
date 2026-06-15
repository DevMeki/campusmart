<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Footer -->
<footer class="w-full mt-auto bg-surface-container-highest border-t border-outline-variant">
    <div
        class="w-full py-12 px-gutter flex flex-col md:flex-row justify-between items-center gap-8 max-w-container-max mx-auto">
        <div class="flex flex-col items-center md:items-start gap-4">
            <div class="text-primary font-headline-lg">CampusMarket</div>
            <p class="text-on-tertiary-fixed-variant font-label-sm text-center md:text-left max-w-xs">
                © 2026 CampusMarket. Verified Nigerian Student Marketplace.
            </p>
        </div>
        <div class="flex flex-wrap justify-center gap-8">
            <a class="text-on-tertiary-fixed-variant font-label-sm hover:text-secondary transition-colors cursor-pointer"
                href="terms.php">Terms of Service</a>
            <a class="text-on-tertiary-fixed-variant font-label-sm hover:text-secondary transition-colors cursor-pointer"
                href="privacy.php">Privacy Policy</a>
            <a class="text-on-tertiary-fixed-variant font-label-sm hover:text-secondary transition-colors cursor-pointer"
                href="help.php">Help Center</a>
            <a class="text-on-tertiary-fixed-variant font-label-sm hover:text-secondary transition-colors cursor-pointer"
                href="safety.php">Campus Safety</a>
        </div>
        <div class="flex gap-4">
            <div
                class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary cursor-pointer hover:bg-primary hover:text-on-primary transition-colors">
                <span class="material-symbols-outlined" data-icon="share">share</span>
            </div>
            <div
                class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary cursor-pointer hover:bg-primary hover:text-on-primary transition-colors">
                <span class="material-symbols-outlined" data-icon="alternate_email">alternate_email</span>
            </div>
        </div>
    </div>
</footer>
<!-- BottomNavBar (Mobile Only) -->
<nav
    class="fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-2 py-3 pb-safe bg-surface border-t border-outline-variant shadow-[0_-4px_20px_rgba(0,0,0,0.05)] md:hidden">
    <a href="index.php" class="flex flex-col items-center gap-1 group flex-1">
        <div
            class="relative flex items-center justify-center px-6 py-1 rounded-full <?php echo ($current_page == 'index.php') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-high'; ?> transition-all duration-300">
            <span class="material-symbols-outlined text-[24px]"
                <?php echo ($current_page == 'index.php') ? 'style="font-variation-settings: \'FILL\' 1;"' : ''; ?>>home</span>
        </div>
        <span
            class="text-[11px] font-medium <?php echo ($current_page == 'index.php') ? 'text-on-surface font-bold' : 'text-on-surface-variant'; ?>">Home</span>
    </a>
    <a href="marketplace.php" class="flex flex-col items-center gap-1 group flex-1">
        <div
            class="relative flex items-center justify-center px-6 py-1 rounded-full <?php echo ($current_page == 'marketplace.php') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-high'; ?> transition-all duration-300">
            <span class="material-symbols-outlined text-[24px]"
                <?php echo ($current_page == 'marketplace.php') ? 'style="font-variation-settings: \'FILL\' 1;"' : ''; ?>>storefront</span>
        </div>
        <span
            class="text-[11px] font-medium <?php echo ($current_page == 'marketplace.php') ? 'text-on-surface font-bold' : 'text-on-surface-variant'; ?>">Buy</span>
    </a>
    <a href="profile/product_upload.php" class="flex flex-col items-center gap-1 group flex-1">
        <div
            class="relative flex items-center justify-center px-6 py-1 rounded-full <?php echo ($current_page == 'product_upload.php') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-high'; ?> transition-all duration-300">
            <span class="material-symbols-outlined text-[24px]"
                <?php echo ($current_page == 'product_upload.php') ? 'style="font-variation-settings: \'FILL\' 1;"' : ''; ?>>sell_cloud</span>
        </div>
        <span
            class="text-[11px] font-medium <?php echo ($current_page == 'product_upload.php') ? 'text-on-surface font-bold' : 'text-on-surface-variant'; ?>">Sell</span>
    </a>
    <a href="profile/dashboard.php" class="flex flex-col items-center gap-1 group flex-1">
        <div
            class="relative flex items-center justify-center px-6 py-1 rounded-full <?php echo ($current_page == 'dashboard.php' || $current_page == 'cart.php' || $current_page == 'my_products.php' || $current_page == 'setting.php' || $current_page == 'product_upload.php') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-high'; ?> transition-all duration-300">
            <span class="material-symbols-outlined text-[24px]"
                <?php echo ($current_page == 'dashboard.php' || $current_page == 'cart.php' || $current_page == 'my_products.php' || $current_page == 'setting.php' || $current_page == 'product_upload.php') ? 'style="font-variation-settings: \'FILL\' 1;"' : ''; ?>>person</span>
        </div>
        <span
            class="text-[11px] font-medium <?php echo ($current_page == 'dashboard.php' || $current_page == 'cart.php' || $current_page == 'my_products.php' || $current_page == 'setting.php' || $current_page == 'product_upload.php') ? 'text-on-surface font-bold' : 'text-on-surface-variant'; ?>">Profile</span>
    </a>
</nav>
<!-- FAB (Contextual for Home/Search) -->
<a href="profile/product_upload.php"
    class="fixed bottom-24 right-6 md:bottom-12 md:right-12 w-16 h-16 bg-secondary-container text-on-secondary-container rounded-full shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all z-40 group">
    <span class="material-symbols-outlined text-3xl" data-icon="add">add</span>
    <span
        class="absolute right-full mr-4 bg-on-surface text-surface text-xs font-bold px-3 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Sell
        Item</span>
</a>