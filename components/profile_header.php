<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 shadow-sm bg-surface dark:bg-on-surface">
    <div class="flex justify-between items-center h-16 px-gutter max-w-container-max mx-auto">
        <div class="flex items-center gap-4">
            <button id="menu-btn" class="lg:hidden p-2 -ml-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors active:scale-95">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <div class="text-headline-md font-headline-md text-primary">CampusMarket</div>
        </div>
        <div class="hidden md:flex items-center gap-8">
            <a class="text-on-surface-variant font-label-md hover:text-primary transition-colors cursor-pointer"
                href="../index.php">Home</a>
            <a class="text-on-surface-variant font-label-md hover:text-primary transition-colors cursor-pointer"
                href="../marketplace.php">Buy</a>
            <a class="text-on-surface-variant font-label-md hover:text-primary transition-colors cursor-pointer"
                href="../profile/product_upload.php">Sell</a>
        </div>
        <div class="flex items-center gap-4">
            <div
                class="cursor-pointer active:opacity-80 transition-opacity p-2 rounded-full hover:bg-surface-container-high">
                <a href="../profile/cart.php" class="material-symbols-outlined text-on-surface-variant">shopping_bag</a>
            </div>
            <div
                class="cursor-pointer active:opacity-80 transition-opacity flex items-center gap-2 bg-surface-container-high px-3 py-1.5 rounded-full">
                <a href="../profile/dashboard.php"
                    class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold text-label-md">
                    JD</a>
                <a href="../profile/dashboard.php" class="font-label-md text-on-surface hidden sm:inline">Profile</a>
            </div>
        </div>
    </div>
</nav>