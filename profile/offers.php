<?php
require_once 'session_check.php';
require_once '../config.php';

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Offers - CampusMarket</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php include "../theme.php"?>
</head>
<body class="bg-background text-on-background font-body-md antialiased">
    <?php include "../components/profile_header.php"; ?>
    
    <div class="flex">
        <?php include "../components/profile_nav.php"; ?>
        
        <main class="flex-1 lg:ml-64 pt-20 pb-12 px-4 md:px-8">
            <div class="max-w-5xl mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h1 class="font-headline-lg text-headline-lg text-primary">Negotiations & Offers</h1>
                        <p class="text-on-surface-variant">Manage your product offers and deals</p>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="flex border-b border-outline-variant mb-6">
                    <button onclick="switchTab('received')" id="tab-received" class="px-6 py-3 font-label-md border-b-2 border-primary text-primary transition-all">Received Offers</button>
                    <button onclick="switchTab('sent')" id="tab-sent" class="px-6 py-3 font-label-md border-b-2 border-transparent text-on-surface-variant hover:text-primary transition-all">Sent Offers</button>
                </div>

                <!-- Offers List -->
                <div id="offers-container" class="space-y-4">
                    <!-- Offers will be loaded here via JS -->
                    <div class="flex justify-center py-12">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include "../components/profile_footer.php"; ?>

    <script>
        let currentTab = 'received';

        async function loadOffers() {
            const container = document.getElementById('offers-container');
            container.innerHTML = '<div class="flex justify-center py-12"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div></div>';

            try {
                const response = await fetch(`../api/offers/get_offers.php?type=${currentTab}`);
                const data = await response.json();

                if (data.success) {
                    if (data.offers.length === 0) {
                        container.innerHTML = `
                            <div class="text-center py-16 bg-surface-container-low rounded-2xl border-2 border-dashed border-outline-variant">
                                <span class="material-symbols-outlined text-6xl text-outline-variant mb-4">local_offer</span>
                                <h3 class="font-headline-md text-on-surface">No offers found</h3>
                                <p class="text-on-surface-variant">You haven't ${currentTab === 'received' ? 'received any offers yet' : 'made any offers yet'}.</p>
                            </div>
                        `;
                        return;
                    }

                    container.innerHTML = data.offers.map(offer => `
                        <div class="bg-surface-container-lowest p-6 rounded-2xl premium-shadow border border-outline-variant flex flex-col md:flex-row gap-6 items-center">
                            <div class="w-24 h-24 rounded-xl overflow-hidden bg-surface-container flex-shrink-0">
                                <img src="../${offer.image_url || 'assets/placeholder.png'}" onerror="this.src='../assets/placeholder.png'" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 text-center md:text-left">
                                <h3 class="font-headline-md text-[18px] text-on-surface">${offer.product_name}</h3>
                                <div class="flex flex-wrap justify-center md:justify-start gap-4 mt-2">
                                    <div class="text-on-surface-variant text-label-sm">
                                        <span class="font-bold text-primary">₦${parseFloat(offer.offer_price).toLocaleString()}</span> 
                                        <span class="text-[10px] uppercase ml-1">Offered by ${currentTab === 'received' ? offer.buyer_name : 'You'}</span>
                                    </div>
                                    <div class="text-on-surface-variant text-label-sm">
                                        Status: <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${getStatusClass(offer.status)}">${offer.status}</span>
                                    </div>
                                </div>
                                <p class="text-[10px] text-outline mt-2 italic">Submitted ${new Date(offer.created_at).toLocaleDateString()}</p>
                            </div>
                            <div class="flex gap-2">
                                ${getActionButtons(offer)}
                            </div>
                        </div>
                    `).join('');
                } else {
                    container.innerHTML = `<p class="text-error text-center py-8">${data.message}</p>`;
                }
            } catch (error) {
                container.innerHTML = `<p class="text-error text-center py-8">Failed to load offers.</p>`;
            }
        }

        function getStatusClass(status) {
            switch(status) {
                case 'Pending': return 'bg-amber-100 text-amber-700';
                case 'Accepted': return 'bg-green-100 text-green-700';
                case 'Rejected': return 'bg-red-100 text-red-700';
                case 'Completed': return 'bg-blue-100 text-blue-700';
                default: return 'bg-gray-100 text-gray-700';
            }
        }

        function getActionButtons(offer) {
            if (currentTab === 'received') {
                if (offer.status === 'Pending') {
                    return `
                        <button onclick="updateOffer(${offer.id}, 'accept')" class="px-4 py-2 bg-primary text-on-primary rounded-lg font-label-md hover:brightness-110 transition-all">Accept</button>
                        <button onclick="updateOffer(${offer.id}, 'reject')" class="px-4 py-2 border border-error text-error rounded-lg font-label-md hover:bg-error-container/20 transition-all">Reject</button>
                    `;
                }
            } else {
                if (offer.status === 'Accepted') {
                    return `
                        <button onclick="updateOffer(${offer.id}, 'complete')" class="px-4 py-2 bg-secondary-container text-on-secondary-container rounded-lg font-label-md hover:brightness-110 transition-all flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">shopping_cart</span> Buy Now
                        </button>
                    `;
                }
            }
            return `<span class="text-on-surface-variant text-label-sm italic">No actions available</span>`;
        }

        async function updateOffer(offerId, action) {
            const confirmText = action === 'accept' ? 'Accept this offer?' : 
                              action === 'reject' ? 'Reject this offer?' : 
                              'Proceed with purchase at the offered price?';
            
            const result = await Swal.fire({
                title: 'Confirm Action',
                text: confirmText,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#006b3f',
                cancelButtonColor: '#6e7a70'
            });

            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('offer_id', offerId);
                formData.append('action', action);

                try {
                    const response = await fetch('../api/offers/update_offer_status.php', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();

                    if (data.success) {
                        Swal.fire('Success', data.message, 'success');
                        loadOffers();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'An unexpected error occurred.', 'error');
                }
            }
        }

        function switchTab(tab) {
            currentTab = tab;
            document.getElementById('tab-received').classList.toggle('border-primary', tab === 'received');
            document.getElementById('tab-received').classList.toggle('text-primary', tab === 'received');
            document.getElementById('tab-received').classList.toggle('border-transparent', tab !== 'received');
            document.getElementById('tab-received').classList.toggle('text-on-surface-variant', tab !== 'received');
            
            document.getElementById('tab-sent').classList.toggle('border-primary', tab === 'sent');
            document.getElementById('tab-sent').classList.toggle('text-primary', tab === 'sent');
            document.getElementById('tab-sent').classList.toggle('border-transparent', tab !== 'sent');
            document.getElementById('tab-sent').classList.toggle('text-on-surface-variant', tab !== 'sent');
            
            loadOffers();
        }

        // Initial load
        loadOffers();
    </script>
</body>
</html>
