<?php include 'session_check.php'; ?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Sales History | CampusMarket Vendor Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <?php include "../theme.php"?>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="bg-surface text-on-surface">
    <?php include "../components/profile_header.php"; ?>
    <div class="flex pt-16 min-h-screen">
        <?php include "../components/profile_nav.php"; ?>
        <main class="lg:ml-64 pb-20 px-4 md:px-gutter max-w-7xl mx-auto min-h-screen w-full">
            <div class="mt-8 mb-8">
                <h1 class="text-headline-lg font-headline-lg text-on-surface">Sales History</h1>
                <p class="text-on-surface-variant font-body-md">Track your earnings and completed transactions.</p>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="p-6 rounded-2xl bg-primary-container text-on-primary-container shadow-sm border border-primary/10">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined p-2 bg-white/20 rounded-lg">payments</span>
                    </div>
                    <div class="text-label-md opacity-80 mb-1">Total Revenue</div>
                    <div class="text-headline-lg font-bold" id="total-revenue">₦0</div>
                </div>
                <div class="p-6 rounded-2xl bg-secondary-container text-on-secondary-container shadow-sm border border-secondary/10">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined p-2 bg-white/20 rounded-lg">shopping_bag</span>
                    </div>
                    <div class="text-label-md opacity-80 mb-1">Items Sold</div>
                    <div class="text-headline-lg font-bold" id="total-sold">0</div>
                </div>
                <div class="p-6 rounded-2xl bg-surface-container-high text-on-surface shadow-sm border border-outline-variant/30">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined p-2 bg-white/10 rounded-lg">trending_up</span>
                    </div>
                    <div class="text-label-md opacity-80 mb-1">Avg. Sale Price</div>
                    <div class="text-headline-lg font-bold" id="avg-price">₦0</div>
                </div>
            </div>

            <!-- Sales Table -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-outline-variant/50">
                <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                    <h3 class="font-headline-md">Completed Transactions</h3>
                    <button class="flex items-center gap-2 text-primary font-bold hover:underline" onclick="fetchSales()">
                        <span class="material-symbols-outlined text-[20px]">refresh</span>
                        Refresh
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-surface-container-low">
                            <tr>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Product</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Category</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Date Sold</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-right">Revenue</th>
                            </tr>
                        </thead>
                        <tbody id="sales-table-body" class="divide-y divide-outline-variant">
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-on-surface-variant">
                                    <div class="flex flex-col items-center gap-2">
                                        <div class="w-10 h-10 border-4 border-primary border-t-transparent rounded-full animate-spin"></div>
                                        <p>Loading sales history...</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <?php include "../components/profile_footer.php"; ?>
    <script>
        async function fetchSales() {
            try {
                const response = await fetch('../api/profile/get_sales_history.php');
                const result = await response.json();
                
                if (result.success) {
                    // Update Stats
                    document.getElementById('total-revenue').textContent = `₦${Number(result.total_revenue).toLocaleString()}`;
                    document.getElementById('total-sold').textContent = result.total_count;
                    
                    const avg = result.total_count > 0 ? (result.total_revenue / result.total_count) : 0;
                    document.getElementById('avg-price').textContent = `₦${Number(avg).toLocaleString()}`;
                    
                    // Update Table
                    const tbody = document.getElementById('sales-table-body');
                    tbody.innerHTML = '';
                    
                    if (result.sales.length === 0) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="4" class="px-6 py-20 text-center text-on-surface-variant">
                                    <span class="material-symbols-outlined text-6xl mb-4 opacity-20">payments</span>
                                    <p class="text-body-lg">No sales history yet.</p>
                                    <p class="text-label-md">Items you mark as "Sold" will appear here.</p>
                                </td>
                            </tr>
                        `;
                        return;
                    }

                    result.sales.forEach(sale => {
                        tbody.innerHTML += `
                            <tr class="hover:bg-surface-container-high/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container">
                                            <img src="${sale.image_url && sale.image_url.startsWith('http') ? sale.image_url : '../' + (sale.image_url || 'assets/placeholder.png')}" 
                                                 class="w-full h-full object-cover" alt="${sale.name}">
                                        </div>
                                        <h4 class="font-label-md text-on-surface">${sale.name}</h4>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-on-surface-variant font-label-md">${sale.category_name}</td>
                                <td class="px-6 py-4 text-on-surface-variant font-label-md">${new Date(sale.created_at).toLocaleDateString(undefined, {year: 'numeric', month: 'short', day: 'numeric'})}</td>
                                <td class="px-6 py-4 text-right font-bold text-primary">₦${Number(sale.price).toLocaleString()}</td>
                            </tr>
                        `;
                    });
                }
            } catch (error) {
                console.error('Error fetching sales:', error);
            }
        }

        document.addEventListener('DOMContentLoaded', fetchSales);
    </script>
</body>
</html>
