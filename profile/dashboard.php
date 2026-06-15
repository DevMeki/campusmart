<?php include 'session_check.php'; ?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <?php include "../theme.php"?>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body {
            background-color: #F8F9FA;
            color: #191c1d;
        }
    </style>
</head>

<body class="font-body-md text-body-md">
    <?php
    include "../components/profile_header.php";
    ?>
    <div class="flex pt-16 min-h-screen">
        <?php include "../components/profile_nav.php"; ?>
        <!-- Main Content Area -->
        <main class="flex-grow lg:ml-64 p-4 md:p-8 pb-24">
            <div class="max-w-6xl mx-auto">
                <!-- Header Stats & Badge -->
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                    <div>
                        <h1 class="font-headline-lg text-headline-lg text-on-surface mb-1"><?php echo htmlspecialchars($_SESSION['full_name']); ?>'s Store</h1>
                        <div class="flex items-center gap-3">
                            <span id="verification-badge"
                                class="hidden bg-primary text-on-primary px-3 py-1 rounded-full text-label-sm font-bold flex items-center gap-1 border-[1.5px] border-primary">
                                <span class="material-symbols-outlined text-[16px]"
                                    style="font-variation-settings: 'FILL' 1;">verified</span>
                                Campus Verified
                            </span>
                            <span class="text-on-surface-variant text-label-sm"><?php echo htmlspecialchars($_SESSION['university_name']); ?></span>
                        </div>
                    </div>
                </div>
                <!-- Bento Stats Grid -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-10">
                    <div
                        class="col-span-2 md:col-span-2 lg:col-span-2 bg-surface-container-lowest p-6 rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] border-l-4 border-primary">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-tertiary-fixed rounded-lg w-fit">
                                <span class="material-symbols-outlined text-on-tertiary-fixed-variant">payments</span>
                            </div>
                            <button id="withdraw-btn" class="bg-secondary-container text-on-secondary-container px-4 py-2 rounded-lg font-label-sm font-bold hover:shadow-md transition-all active:scale-95">Request Withdrawal</button>
                        </div>
                        <p class="text-on-surface-variant font-label-sm md:font-label-md">Available Balance</p>
                        <h3 id="balance-amount" class="text-xl md:text-headline-lg font-headline-lg text-on-surface">...</h3>
                    </div>
                    
                    <div class="col-span-1 bg-surface-container-lowest p-4 md:p-6 rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.05)]">
                        <div class="p-2 bg-secondary-fixed rounded-lg w-fit mb-4">
                            <span
                                class="material-symbols-outlined text-on-secondary-fixed-variant">chat_bubble</span>
                        </div>
                        <p class="text-on-surface-variant font-label-sm md:font-label-md">Active Listings</p>
                        <h3 id="active-listings-count" class="text-xl md:text-headline-lg font-headline-lg text-on-surface">...</h3>
                    </div>
                    
                    <div class="col-span-1 bg-surface-container-lowest p-4 md:p-6 rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.05)]">
                       <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-primary-fixed rounded-lg">
                                <span class="material-symbols-outlined text-on-primary-fixed-variant">trending_up</span>
                            </div>
                            <span class="text-primary font-bold text-label-sm">+0% this week</span>
                        </div>
                        <p class="text-on-surface-variant font-label-sm tracking-wider">Total Earnings (Lifetime)</p>
                        <h3 id="total-earnings-amount" class="text-xl md:text-headline-lg font-headline-lg text-on-surface">...</h3>
                    </div>
                </div>
                <!-- Content Sections -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                    <!-- Active Sales Section -->
                    <div class="xl:col-span-2">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="font-headline-md text-headline-md text-on-surface">Active Products</h2>
                            <a href="my_products.php" class="text-primary font-label-md hover:underline">View All</a>
                        </div>
                        <div id="products-container" class="space-y-4">
                            <!-- Products will be loaded here via AJAX -->
                            <div class="animate-pulse flex gap-4 p-4 bg-surface-container-lowest rounded-xl">
                                <div class="w-20 h-20 bg-surface-container-high rounded-lg"></div>
                                <div class="flex-grow space-y-2">
                                    <div class="h-4 bg-surface-container-high rounded w-3/4"></div>
                                    <div class="h-3 bg-surface-container-high rounded w-1/2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Sold Items & Recent Activity -->
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="font-headline-md text-headline-md text-on-surface">Sold Items</h2>
                            <a href="sales.php" class="text-primary font-label-md hover:underline">View All</a>
                        </div>
                        <div id="sold-products-container" class="space-y-4">
                            <p class="text-on-surface-variant text-center p-4">No sales yet.</p>
                        </div>
                        <div class="mt-10 p-6 bg-secondary-container rounded-2xl">
                            <h3 class="font-bold text-on-secondary-container mb-2">Pro Seller Tip</h3>
                            <p class="text-label-md text-on-secondary-container opacity-90">Verified sellers who use
                                on-campus location markers for meetups sell 3x faster. Update your hostel location!</p>
                            <button
                                class="mt-4 bg-on-secondary-container text-surface px-4 py-2 rounded-lg text-label-md font-bold">Update
                                Location</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <?php include "../components/profile_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        async function fetchDashboardData() {
            try {
                const response = await fetch('../api/profile/get_dashboard_stats.php');
                const result = await response.json();
                
                if (result.success) {
                    // Update stats
                    document.getElementById('active-listings-count').textContent = result.stats.active_listings;
                    document.getElementById('balance-amount').textContent = '₦' + result.stats.balance;
                    document.getElementById('total-earnings-amount').textContent = '₦' + result.stats.total_earnings;
                    
                    // Store balance for withdrawal limit
                    window.currentBalance = parseFloat(result.stats.balance.replace(/,/g, ''));

                    // Update verification badge
                    if (result.is_verified) {
                        document.getElementById('verification-badge').classList.remove('hidden');
                    }

                    // Render active products
                    const container = document.getElementById('products-container');
                    container.innerHTML = '';
                    
                    if (result.products.length === 0) {
                        container.innerHTML = `
                            <div class="p-8 text-center bg-surface-container-lowest rounded-xl">
                                <p class="text-on-surface-variant">No active products yet. Start selling!</p>
                                <a href="product_upload.php" class="inline-block mt-4 text-primary font-bold hover:underline">Upload Product</a>
                            </div>
                        `;
                    } else {
                        result.products.forEach(product => {
                            container.innerHTML += `
                                <div class="bg-surface-container-lowest p-4 rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] flex gap-4 items-center">
                                    <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0">
                                        <img class="w-full h-full object-cover" src="${product.image_url && product.image_url.startsWith('http') ? product.image_url : '../' + (product.image_url || 'assets/placeholder.png')}" alt="${product.name}">
                                    </div>
                                    <div class="flex-grow">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-bold text-on-surface">${product.name}</h4>
                                                <div class="flex gap-2 mt-1">
                                                    <span class="bg-primary-fixed text-on-primary-fixed-variant text-[10px] px-2 py-0.5 rounded-full font-bold uppercase">${product.condition}</span>
                                                    ${product.is_negotiable == 1 ? '<span class="bg-surface-container-high text-on-surface-variant text-[10px] px-2 py-0.5 rounded-full font-bold uppercase">Negotiable</span>' : ''}
                                                </div>
                                            </div>
                                            <span class="text-primary font-bold">₦${Number(product.price).toLocaleString()}</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <a href="product_edit.php?id=${product.id}" class="p-2 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">edit</span></a>
                                        <button class="p-2 text-on-surface-variant hover:text-error transition-colors" onclick="deleteProduct(${product.id})"><span class="material-symbols-outlined">delete</span></button>
                                    </div>
                                </div>
                            `;
                        });
                    }

                    // Render sold products
                    const soldContainer = document.getElementById('sold-products-container');
                    soldContainer.innerHTML = '';
                    
                    if (result.sold_products.length === 0) {
                        soldContainer.innerHTML = '<p class="text-on-surface-variant text-center p-4">No sales yet.</p>';
                    } else {
                        result.sold_products.forEach(product => {
                            soldContainer.innerHTML += `
                                <div class="bg-surface-container-low p-4 rounded-xl border border-outline-variant/30 flex gap-4 items-center">
                                    <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container">
                                        <img class="w-full h-full object-cover grayscale" src="${product.image_url && product.image_url.startsWith('http') ? product.image_url : '../' + (product.image_url || 'assets/placeholder.png')}" alt="${product.name}">
                                    </div>
                                    <div class="flex-grow">
                                        <h4 class="font-bold text-on-surface text-sm line-clamp-1">${product.name}</h4>
                                        <p class="text-[10px] text-on-surface-variant uppercase font-bold">Sold for ₦${Number(product.price).toLocaleString()}</p>
                                    </div>
                                    <span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
                                </div>
                            `;
                        });
                    }
                }
            } catch (error) {
                console.error('Error fetching dashboard data:', error);
            }
        }

        async function deleteProduct(id) {
            const result = await Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#006b3f',
                cancelButtonColor: '#ba1a1a',
                confirmButtonText: 'Yes, delete it!'
            });

            if (result.isConfirmed) {
                try {
                    const formData = new FormData();
                    formData.append('product_id', id);

                    const response = await fetch('../api/profile/delete_product.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        Swal.fire('Deleted!', data.message, 'success');
                        fetchDashboardData(); // Refresh list
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'An unexpected error occurred.', 'error');
                }
            }
        }

        // Handle Withdrawal
        document.getElementById('withdraw-btn').addEventListener('click', async () => {
            const { value: amount } = await Swal.fire({
                title: 'Request Withdrawal',
                input: 'number',
                inputLabel: 'Amount to withdraw (₦)',
                inputPlaceholder: 'Enter amount...',
                inputValue: window.currentBalance || 0,
                showCancelButton: true,
                confirmButtonColor: '#006b3f',
                cancelButtonColor: '#ba1a1a',
                inputValidator: (value) => {
                    if (!value || value <= 0) {
                        return 'Please enter a valid amount!';
                    }
                    if (value > (window.currentBalance || 0)) {
                        return 'Insufficient balance!';
                    }
                }
            });

            if (amount) {
                try {
                    const formData = new FormData();
                    formData.append('amount', amount);

                    const response = await fetch('../api/profile/request_withdrawal.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Requested!',
                            text: result.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        fetchDashboardData();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'An unexpected error occurred.', 'error');
                }
            }
        });

        document.addEventListener('DOMContentLoaded', fetchDashboardData);
    </script>
</body>

</html>
