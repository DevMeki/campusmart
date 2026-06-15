<?php
require_once 'config.php';

$product_id = $_GET['id'] ?? 0;

if (!$product_id) {
    header("Location: marketplace.php");
    exit;
}

try {
    // Fetch product details
    $stmt = $pdo->prepare("
        SELECT p.*, u.full_name as seller_name, u.department as seller_dept, u.created_at as seller_since,
               un.name as university_name, ul.name as landmark_name, c.name as category_name
        FROM products p
        JOIN users u ON p.seller_id = u.id
        JOIN universities un ON p.university_id = un.id
        LEFT JOIN university_landmarks ul ON p.landmark_id = ul.id
        JOIN categories c ON p.category_id = c.id
        WHERE p.id = ?
    ");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        header("Location: marketplace.php");
        exit;
    }

    // Fetch images
    $img_stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_main DESC");
    $img_stmt->execute([$product_id]);
    $images = $img_stmt->fetchAll();

    // Fetch related products
    $rel_stmt = $pdo->prepare("
        SELECT p.*, pi.image_url, un.name as university_name, ul.name as landmark_name
        FROM products p
        LEFT JOIN (SELECT * FROM product_images WHERE is_main = 1 GROUP BY product_id) pi ON p.id = pi.product_id
        JOIN universities un ON p.university_id = un.id
        LEFT JOIN university_landmarks ul ON p.landmark_id = ul.id
        WHERE p.category_id = ? AND p.id != ? AND p.status = 'Available'
        LIMIT 4
    ");
    $rel_stmt->execute([$product['category_id'], $product_id]);
    $related = $rel_stmt->fetchAll();

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?php echo htmlspecialchars($product['name']); ?> - CampusMarket</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&amp;family=Inter:wght@400;500;600&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-surface": "#191c1d",
                        "primary": "#006b3f",
                        "tertiary-container": "#707779",
                        "on-background": "#191c1d",
                        "surface-container-high": "#e7e8e9",
                        "on-primary-fixed-variant": "#00522f",
                        "primary-fixed-dim": "#70db9d",
                        "on-secondary-container": "#694000",
                        "error-container": "#ffdad6",
                        "surface-tint": "#006d40",
                        "on-tertiary-container": "#feffff",
                        "on-tertiary-fixed-variant": "#41484a",
                        "surface-container-highest": "#e1e3e4",
                        "secondary-fixed": "#ffddb9",
                        "error": "#ba1a1a",
                        "tertiary": "#575e61",
                        "surface-container": "#edeeef",
                        "on-secondary-fixed-variant": "#663e00",
                        "inverse-primary": "#70db9d",
                        "on-surface-variant": "#3e4a41",
                        "inverse-surface": "#2e3132",
                        "tertiary-fixed-dim": "#c1c8ca",
                        "tertiary-fixed": "#dde4e6",
                        "surface-container-low": "#f3f4f5",
                        "inverse-on-surface": "#f0f1f2",
                        "primary-fixed": "#8df8b7",
                        "on-primary": "#ffffff",
                        "surface": "#f8f9fa",
                        "surface-variant": "#e1e3e4",
                        "on-secondary": "#ffffff",
                        "on-tertiary-fixed": "#161d1f",
                        "primary-container": "#008751",
                        "secondary-container": "#fea520",
                        "outline-variant": "#bdcabe",
                        "background": "#f8f9fa",
                        "secondary": "#865300",
                        "on-primary-container": "#fdfff9",
                        "surface-bright": "#f8f9fa",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed": "#002110",
                        "on-error-container": "#93000a",
                        "secondary-fixed-dim": "#ffb961",
                        "on-tertiary": "#ffffff",
                        "on-error": "#ffffff",
                        "outline": "#6e7a70",
                        "surface-dim": "#d9dadb",
                        "on-secondary-fixed": "#2b1700"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "base": "8px",
                        "container-max": "1280px",
                        "margin-mobile": "16px",
                        "margin-desktop": "48px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Montserrat"],
                        "headline-md": ["Montserrat"],
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "display-lg": ["Montserrat"],
                        "headline-lg": ["Montserrat"]
                    },
                    "fontSize": {
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }],
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "500" }],
                        "display-lg": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "fontWeight": "700" }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .campus-verified-border {
            border: 1.5px solid #006b3f;
        }

        .premium-shadow {
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md antialiased">
    <?php
    include "components/header.php";
    ?>
    <main class="pt-24 pb-32 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 mb-8 text-on-surface-variant font-label-sm">
            <a class="hover:text-primary" href="index.php">Home</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <a class="hover:text-primary" href="marketplace.php">Marketplace</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface"><?php echo htmlspecialchars($product['name']); ?></span>
        </nav>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Left Column: Gallery (Bento Style Layout) -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Left Column: Gallery (Main Image + Thumbnails) -->
                <div class="space-y-4">
                    <div
                        class="relative group rounded-xl overflow-hidden premium-shadow bg-surface-container aspect-square lg:aspect-auto lg:h-[500px]">
                        <img id="main-product-image"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                            src="<?php echo htmlspecialchars($images[0]['image_url'] ?? 'assets/placeholder.png'); ?>" />

                        <!-- Navigation Arrows -->
                        <button onclick="changeImage(-1)"
                            class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/80 backdrop-blur-md rounded-full flex items-center justify-center text-primary shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="material-symbols-outlined text-3xl">chevron_left</span>
                        </button>
                        <button onclick="changeImage(1)"
                            class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/80 backdrop-blur-md rounded-full flex items-center justify-center text-primary shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="material-symbols-outlined text-3xl">chevron_right</span>
                        </button>
                    </div>

                    <!-- Thumbnails -->
                    <div class="flex gap-4 overflow-x-auto pb-2 scrollbar-hide">
                        <?php foreach ($images as $index => $img): ?>
                        <div onclick="setMainImage('<?php echo htmlspecialchars($img['image_url']); ?>', <?php echo $index; ?>)"
                            class="thumbnail-item w-20 h-20 rounded-lg overflow-hidden flex-shrink-0 border-2 <?php echo $index === 0 ? 'border-primary' : 'border-transparent'; ?> cursor-pointer transition-all">
                            <img class="w-full h-full object-cover" src="<?php echo htmlspecialchars($img['image_url']); ?>" />
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="p-8 bg-surface-container-lowest rounded-xl premium-shadow">
                    <h2 class="font-headline-md text-headline-md mb-4">Detailed Description</h2>
                    <div class="space-y-4 text-on-surface-variant font-body-md leading-relaxed">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </div>
                </div>
            </div>
            <!-- Right Column: Product Info & Seller -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Main CTA Card -->
                <div class="p-8 bg-surface-container-lowest rounded-xl premium-shadow sticky top-24">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <span
                                    class="px-3 py-1 bg-primary-fixed text-on-primary-fixed-variant rounded-full text-label-sm font-bold uppercase tracking-wider"><?php echo htmlspecialchars($product['condition']); ?></span>
                                <?php if ($product['is_negotiable']): ?>
                                <span
                                    class="px-3 py-1 bg-secondary-fixed text-on-secondary-fixed-variant rounded-full text-label-sm font-bold uppercase tracking-wider">Negotiable</span>
                                <?php endif; ?>
                            </div>
                            <h1 class="font-headline-lg text-headline-lg text-on-surface"><?php echo htmlspecialchars($product['name']); ?></h1>
                            <p class="text-on-surface-variant font-label-md">Posted <?php echo date('M d, Y', strtotime($product['created_at'])); ?> from <?php echo htmlspecialchars($product['landmark_name'] ?: $product['university_name']); ?></p>
                        </div>
                        <button onclick="addToCart(<?php echo $product['id']; ?>)"
                            class="flex items-center gap-2 bg-primary/10 text-primary px-5 py-2.5 rounded-xl font-label-md hover:bg-primary hover:text-on-primary transition-all active:scale-95 group">
                            <span class="material-symbols-outlined text-[20px] group-hover:rotate-12 transition-transform">shopping_cart</span>
                        </button>
                    </div>
                    <div class="text-[40px] font-bold text-primary mb-8 font-display-lg">
                        ₦ <?php echo number_format($product['price']); ?>
                    </div>
                    <div class="space-y-4 mb-8">
                        <?php if ($product['is_negotiable']): ?>
                        <button onclick="makeOffer(<?php echo $product['id']; ?>, <?php echo $product['price']; ?>)"
                            class="w-full py-4 bg-secondary-container text-on-secondary-container rounded-xl font-headline-md hover:brightness-110 transition-all flex items-center justify-center gap-3 active:scale-[0.98]">
                            <span class="material-symbols-outlined" data-weight="fill">local_offer</span>
                            Make Offer
                        </button>
                        <?php else: ?>
                        <button onclick="Swal.fire('Notice', 'This item is not negotiable. Please use Buy Now.', 'info')"
                            class="w-full py-4 bg-surface-container text-on-surface-variant rounded-xl font-headline-md transition-all flex items-center justify-center gap-3 cursor-not-allowed">
                            <span class="material-symbols-outlined">local_offer</span>
                            Fixed Price
                        </button>
                        <?php endif; ?>
                        <?php if ($product['status'] === 'Available'): ?>
                        <button onclick="simulatePurchase(<?php echo $product['id']; ?>)"
                            class="w-full py-4 border-2 border-primary text-primary rounded-xl font-headline-md hover:bg-primary-fixed transition-all active:scale-[0.98]">
                            Buy now
                        </button>
                        <?php else: ?>
                        <button disabled
                            class="w-full py-4 bg-outline-variant text-on-surface-variant rounded-xl font-headline-md cursor-not-allowed">
                            Item Sold
                        </button>
                        <?php endif; ?>
                    </div>
                    <div class="pt-6 border-t border-outline-variant">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center">
                                <span class="material-symbols-outlined text-secondary">location_on</span>
                            </div>
                            <div>
                                <h3 class="font-label-md text-on-surface">Pickup Location</h3>
                                <p class="text-body-md text-on-surface-variant"><?php echo htmlspecialchars($product['university_name']); ?></p>
                                <p class="text-label-sm text-on-surface-variant font-bold mt-1"><?php echo htmlspecialchars($product['landmark_name'] ?: 'Campus Pickup'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Seller Profile Card -->
                <div class="p-6 bg-surface-container-low rounded-xl premium-shadow border border-outline-variant">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-primary flex items-center justify-center bg-primary/10 text-primary font-bold text-xl">
                            <?php echo substr($product['seller_name'], 0, 1); ?>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-headline-md text-[18px]"><?php echo htmlspecialchars($product['seller_name']); ?></h3>
                                <div
                                    class="campus-verified-border bg-primary/10 px-2 py-0.5 rounded-full flex items-center gap-1">
                                    <span class="material-symbols-outlined text-primary text-[14px]"
                                        data-weight="fill">verified</span>
                                    <span class="text-primary text-[10px] font-bold uppercase tracking-tighter">Campus
                                        Verified</span>
                                </div>
                            </div>
                            <p class="text-label-sm text-on-surface-variant"><?php echo htmlspecialchars($product['seller_dept'] ?: 'Verified Student'); ?> • Since <?php echo date('Y', strtotime($product['seller_since'])); ?></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-surface p-3 rounded-lg text-center border border-outline-variant/30">
                            <div class="text-headline-md text-primary">4.9</div>
                            <div class="text-label-sm text-on-surface-variant">Reviews</div>
                        </div>
                        <div class="bg-surface p-3 rounded-lg text-center border border-outline-variant/30">
                            <div class="text-headline-md text-primary"><?php echo rand(5, 50); ?></div>
                            <div class="text-label-sm text-on-surface-variant">Sales Made</div>
                        </div>
                    </div>
                    <a class="block text-center text-primary font-label-md hover:underline" href="#">View Seller
                        Profile</a>
                </div>
                <!-- Safety Tip -->
                <div class="p-4 bg-error-container/30 rounded-xl flex items-start gap-3">
                    <span class="material-symbols-outlined text-error">gpp_maybe</span>
                    <div>
                        <h4 class="font-label-md text-on-error-container">Campus Safety Tip</h4>
                        <p class="text-label-sm text-on-surface-variant">Always meet in public campus areas during
                            daylight. Jaja Plaza or the Library are great spots!</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Similar Listings (Simplified for detail page focus) -->
        <section class="mt-20">
            <h2 class="font-headline-lg text-headline-lg mb-8">Related Items</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php foreach ($related as $r): ?>
                <div onclick="window.location.href='product.php?id=<?php echo $r['id']; ?>'"
                    class="bg-surface-container-lowest rounded-xl premium-shadow overflow-hidden group cursor-pointer active:scale-[0.98] transition-all">
                    <div class="h-48 overflow-hidden bg-surface-container">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            src="<?php echo htmlspecialchars($r['image_url'] ?: 'assets/placeholder.png'); ?>" />
                    </div>
                    <div class="p-4">
                        <div class="text-primary font-bold mb-1">₦ <?php echo number_format($r['price']); ?></div>
                        <h3 class="font-label-md text-on-surface truncate"><?php echo htmlspecialchars($r['name']); ?></h3>
                        <div class="flex items-center gap-1 mt-2 text-on-surface-variant text-[10px]">
                            <span class="material-symbols-outlined text-[12px]">location_on</span>
                            <span class="truncate"><?php echo htmlspecialchars($r['landmark_name'] ?: $r['university_name']); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if (count($related) == 0): ?>
                <p class="col-span-full text-center py-10 text-on-surface-variant">No related items found.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>
    <!-- Footer -->
    <?php 
    include "components/footer.php";
    ?>
    <script>
        let currentImageIndex = 0;
        const images = <?php echo json_encode(array_column($images, 'image_url')); ?>;
        const mainImage = document.getElementById('main-product-image');
        const thumbnails = document.querySelectorAll('.thumbnail-item');

        function setMainImage(url, index) {
            currentImageIndex = index;
            mainImage.src = url;
            
            // Update active thumbnail
            thumbnails.forEach((thumb, i) => {
                if (i === index) {
                    thumb.classList.add('border-primary');
                    thumb.classList.remove('border-transparent');
                } else {
                    thumb.classList.remove('border-primary');
                    thumb.classList.add('border-transparent');
                }
            });
        }

        function changeImage(direction) {
            currentImageIndex = (currentImageIndex + direction + images.length) % images.length;
            setMainImage(images[currentImageIndex], currentImageIndex);
        }

        async function addToCart(productId) {
            const formData = new FormData();
            formData.append('product_id', productId);

            try {
                const response = await fetch('api/profile/add_to_cart.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: result.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: result.message
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while adding to cart.'
                });
            }
        }

        async function simulatePurchase(productId) {
            const result = await Swal.fire({
                title: 'Confirm Purchase',
                text: "Are you sure you want to buy this item? This will simulate a transaction.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#006b3f',
                cancelButtonColor: '#6e7a70',
                confirmButtonText: 'Yes, Buy Now'
            });

            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('product_id', productId);

                try {
                    const response = await fetch('api/profile/simulate_purchase.php', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();

                    if (data.success) {
                        await Swal.fire({
                            icon: 'success',
                            title: 'Purchased!',
                            text: data.message,
                            timer: 3000,
                            showConfirmButton: false
                        });
                        location.reload();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'An unexpected error occurred.', 'error');
                }
            }
        }
        async function makeOffer(productId, currentPrice) {
            const { value: offerPrice } = await Swal.fire({
                title: 'Make an Offer',
                input: 'number',
                inputLabel: 'What is your offer price (₦)?',
                inputValue: currentPrice,
                showCancelButton: true,
                confirmButtonColor: '#006b3f',
                inputValidator: (value) => {
                    if (!value || value <= 0) {
                        return 'Please enter a valid price!'
                    }
                }
            });

            if (offerPrice) {
                const formData = new FormData();
                formData.append('product_id', productId);
                formData.append('offer_price', offerPrice);

                try {
                    const response = await fetch('api/offers/make_offer.php', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();

                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sent!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'An unexpected error occurred.', 'error');
                }
            }
        }
    </script>
</body>

</html>