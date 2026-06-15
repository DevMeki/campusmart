<?php include 'session_check.php'; ?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>My Products | CampusMarket Vendor Portal</title>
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
    </style>
</head>

<body class="bg-surface text-on-surface">
    <?php include "../components/profile_header.php"; ?>
    <div class="flex pt-16 min-h-screen">
        <?php include "../components/profile_nav.php"; ?>
        <main class="lg:ml-64 pb-20 px-4 md:px-gutter max-w-7xl mx-auto min-h-screen">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4 mt-8">
                <div>
                    <h1 class="text-headline-lg font-headline-lg text-on-surface">My Products</h1>
                    <p id="product-count-text" class="text-on-surface-variant font-body-md">Loading your inventory...</p>
                </div>
                <a href="product_upload.php"
                    class="bg-secondary-container text-on-secondary-container px-6 py-3 rounded-xl font-headline-md flex items-center justify-center gap-2 shadow-sm hover:shadow-md transition-all active:scale-95">
                    <span class="material-symbols-outlined">add_circle</span>
                    List New Item
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2 mb-8 border-b border-outline-variant" id="filter-tabs">
                <button data-status="all" class="filter-btn px-6 py-3 text-primary font-bold border-b-2 border-primary transition-all">All</button>
                <button data-status="Active" class="filter-btn px-6 py-3 text-on-surface-variant font-label-md hover:text-primary transition-colors">Active</button>
                <button data-status="Sold" class="filter-btn px-6 py-3 text-on-surface-variant font-label-md hover:text-primary transition-colors">Sold</button>
            </div>

            <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-surface-container-low border-b border-outline-variant">
                            <tr>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Product</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Price</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Status</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="products-table-body" class="divide-y divide-outline-variant">
                            <!-- Rows will be loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <?php include "../components/profile_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let currentStatus = 'all';

        async function fetchProducts() {
            try {
                const response = await fetch(`../api/profile/get_my_products.php?status=${currentStatus}`);
                const result = await response.json();
                
                if (result.success) {
                    document.getElementById('product-count-text').textContent = `Showing ${result.total} total listings in your inventory.`;
                    
                    const tbody = document.getElementById('products-table-body');
                    tbody.innerHTML = '';
                    
                    if (result.products.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="4" class="px-6 py-12 text-center text-on-surface-variant">No products found.</td></tr>';
                        return;
                    }

                    result.products.forEach(product => {
                        const statusClass = product.status === 'Available' ? 'bg-primary-container text-on-primary-container' : 'bg-surface-container-highest text-on-surface-variant';
                        const statusText = product.status === 'Available' ? 'Active' : product.status;

                        tbody.innerHTML += `
                            <tr class="hover:bg-surface-container-high transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container-high">
                                            <img src="${product.image_url && product.image_url.startsWith('http') ? product.image_url : '../' + (product.image_url || 'assets/placeholder.png')}" class="w-full h-full object-cover" alt="${product.name}">
                                        </div>
                                        <div>
                                            <h4 class="font-label-md text-on-surface">${product.name}</h4>
                                            <p class="text-label-sm text-on-surface-variant">${product.category_name} • ${new Date(product.created_at).toLocaleDateString()}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-bold text-primary">₦${Number(product.price).toLocaleString()}</td>
                                <td class="px-6 py-4">
                                    <span class="${statusClass} px-3 py-1 rounded-full text-label-sm font-semibold">${statusText}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        ${product.status === 'Available' ? `
                                            <button class="flex items-center gap-1 px-3 py-1 bg-primary text-white rounded-lg text-label-sm hover:bg-primary-container transition-all" onclick="markAsSold(${product.id})">
                                                <span class="material-symbols-outlined text-sm">check_circle</span> Sold
                                            </button>
                                        ` : ''}
                                        <a href="product_edit.php?id=${product.id}" class="p-2 text-on-surface-variant hover:text-secondary"><span class="material-symbols-outlined">edit</span></a>
                                        <button class="p-2 text-on-surface-variant hover:text-error" onclick="deleteProduct(${product.id})"><span class="material-symbols-outlined">delete</span></button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                }
            } catch (error) {
                console.error('Error fetching products:', error);
            }
        }

        async function markAsSold(id) {
            const result = await Swal.fire({
                title: 'Mark as Sold?',
                text: "This will move the item to Sold and update your balance.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#006b3f',
                cancelButtonColor: '#6e7a70',
                confirmButtonText: 'Yes, mark as sold'
            });

            if (result.isConfirmed) {
                try {
                    const formData = new FormData();
                    formData.append('product_id', id);

                    const response = await fetch('../api/profile/mark_product_sold.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sold!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        fetchProducts();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'An unexpected error occurred.', 'error');
                }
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
                        fetchProducts();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'An unexpected error occurred.', 'error');
                }
            }
        }

        // Handle Filter Tabs
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => {
                    b.classList.remove('text-primary', 'font-bold', 'border-b-2', 'border-primary');
                    b.classList.add('text-on-surface-variant', 'font-label-md');
                });
                btn.classList.remove('text-on-surface-variant', 'font-label-md');
                btn.classList.add('text-primary', 'font-bold', 'border-b-2', 'border-primary');
                currentStatus = btn.dataset.status;
                fetchProducts();
            });
        });

        document.addEventListener('DOMContentLoaded', fetchProducts);
    </script>
</body>
</html>
