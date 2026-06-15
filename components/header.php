<!-- TopNavBar -->
    <header class="fixed top-0 w-full z-50 shadow-sm bg-surface">
        <div class="flex justify-between items-center h-16 px-gutter max-w-container-max mx-auto">
            <div class="text-headline-md font-headline-md text-primary">CampusMarket</div>
            <nav class="hidden md:flex items-center gap-8">
                <a class="text-primary font-bold border-b-2 border-primary pb-1 font-body-md text-body-md cursor-pointer"
                    href="index.php">Home</a>
                <a class="text-on-surface-variant font-label-md hover:text-primary transition-colors cursor-pointer"
                    href="./marketplace.php">Buy</a>
                <a class="text-on-surface-variant font-label-md hover:text-primary transition-colors cursor-pointer"
                    href="./profile/product_upload.php">Sell</a>
            </nav>
            <div class="flex items-center gap-4">
                <div
                    class="hidden md:flex items-center bg-surface-container rounded-full px-4 py-2 border border-outline-variant">
                    <span class="material-symbols-outlined text-on-surface-variant mr-2"
                        data-icon="search">search</span>
                    <input class="bg-transparent border-none focus:ring-0 text-label-md w-48"
                        placeholder="Search products..." type="text" />
                </div>
                <button
                    class="flex items-center gap-2 text-on-surface-variant hover:text-primary transition-opacity active:opacity-80 cursor-pointer">
                    <a href="./profile/cart.php" class="material-symbols-outlined" data-icon="shopping_bag">shopping_bag</a>
                    <a href="./profile/cart.php" class="hidden lg:inline font-label-md">Cart</a>
                </button>
                <button
                    class="flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded-xl font-label-md hover:opacity-90 active:scale-95 transition-all">
                    <a href="./profile/dashboard.php" class="material-symbols-outlined" data-icon="account_circle">account_circle</a>
                    <a href="./profile/dashboard.php" class="hidden lg:inline">Profile</a>
                </button>
            </div>
        </div>
    </header>