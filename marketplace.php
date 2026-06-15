<?php 
require_once 'config.php'; 

// Fetch categories
$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $cat_stmt->fetchAll();

// Fetch universities
$uni_stmt = $pdo->query("SELECT * FROM universities ORDER BY name ASC");
$universities = $uni_stmt->fetchAll();
// Fetch products
$prod_stmt = $pdo->query("
    SELECT p.*, pi.image_url, u.full_name as seller_name, u.department as seller_dept, 
           un.name as university_name, ul.name as landmark_name, c.name as category_name
    FROM products p
    LEFT JOIN (SELECT * FROM product_images WHERE is_main = 1 GROUP BY product_id) pi ON p.id = pi.product_id
    JOIN users u ON p.seller_id = u.id
    JOIN universities un ON p.university_id = un.id
    LEFT JOIN university_landmarks ul ON p.landmark_id = ul.id
    JOIN categories c ON p.category_id = c.id
    WHERE p.status = 'Available'
    ORDER BY p.created_at DESC
    LIMIT 12
");
$products = $prod_stmt->fetchAll();

// Count total available products
$count_stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE status = 'Available'");
$total_products = $count_stmt->fetchColumn();
?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&amp;family=Inter:wght@400;500;600&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
        }

        body {
            background-color: #f8f9fa;
        }

        .campus-verified-badge {
            background-color: #006b3f;
            color: white;
            padding: 2px 8px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
    </style>
</head>

<body class="font-body-md text-on-surface min-h-screen flex flex-col">
    <?php
    include "components/header.php";
    ?>
    <!-- Filter Overlay (Mobile) -->
    <div id="filter-overlay" class="fixed inset-0 bg-black/50 z-[55] hidden lg:hidden"></div>

    <!-- Main Layout Container -->
    <main class="mt-16 flex-grow flex max-w-container-max mx-auto w-full px-gutter">
        <!-- Sidebar Filters -->
        <aside id="filter-drawer"
            class="fixed lg:fixed left-0 lg:left-[max(0px,calc(50%-640px+24px))] top-16 h-[calc(100vh-64px)] w-72 lg:w-64 bg-surface lg:bg-transparent z-[60] lg:z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 overflow-y-auto py-8 px-6 lg:px-0 lg:pr-4 space-y-8 shadow-2xl lg:shadow-none">
            
            <!-- Mobile Header for Filter -->
            <div class="flex items-center justify-between lg:hidden mb-6">
                <h2 class="font-headline-md text-xl">Filters</h2>
                <button id="filter-close" class="p-2 text-on-surface-variant hover:text-primary transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div>
                <h3 class="font-label-md text-label-md text-on-surface mb-4">Category</h3>
                <div class="space-y-3">
                    <?php foreach ($categories as $cat): ?>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input class="w-4 h-4 rounded border-outline text-primary focus:ring-primary"
                            type="checkbox" value="<?php echo $cat['id']; ?>" />
                        <span
                            class="text-on-surface-variant font-label-md group-hover:text-primary transition-colors"><?php echo htmlspecialchars($cat['name']); ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div>
                <h3 class="font-label-md text-label-md text-on-surface mb-4">Price Range (₦)</h3>
                <div class="space-y-4">
                    <div class="flex gap-2">
                        <input
                            class="w-full p-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-0"
                            placeholder="Min" type="number" />
                        <input
                            class="w-full p-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-0"
                            placeholder="Max" type="number" />
                    </div>
                    <button
                        class="w-full py-2 bg-primary text-on-primary font-label-md rounded-lg hover:opacity-90 transition-opacity">Apply
                        Range</button>
                </div>
            </div>
            <div>
                <h3 class="font-label-md text-label-md text-on-surface mb-4">University</h3>
                <select
                    class="w-full p-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-0 appearance-none">
                    <option value="">All Universities</option>
                    <?php foreach ($universities as $uni): ?>
                    <option value="<?php echo $uni['id']; ?>"><?php echo htmlspecialchars($uni['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <h3 class="font-label-md text-label-md text-on-surface mb-4">Condition</h3>
                <div class="flex flex-wrap gap-2">
                    <span
                        class="px-3 py-1 bg-surface-container-highest text-on-surface-variant rounded-full text-xs font-medium cursor-pointer hover:bg-primary-fixed hover:text-on-primary-fixed transition-colors">New</span>
                    <span
                        class="px-3 py-1 bg-primary-fixed text-on-primary-fixed rounded-full text-xs font-medium cursor-pointer">Used</span>
                    <span
                        class="px-3 py-1 bg-surface-container-highest text-on-surface-variant rounded-full text-xs font-medium cursor-pointer hover:bg-primary-fixed hover:text-on-primary-fixed transition-colors">Open
                        Box</span>
                </div>
            </div>
        </aside>
        <!-- Product Feed Grid -->
        <div class="flex-grow lg:ml-64 py-8">
            <!-- Feed Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-on-surface">Campus Feed</h1>
                    <p class="text-on-surface-variant font-body-md">Discover <?php echo number_format($total_products); ?> deals near you</p>
                </div>
                <div class="flex gap-2 items-center">
                    <button id="filter-toggle" class="lg:hidden flex items-center gap-2 bg-primary/10 text-primary px-4 py-1.5 rounded-lg border border-primary/20 font-label-md">
                        <span class="material-symbols-outlined text-[20px]">filter_list</span>
                        Filters
                    </button>
                    <span class="text-label-sm font-label-sm text-on-surface-variant hidden md:block">Sort by:</span>
                    <div
                        class="flex items-center gap-1 bg-surface-container-lowest px-3 py-1.5 rounded-lg border border-outline-variant cursor-pointer hover:bg-surface-container-high transition-all">
                        <span class="text-label-md font-label-md">Newest First</span>
                        <span class="material-symbols-outlined text-[18px]">expand_more</span>
                    </div>
                </div>
            </div>
            <!-- Bento/Grid Layout -->
            <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                <?php foreach ($products as $p): ?>
                <div
                    class="relative group bg-surface-container-lowest rounded-xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.05)] hover:shadow-lg transition-all duration-300 flex flex-col">
                    <a href="product.php?id=<?php echo $p['id']; ?>" class="absolute inset-0 z-10"></a>
                    <div class="relative aspect-video overflow-hidden bg-surface-container">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            src="<?php echo ($p['image_url'] && strpos($p['image_url'], 'http') === 0) ? $p['image_url'] : $p['image_url']; ?>" 
                            alt="<?php echo htmlspecialchars($p['name']); ?>">
                        <div class="absolute top-3 left-3 flex gap-2">
                            <span class="campus-verified-badge"><span class="material-symbols-outlined text-[12px]"
                                    style="font-variation-settings: 'FILL' 1;">verified</span> Campus Verified</span>
                            <?php if ($p['is_negotiable']): ?>
                            <span class="px-3 py-1 bg-secondary-container/90 text-on-secondary-container font-label-sm rounded-full text-[10px]">Negotiable</span>
                            <?php endif; ?>
                        </div>
                        <button onclick="addToCart(event, <?php echo $p['id']; ?>)"
                            class="absolute top-3 right-3 w-8 h-8 bg-surface/80 backdrop-blur-md rounded-full flex items-center justify-center text-primary hover:bg-primary hover:text-on-primary transition-all active:scale-90 z-20 shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">shopping_cart</span>
                        </button>
                    </div>
                    <div class="p-4 sm:p-5 flex flex-col flex-grow">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-label-md text-label-md text-on-surface leading-tight truncate pr-2"><?php echo htmlspecialchars($p['name']); ?></h3>
                            <span class="text-primary font-bold text-lg">₦<?php echo number_format($p['price']); ?></span>
                        </div>
                        <div class="flex items-center gap-2 mb-4">
                            <div
                                class="w-6 h-6 rounded-full bg-secondary-fixed flex items-center justify-center text-[10px] font-bold text-on-secondary-fixed">
                                <?php echo substr($p['seller_name'], 0, 1) . substr(strrchr($p['seller_name'], " "), 1, 1); ?>
                            </div>
                            <span class="text-label-sm font-label-sm text-on-surface-variant truncate">
                                <?php echo htmlspecialchars($p['seller_name']); ?> • <?php echo htmlspecialchars($p['seller_dept'] ?: 'Student'); ?>
                            </span>
                        </div>
                        <div class="mt-auto flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center text-on-surface-variant gap-1 min-w-0">
                                <span class="material-symbols-outlined text-[16px] text-secondary shrink-0">location_on</span>
                                <span class="text-label-sm font-label-sm truncate"><?php echo htmlspecialchars($p['landmark_name'] ?: $p['university_name']); ?></span>
                            </div>
                            <a href="product.php?id=<?php echo $p['id']; ?>"
                                class="relative w-full sm:w-auto bg-primary text-on-primary px-4 py-2 rounded-lg font-label-sm hover:bg-primary-container transition-colors shrink-0 z-20 text-center">
                                View Deal</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if (count($products) == 0): ?>
                <div class="col-span-full py-20 text-center">
                    <span class="material-symbols-outlined text-6xl text-outline mb-4">search_off</span>
                    <h3 class="text-headline-md">No products found</h3>
                    <p class="text-on-surface-variant">Try adjusting your filters or university selection.</p>
                </div>
                <?php endif; ?>
                <!-- CTA Banner in Feed -->
                <div
                    class="group relative col-span-1 sm:col-span-2 xl:col-span-1 bg-secondary text-on-secondary rounded-xl overflow-hidden p-8 flex flex-col justify-center">
                    <div class="absolute top-0 right-0 p-4 opacity-10">
                        <span class="material-symbols-outlined text-[120px]">sell</span>
                    </div>
                    <h3 class="font-headline-md text-headline-md mb-2">Want to sell your old stuff?</h3>
                    <p class="font-body-md text-body-md mb-6 opacity-90">Clear your hostel room and make extra cash. It
                        takes less than 2 minutes to list.</p>
                    <button
                        class="bg-surface text-secondary px-6 py-3 rounded-xl font-bold hover:bg-surface-container-high transition-colors w-max">Post
                        an Item</button>
                </div>
            </div>
            <!-- Pagination -->
            <div class="mt-12 flex justify-center items-center gap-4">
                <button
                    class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center text-on-surface-variant hover:border-primary hover:text-primary transition-all">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <div class="flex gap-2">
                    <span
                        class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold">1</span>
                    <span
                        class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high cursor-pointer">2</span>
                    <span
                        class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high cursor-pointer">3</span>
                    <span
                        class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant">...</span>
                    <span
                        class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high cursor-pointer">12</span>
                </div>
                <button
                    class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center text-on-surface-variant hover:border-primary hover:text-primary transition-all">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <?php
    include "components/footer.php";
    ?>
    <script>
        // Mobile Filter Logic
        const filterToggle = document.getElementById('filter-toggle');
        const filterClose = document.getElementById('filter-close');
        const filterDrawer = document.getElementById('filter-drawer');
        const filterOverlay = document.getElementById('filter-overlay');

        function toggleFilters() {
            filterDrawer.classList.toggle('-translate-x-full');
            filterOverlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }

        if (filterToggle) filterToggle.addEventListener('click', toggleFilters);
        if (filterClose) filterClose.addEventListener('click', toggleFilters);
        if (filterOverlay) filterOverlay.addEventListener('click', toggleFilters);

        async function addToCart(event, productId) {
            // Prevent the parent link from being followed
            event.preventDefault();
            event.stopPropagation();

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
                        timer: 1500,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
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
    </script>
</body>

</html>