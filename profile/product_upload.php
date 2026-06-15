<?php include 'session_check.php'; ?>
<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>List New Item | CampusMarket</title>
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
                        <h1 class="text-headline-lg font-headline-lg text-on-surface mb-2">List New Item</h1>
                        <p class="text-on-surface-variant font-body-md">Fill in the details below to reach thousands of
                            students on campus.</p>
                    </div>
                </div>

                <form id="upload-form" class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
                    <!-- Media Section -->
                    <section class="md:col-span-12 bg-surface-container-lowest rounded-xl p-6 shadow-sm">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="material-symbols-outlined text-primary">image</span>
                            <h3 class="font-headline-md text-on-surface">Product Media</h3>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4" id="image-previews-container">
                            <label id="upload-trigger"
                                class="col-span-1 aspect-square rounded-xl border-2 border-dashed border-outline-variant flex flex-col items-center justify-center gap-2 bg-surface hover:bg-surface-container-high transition-colors cursor-pointer group">
                                <input type="file" id="image-input" multiple class="hidden" accept="image/*">
                                <span
                                    class="material-symbols-outlined text-[48px] text-outline group-hover:text-primary">cloud_upload</span>
                                <div class="text-center">
                                    <p class="font-label-md text-on-surface">Upload</p>
                                    <p class="text-label-sm text-on-surface-variant">Max 5</p>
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
                                <input name="name" required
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
                                            class="condition-btn flex-1 py-3 px-2 border border-primary bg-primary-container text-on-primary-container rounded-lg font-label-sm text-center transition-all">Used</button>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block font-label-md text-on-surface mb-2">Description</label>
                                <textarea name="description"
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
                                    <input name="price" required
                                        class="w-full bg-surface border border-outline-variant rounded-lg pl-10 pr-4 py-3 focus:border-primary outline-none transition-all font-bold text-lg"
                                        placeholder="5,000" type="number" />
                                </div>
                            </div>
                            <label
                                class="flex items-center justify-between cursor-pointer p-3 rounded-lg bg-surface-container-low border border-outline-variant/30">
                                <span class="font-label-md text-on-surface">Negotiable</span>
                                <input name="is_negotiable" type="checkbox" checked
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
                        class="md:col-span-12 flex flex-col items-center justify-center bg-primary-container p-8 rounded-xl text-on-primary-container mt-4">
                        <button type="submit"
                            class="w-full max-w-md bg-secondary-container text-on-secondary-container py-4 rounded-xl font-headline-md active:scale-95 transition-transform shadow-lg">List
                            Item Now</button>
                    </section>
                </form>
            </div>
        </main>
    </div>
    <?php include "../components/profile_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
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
                }
            } catch (error) {
                console.error('Error loading form data:', error);
            }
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

        // Image Upload Logic
        let selectedFiles = [];
        const imageInput = document.getElementById('image-input');
        const previewContainer = document.getElementById('image-previews-container');
        const uploadTrigger = document.getElementById('upload-trigger');

        imageInput.addEventListener('change', handleFileSelect);

        function handleFileSelect(e) {
            const files = Array.from(e.target.files);
            if (selectedFiles.length + files.length > 5) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Limit Exceeded',
                    text: 'You can only upload up to 5 images.'
                });
                return;
            }
            files.forEach(file => {
                if (file.type.startsWith('image/')) {
                    selectedFiles.push(file);
                }
            });
            renderPreviews();
            imageInput.value = '';
        }

        function renderPreviews() {
            // Remove existing previews
            const previews = previewContainer.querySelectorAll('.preview-item');
            previews.forEach(p => p.remove());

            selectedFiles.forEach((file, index) => {
                const url = URL.createObjectURL(file);
                const div = document.createElement('div');
                div.className = 'preview-item relative aspect-square rounded-xl overflow-hidden border border-outline-variant group';
                div.innerHTML = `
                    <img src="${url}" class="w-full h-full object-cover" alt="Preview">
                    <button type="button" onclick="removeImage(${index})" 
                        class="absolute top-2 right-2 bg-error text-on-error w-8 h-8 rounded-full flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-sm">close</span>
                    </button>
                `;
                previewContainer.insertBefore(div, uploadTrigger);
            });

            // Hide trigger if 5 images selected
            if (selectedFiles.length >= 5) {
                uploadTrigger.classList.add('hidden');
            } else {
                uploadTrigger.classList.remove('hidden');
            }
        }

        window.removeImage = function(index) {
            selectedFiles.splice(index, 1);
            renderPreviews();
        };

        // Handle Form Submission
        document.getElementById('upload-form').addEventListener('submit', async (e) => {
            e.preventDefault();

            if (selectedFiles.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Required',
                    text: 'Please upload at least one image.'
                });
                return;
            }

            const formData = new FormData(e.target);
            
            // Append images from our selectedFiles array
            selectedFiles.forEach((file) => {
                formData.append('images[]', file);
            });

            const submitBtn = e.target.querySelector('button[type="submit"]');

            submitBtn.disabled = true;
            submitBtn.textContent = 'Listing...';

            try {
                const response = await fetch('../api/profile/upload_product.php', {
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
                    }).then(() => {
                        window.location.href = result.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message
                    });
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'List Item Now';
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An unexpected error occurred.'
                });
                submitBtn.disabled = false;
                submitBtn.textContent = 'List Item Now';
            }
        });

        document.addEventListener('DOMContentLoaded', loadFormData);
    </script>
</body>

</html>