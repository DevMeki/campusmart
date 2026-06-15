<?php include 'session_check.php'; ?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Edit Product | CampusMarket</title>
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
    </style>
</head>

<body class="bg-background text-on-surface font-body-md min-h-screen flex flex-col">
    <?php include "../components/profile_header.php"; ?>
    <div class="flex pt-16 min-h-screen">
        <?php include "../components/profile_nav.php"; ?>
        <main class="flex-1 lg:ml-64 pb-24 md:pb-8">
            <div class="max-w-4xl mx-auto px-4 md:px-gutter py-8 md:py-12">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                    <div>
                        <h1 class="text-headline-lg font-headline-lg text-on-surface mb-2">Edit Product</h1>
                        <p class="text-on-surface-variant font-body-md">Update your item details and manage photos.</p>
                    </div>
                </div>

                <form id="edit-form" class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($_GET['id'] ?? ''); ?>">
                    
                    <!-- Media Section -->
                    <section class="md:col-span-12 bg-surface-container-lowest rounded-xl p-6 shadow-sm">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="material-symbols-outlined text-primary">image</span>
                            <h3 class="font-headline-md text-on-surface">Product Media</h3>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4" id="image-previews-container">
                            <!-- Existing and new images will be here -->
                            <label id="upload-trigger"
                                class="col-span-1 aspect-square rounded-xl border-2 border-dashed border-outline-variant flex flex-col items-center justify-center gap-2 bg-surface hover:bg-surface-container-high transition-colors cursor-pointer group">
                                <input type="file" id="image-input" multiple class="hidden" accept="image/*">
                                <span
                                    class="material-symbols-outlined text-[48px] text-outline group-hover:text-primary">add_photo_alternate</span>
                                <div class="text-center">
                                    <p class="font-label-md text-on-surface">Add Photos</p>
                                    <p class="text-label-sm text-on-surface-variant">New</p>
                                </div>
                            </label>
                        </div>
                    </section>

                    <!-- Details Section -->
                    <section class="md:col-span-8 bg-surface-container-lowest rounded-xl p-6 shadow-sm">
                        <div class="flex items-center gap-2 mb-6">
                            <span class="material-symbols-outlined text-primary">description</span>
                            <h3 class="font-headline-md text-on-surface">Item Details</h3>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <label class="block font-label-md text-on-surface mb-2">Product Title</label>
                                <input id="product-name" name="name" required
                                    class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 focus:border-primary outline-none transition-all"
                                    placeholder="e.g. Essential University Physics Textbook" type="text" />
                            </div>
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block font-label-md text-on-surface mb-2">Category</label>
                                    <select id="category-select" name="category_id" required
                                        class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 focus:border-primary outline-none transition-all cursor-pointer">
                                        <option value="">Loading categories...</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-label-md text-on-surface mb-2">Condition</label>
                                    <input type="hidden" name="condition" id="condition-input" value="Used - Good">
                                    <div class="flex gap-2" id="condition-buttons">
                                        <button type="button" data-value="New"
                                            class="condition-btn flex-1 py-3 px-2 border border-outline-variant rounded-lg font-label-sm text-center transition-all">New</button>
                                        <button type="button" data-value="Used - Like New"
                                            class="condition-btn flex-1 py-3 px-2 border border-outline-variant rounded-lg font-label-sm text-center transition-all">Like
                                            New</button>
                                        <button type="button" data-value="Used - Good"
                                            class="condition-btn flex-1 py-3 px-2 border border-outline-variant rounded-lg font-label-sm text-center transition-all">Used</button>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block font-label-md text-on-surface mb-2">Description</label>
                                <textarea id="product-description" name="description"
                                    class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 focus:border-primary outline-none transition-all"
                                    placeholder="Describe the item's features, usage, and any defects..."
                                    rows="4"></textarea>
                            </div>
                        </div>
                    </section>

                    <!-- Pricing & Logistics -->
                    <section class="md:col-span-4 flex flex-col gap-gutter">
                        <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm">
                            <div class="flex items-center gap-2 mb-4">
                                <span class="material-symbols-outlined text-primary">payments</span>
                                <h3 class="font-headline-md text-on-surface">Pricing</h3>
                            </div>
                            <div class="mb-4">
                                <label class="block font-label-md text-on-surface mb-2">Price (₦)</label>
                                <div class="relative">
                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-on-surface font-bold">₦</span>
                                    <input id="product-price" name="price" required
                                        class="w-full bg-surface border border-outline-variant rounded-lg pl-10 pr-4 py-3 focus:border-primary outline-none transition-all font-bold text-lg"
                                        placeholder="5,000" type="number" />
                                </div>
                            </div>
                            <label
                                class="flex items-center justify-between cursor-pointer p-3 rounded-lg bg-surface-container-low border border-outline-variant/30">
                                <span class="font-label-md text-on-surface">Negotiable</span>
                                <input id="product-negotiable" name="is_negotiable" type="checkbox"
                                    class="w-5 h-5 rounded text-primary focus:ring-primary">
                            </label>
                        </div>

                        <div
                            class="bg-surface-container-lowest rounded-xl p-6 shadow-sm border-t-4 border-secondary-container">
                            <div class="flex items-center gap-2 mb-4">
                                <span class="material-symbols-outlined text-secondary">location_on</span>
                                <h3 class="font-headline-md text-on-surface">Logistics</h3>
                            </div>
                            <div>
                                <label class="block font-label-md text-on-surface mb-2">Pickup Landmark</label>
                                <select id="landmark-select" name="landmark_id"
                                    class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 focus:border-primary outline-none transition-all cursor-pointer">
                                    <option value="">Loading landmarks...</option>
                                </select>
                            </div>
                        </div>
                    </section>

                    <section
                        class="md:col-span-12 flex flex-col items-center justify-center bg-surface-container-low p-8 rounded-xl mt-4">
                        <div class="flex gap-4 w-full max-w-md">
                             <a href="dashboard.php" class="flex-1 text-center py-4 rounded-xl font-headline-md border border-outline-variant hover:bg-surface-variant transition-colors">Cancel</a>
                             <button type="submit" id="submit-btn"
                                class="flex-[2] bg-primary text-white py-4 rounded-xl font-headline-md active:scale-95 transition-transform shadow-lg">Save Changes</button>
                        </div>
                    </section>
                </form>
            </div>
        </main>
    </div>
    <?php include "../components/profile_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const productId = new URLSearchParams(window.location.search).get('id');

        // Load Categories and Landmarks
        async function loadFormData() {
            try {
                const response = await fetch('../api/get_categories_and_landmarks.php');
                const result = await response.json();

                if (result.success) {
                    const catSelect = document.getElementById('category-select');
                    catSelect.innerHTML = '<option value="">Select Category</option>';
                    result.categories.forEach(cat => {
                        catSelect.innerHTML += `<option value="${cat.id}">${cat.name}</option>`;
                    });

                    const landSelect = document.getElementById('landmark-select');
                    landSelect.innerHTML = '<option value="">Select Pickup Spot</option>';
                    result.landmarks.forEach(land => {
                        landSelect.innerHTML += `<option value="${land.id}">${land.name}</option>`;
                    });

                    // After loading categories, load product details
                    fetchProductDetails();
                }
            } catch (error) {
                console.error('Error loading form data:', error);
            }
        }

        async function fetchProductDetails() {
            if (!productId) {
                Swal.fire('Error', 'Product ID missing', 'error');
                return;
            }

            try {
                const response = await fetch(`../api/profile/get_product_details.php?id=${productId}`);
                const result = await response.json();

                if (result.success) {
                    const p = result.product;
                    document.getElementById('product-name').value = p.name;
                    document.getElementById('category-select').value = p.category_id;
                    document.getElementById('product-description').value = p.description;
                    document.getElementById('product-price').value = p.price;
                    document.getElementById('product-negotiable').checked = p.is_negotiable == 1;
                    document.getElementById('landmark-select').value = p.landmark_id;
                    
                    // Set condition
                    document.getElementById('condition-input').value = p.condition;
                    conditionBtns.forEach(btn => {
                        if (btn.dataset.value === p.condition) {
                            btn.classList.add('bg-primary-container', 'text-on-primary-container', 'border-primary');
                        } else {
                            btn.classList.remove('bg-primary-container', 'text-on-primary-container', 'border-primary');
                            btn.classList.add('border-outline-variant');
                        }
                    });

                    // Show existing images
                    renderExistingImages(p.images);
                } else {
                    Swal.fire('Error', result.message, 'error').then(() => {
                        window.location.href = 'dashboard.php';
                    });
                }
            } catch (error) {
                console.error('Error fetching details:', error);
            }
        }

        function renderExistingImages(images) {
            images.forEach(imgUrl => {
                const div = document.createElement('div');
                div.className = 'existing-image relative aspect-square rounded-xl overflow-hidden border border-outline-variant';
                div.innerHTML = `<img src="${imgUrl.startsWith('http') ? imgUrl : '../' + imgUrl}" class="w-full h-full object-cover" alt="Product">`;
                previewContainer.insertBefore(div, uploadTrigger);
            });
        }

        // Handle Condition Buttons
        const conditionBtns = document.querySelectorAll('.condition-btn');
        const conditionInput = document.getElementById('condition-input');

        conditionBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                conditionBtns.forEach(b => {
                    b.classList.remove('bg-primary-container', 'text-on-primary-container', 'border-primary');
                    b.classList.add('border-outline-variant');
                });
                btn.classList.remove('border-outline-variant');
                btn.classList.add('bg-primary-container', 'text-on-primary-container', 'border-primary');
                conditionInput.value = btn.dataset.value;
            });
        });

        // Image Upload Logic (New Images)
        let selectedFiles = [];
        const imageInput = document.getElementById('image-input');
        const previewContainer = document.getElementById('image-previews-container');
        const uploadTrigger = document.getElementById('upload-trigger');

        imageInput.addEventListener('change', (e) => {
            const files = Array.from(e.target.files);
            files.forEach(file => {
                if (file.type.startsWith('image/')) {
                    selectedFiles.push(file);
                }
            });
            renderNewPreviews();
        });

        function renderNewPreviews() {
            const existingPreviews = previewContainer.querySelectorAll('.new-preview');
            existingPreviews.forEach(p => p.remove());

            selectedFiles.forEach((file, index) => {
                const url = URL.createObjectURL(file);
                const div = document.createElement('div');
                div.className = 'new-preview relative aspect-square rounded-xl overflow-hidden border-2 border-primary group';
                div.innerHTML = `
                    <img src="${url}" class="w-full h-full object-cover" alt="New Preview">
                    <button type="button" onclick="removeNewImage(${index})" 
                        class="absolute top-1 right-1 bg-error text-on-error w-6 h-6 rounded-full flex items-center justify-center shadow-lg">
                        <span class="material-symbols-outlined text-[14px]">close</span>
                    </button>
                    <div class="absolute bottom-0 left-0 right-0 bg-primary/80 text-white text-[10px] text-center py-1">NEW</div>
                `;
                previewContainer.insertBefore(div, uploadTrigger);
            });
        }

        window.removeNewImage = function(index) {
            selectedFiles.splice(index, 1);
            renderNewPreviews();
        };

        // Handle Form Submission
        document.getElementById('edit-form').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(e.target);
            selectedFiles.forEach(file => formData.append('images[]', file));

            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving...';

            try {
                const response = await fetch('../api/profile/update_product.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: result.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = result.redirect;
                    });
                } else {
                    Swal.fire('Error', result.message, 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Save Changes';
                }
            } catch (error) {
                Swal.fire('Error', 'An unexpected error occurred.', 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Save Changes';
            }
        });

        document.addEventListener('DOMContentLoaded', loadFormData);
    </script>
</body>

</html>
