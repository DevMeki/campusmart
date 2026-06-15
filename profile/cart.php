<?php include 'session_check.php'; ?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>CampusMarket | Your Cart</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&amp;family=Inter:wght@400;500;600&amp;display=swap"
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

<body class="bg-background text-on-background font-body-md">
    <?php include "../components/profile_header.php"; ?>
    <div class="flex pt-16 min-h-screen">
        <?php include "../components/profile_nav.php"; ?>
        
        <main class="pt-24 pb-20 px-gutter lg:ml-64 max-w-container-max mx-auto w-full">
            <h1 class="font-headline-lg text-headline-lg mb-8" id="cart-title">Your Cart</h1>
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Cart Items List -->
                <div class="lg:col-span-8 flex flex-col gap-6" id="cart-items-container">
                    <!-- Loaded via AJAX -->
                    <div class="p-8 text-center bg-surface-container-lowest rounded-xl">Loading your cart...</div>
                </div>

                <!-- Order Summary Sidebar -->
                <div class="lg:col-span-4">
                    <div class="bg-surface-container-low rounded-xl p-8 sticky top-24 shadow-sm">
                        <h2 class="font-headline-md text-headline-md mb-6">Order Summary</h2>
                        <div class="flex flex-col gap-4 mb-6 border-b border-outline-variant pb-6">
                            <div class="flex justify-between text-body-md text-on-surface-variant">
                                <span>Subtotal</span>
                                <span id="cart-subtotal">₦0</span>
                            </div>
                            <div class="flex justify-between text-body-md text-on-surface-variant">
                                <div class="flex items-center gap-1">
                                    <span>Service Fee</span>
                                    <span class="material-symbols-outlined text-[16px] cursor-help">info</span>
                                </div>
                                <span id="cart-service-fee">₦500</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-8">
                            <span class="font-headline-md text-body-lg">Total</span>
                            <span class="font-headline-md text-headline-md text-primary" id="cart-total">₦0</span>
                        </div>
                        <button id="checkout-btn" onclick="checkout()"
                            class="w-full bg-secondary-container text-on-secondary-container font-headline-md py-4 rounded-xl shadow-md hover:scale-[1.02] active:scale-[0.98] transition-transform mb-4">
                            Proceed to Checkout
                        </button>
                        <div class="flex items-center gap-2 justify-center text-on-surface-variant font-label-sm">
                            <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">lock</span>
                            Secure Campus Transaction
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <?php include "../components/profile_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        async function fetchCart() {
            try {
                const response = await fetch('../api/cart/get_cart.php');
                const result = await response.json();
                
                if (result.success) {
                    const container = document.getElementById('cart-items-container');
                    container.innerHTML = '';
                    
                    document.getElementById('cart-title').textContent = `Your Cart (${result.items.length} items)`;
                    
                    let subtotal = 0;
                    
                    if (result.items.length === 0) {
                        container.innerHTML = `
                            <div class="p-12 text-center bg-surface-container-lowest rounded-xl shadow-sm">
                                <span class="material-symbols-outlined text-[64px] text-on-surface-variant mb-4">shopping_cart_off</span>
                                <p class="text-on-surface-variant">Your cart is empty.</p>
                                <a href="../marketplace.php" class="inline-block mt-4 text-primary font-bold hover:underline">Browse Products</a>
                            </div>
                        `;
                    } else {
                        result.items.forEach(item => {
                            subtotal += parseFloat(item.price);
                            container.innerHTML += `
                                <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm flex gap-6">
                                    <div class="w-32 h-32 rounded-lg overflow-hidden flex-shrink-0">
                                        <img class="w-full h-full object-cover" src="../${item.image_url || 'assets/placeholder.png'}" alt="${item.name}" />
                                    </div>
                                    <div class="flex-grow flex flex-col justify-between">
                                        <div>
                                            <div class="flex justify-between items-start">
                                                <h3 class="font-bold text-on-surface">${item.name}</h3>
                                                <span class="font-bold text-primary">₦${Number(item.price).toLocaleString()}</span>
                                            </div>
                                            <p class="text-label-sm text-on-surface-variant mt-1">Seller: ${item.seller_name}</p>
                                        </div>
                                        <div class="flex gap-4 mt-4">
                                            <button onclick="removeItem(${item.cart_id})" class="flex items-center gap-1 text-on-surface-variant hover:text-error transition-colors font-label-md">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    }
                    
                    const serviceFee = result.items.length > 0 ? 500 : 0;
                    document.getElementById('cart-subtotal').textContent = `₦${subtotal.toLocaleString()}`;
                    document.getElementById('cart-service-fee').textContent = `₦${serviceFee.toLocaleString()}`;
                    document.getElementById('cart-total').textContent = `₦${(subtotal + serviceFee).toLocaleString()}`;
                }
            } catch (error) {
                console.error('Error fetching cart:', error);
            }
        }

        async function removeItem(id) {
            try {
                const formData = new FormData();
                formData.append('cart_id', id);
                
                const response = await fetch('../api/cart/remove_from_cart.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    fetchCart();
                }
            } catch (error) {
                console.error('Error removing item:', error);
            }
        }

        async function checkout() {
            const result = await Swal.fire({
                title: 'Confirm Purchase',
                text: "Do you want to proceed with the checkout? This will simulate a purchase for all items in your cart.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#006b3f',
                cancelButtonColor: '#6e7a70',
                confirmButtonText: 'Yes, Buy Everything'
            });

            if (result.isConfirmed) {
                const btn = document.getElementById('checkout-btn');
                btn.disabled = true;
                btn.textContent = 'Processing...';

                try {
                    const response = await fetch('../api/cart/checkout.php', {
                        method: 'POST'
                    });
                    const data = await response.json();

                    if (data.success) {
                        await Swal.fire({
                            icon: 'success',
                            title: 'Order Placed!',
                            text: data.message,
                            timer: 3000,
                            showConfirmButton: false
                        });
                        fetchCart();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'An unexpected error occurred.', 'error');
                } finally {
                    btn.disabled = false;
                    btn.textContent = 'Proceed to Checkout';
                }
            }
        }

        document.addEventListener('DOMContentLoaded', fetchCart);
    </script>
</body>
</html>
