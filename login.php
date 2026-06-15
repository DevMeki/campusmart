<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Login | CampusMarket</title>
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
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error": "#ffffff",
                        "tertiary-fixed": "#dde4e6",
                        "on-tertiary": "#ffffff",
                        "error-container": "#ffdad6",
                        "background": "#f8f9fa",
                        "surface-container-lowest": "#ffffff",
                        "tertiary": "#575e61",
                        "surface-container-highest": "#e1e3e4",
                        "inverse-surface": "#2e3132",
                        "primary-fixed": "#8df8b7",
                        "on-tertiary-container": "#feffff",
                        "primary-fixed-dim": "#70db9d",
                        "on-primary-fixed-variant": "#00522f",
                        "on-primary-fixed": "#002110",
                        "on-error-container": "#93000a",
                        "on-secondary-fixed": "#2b1700",
                        "surface-container-high": "#e7e8e9",
                        "surface-bright": "#f8f9fa",
                        "on-background": "#191c1d",
                        "outline-variant": "#bdcabe",
                        "on-tertiary-fixed": "#161d1f",
                        "primary": "#006b3f",
                        "on-primary-container": "#fdfff9",
                        "tertiary-container": "#707779",
                        "on-tertiary-fixed-variant": "#41484a",
                        "on-secondary": "#ffffff",
                        "secondary": "#865300",
                        "on-secondary-fixed-variant": "#663e00",
                        "tertiary-fixed-dim": "#c1c8ca",
                        "error": "#ba1a1a",
                        "surface": "#f8f9fa",
                        "secondary-container": "#fea520",
                        "secondary-fixed": "#ffddb9",
                        "on-surface": "#191c1d",
                        "inverse-on-surface": "#f0f1f2",
                        "surface-tint": "#006d40",
                        "on-secondary-container": "#694000",
                        "on-primary": "#ffffff",
                        "inverse-primary": "#70db9d",
                        "surface-container-low": "#f3f4f5",
                        "surface-container": "#edeeef",
                        "primary-container": "#008751",
                        "outline": "#6e7a70",
                        "secondary-fixed-dim": "#ffb961",
                        "surface-variant": "#e1e3e4",
                        "on-surface-variant": "#3e4a41",
                        "surface-dim": "#d9dadb"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-desktop": "48px",
                        "container-max": "1280px",
                        "base": "8px",
                        "margin-mobile": "16px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Montserrat"],
                        "label-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg-mobile": ["Montserrat"],
                        "display-lg": ["Montserrat"],
                        "body-lg": ["Inter"],
                        "headline-md": ["Montserrat"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", { "lineHeight": "40px", "fontWeight": "700" }],
                        "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "500" }],
                        "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }],
                        "display-lg": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background text-on-background min-h-screen flex flex-col">
    <main class="flex-grow flex flex-col md:flex-row items-stretch overflow-hidden">
        <section
            class="hidden md:flex md:w-1/2 lg:w-3/5 bg-primary-container relative overflow-hidden flex-col justify-end p-margin-desktop">
            <div class="absolute inset-0 z-0">
                <img alt="Students on Campus" class="w-full h-full object-cover mix-blend-overlay opacity-50"
                    data-alt="A vibrant and energetic scene of Nigerian university students laughing and interacting on a sunlit campus plaza. The background features modern academic architecture and lush tropical greenery. The lighting is bright and warm, emphasizing a cheerful and secure student community atmosphere. The overall style is clean, professional, and uses a high-key color palette consistent with Nigerian student life."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuATnUxqObDNu1rPnHqSwWcr4_eZcn5Lu1pEPE8PzGXkAtwFtq8AUh5h2U9YT6oHerl9kowMSej0F2gyRWYNBfusKPwd9zxIJsysRZFIrg2q4Dh4Ekr_BhGffqw5CK7GkQTl2LHXHzQi_yCBMN--7ZPlzA2Wmhl7UgpTGcXoNfmPmvZE1NLJYzdFsklB9x4qWeMyDNUkZjcqMeyA9i8CpPCr1iQ_2WQHWvPdIyGlE25PdY0rcQFUcTca7-3thiz0qfY3BGew6Q4neAI" />
                <div class="absolute inset-0 bg-gradient-to-t from-primary via-transparent to-transparent opacity-80">
                </div>
            </div>
            <div class="relative z-10 max-w-lg">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-md rounded-full mb-6">
                    <span class="material-symbols-outlined text-white"
                        style="font-variation-settings: 'FILL' 1;">verified</span>
                    <span class="text-white font-label-md">Campus Verified Marketplace</span>
                </div>
                <h1 class="text-white font-display-lg text-display-lg mb-4">The Reliable Plug for Every Student.</h1>
                <p class="text-white/90 font-body-lg text-body-lg">Buy, sell, and trade within your university community
                    with confidence and security.</p>
            </div>
        </section>
        <section class="w-full md:w-1/2 lg:w-2/5 flex items-center justify-center p-6 md:p-margin-desktop bg-surface">
            <div class="w-full max-w-md">
                <div class="flex items-center gap-2 mb-12">
                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-2xl"
                            data-icon="storefront">storefront</span>
                    </div>
                    <span class="font-headline-md text-headline-md text-primary tracking-tight">CampusMarket</span>
                </div>
                <div class="mb-8">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Welcome Back</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Log in to your account to continue</p>
                </div>
                <form class="space-y-6">
                    <div class="space-y-2">
                        <label class="block font-label-md text-label-md text-on-surface-variant" for="email">University
                            Email Address</label>
                        <div class="relative">
                            <span
                                class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline"
                                data-icon="mail">mail</span>
                            <input
                                class="w-full pl-12 pr-4 py-3 bg-white border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all font-body-md text-body-md"
                                id="email" name="email" placeholder="e.g. name@university.edu.ng" type="email" />
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block font-label-md text-label-md text-on-surface-variant"
                            for="password">Password</label>
                        <div class="relative">
                            <span
                                class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline"
                                data-icon="lock">lock</span>
                            <input
                                class="w-full pl-12 pr-12 py-3 bg-white border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all font-body-md text-body-md"
                                id="password" name="password" placeholder="••••••••" type="password" />
                            <button class="absolute right-4 top-1/2 -translate-y-1/2 text-outline hover:text-primary"
                                type="button" id="togglePassword">
                                <span class="material-symbols-outlined" id="passwordIcon">visibility</span>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input class="w-5 h-5 rounded border-outline-variant text-primary focus:ring-primary"
                                type="checkbox" />
                            <span
                                class="font-label-md text-label-md text-on-surface-variant group-hover:text-on-surface">Remember
                                me</span>
                        </label>
                        <a class="font-label-md text-label-md text-secondary hover:underline" href="#">Forgot
                            password?</a>
                    </div>
                    <button
                        class="w-full bg-primary hover:bg-primary-container text-white font-label-md text-lg py-4 rounded-xl shadow-lg active:scale-[0.98] transition-all flex items-center justify-center gap-2"
                        type="submit">
                        Login
                        <span class="material-symbols-outlined" data-icon="arrow_forward">arrow_forward</span>
                    </button>
                </form>
                <div class="mt-8 flex flex-col items-center gap-6">
                    <!-- <div class="flex items-center w-full gap-4">
                        <div class="h-px bg-outline-variant flex-grow"></div>
                        <span class="font-label-sm text-label-sm text-outline">OR CONTINUE WITH</span>
                        <div class="h-px bg-outline-variant flex-grow"></div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 w-full">
                        <button
                            class="flex items-center justify-center gap-2 py-3 px-4 bg-white border border-outline-variant rounded-xl font-label-md text-on-surface hover:bg-surface-container-low transition-colors">
                            <img alt="Google Logo" class="w-5 h-5"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDAGcGtmd4FN6jk4HSbI1__nhgkNUo0J-QJuWgX0LUPYFsxxo4KfdCQLOFs06_lXf3TxD7yMdf4P0IbxaceiI-v9BBSDhM5MoJlvHT32mpaQK6V50xGMZMMdXiUJDL39hKQS7zmVNP0hZAKOZZqN54vWfgHdEV7N9WXcwLJ9hvzzmsX3vgWsvKDR5ABBwL4kmH1276ePQxXncX9i3gLH6limwTT3lq9BA115gTm8AnpjyO5aEF8ZSieZ6ZlaERV5MY6WnwM2hCPq8Y" />
                            Google
                        </button>
                        <button
                            class="flex items-center justify-center gap-2 py-3 px-4 bg-white border border-outline-variant rounded-xl font-label-md text-on-surface hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-blue-600" data-icon="account_circle"
                                style="font-variation-settings: 'FILL' 1;">account_circle</span>
                            Student ID
                        </button>
                    </div> -->
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        New to CampusMarket?
                        <a class="text-primary font-bold hover:underline" href="register.php">Create an account</a>
                    </p>
                </div>
                <div class="mt-12 flex justify-center gap-6">
                    <div
                        class="flex items-center gap-1.5 px-3 py-1.5 bg-surface-container-high rounded-full border border-primary/20">
                        <span class="material-symbols-outlined text-primary text-[18px]"
                            style="font-variation-settings: 'FILL' 1;">verified_user</span>
                        <span class="font-label-sm text-[11px] text-primary uppercase tracking-wider">Secure
                            Payment</span>
                    </div>
                    <div
                        class="flex items-center gap-1.5 px-3 py-1.5 bg-surface-container-high rounded-full border border-secondary/20">
                        <span class="material-symbols-outlined text-secondary text-[18px]"
                            style="font-variation-settings: 'FILL' 1;">local_police</span>
                        <span class="font-label-sm text-[11px] text-secondary uppercase tracking-wider">Campus
                            Safety</span>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer
        class="w-full py-12 px-gutter flex flex-col md:flex-row justify-between items-center gap-8 bg-surface-container-highest border-t border-outline-variant">
        <div class="flex flex-col items-center md:items-start gap-2">
            <span class="text-primary font-headline-lg">CampusMarket</span>
            <p class="text-on-tertiary-fixed-variant font-label-sm">© 2026 CampusMarket. Verified Nigerian Student
                Marketplace.</p>
        </div>
        <div class="flex gap-6">
            <a class="text-on-tertiary-fixed-variant font-label-sm hover:text-secondary transition-colors"
                href="#">Terms of Service</a>
            <a class="text-on-tertiary-fixed-variant font-label-sm hover:text-secondary transition-colors"
                href="#">Privacy Policy</a>
            <a class="text-on-tertiary-fixed-variant font-label-sm hover:text-secondary transition-colors" href="#">Help
                Center</a>
            <a class="text-on-tertiary-fixed-variant font-label-sm hover:text-secondary transition-colors"
                href="#">Campus Safety</a>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelector('form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> Processing...';
            
            try {
                const response = await fetch('api/auth/login.php', {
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
                    submitBtn.innerHTML = originalBtnText;
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An unexpected error occurred. Please try again.'
                });
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            }
        });
    </script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        const passwordIcon = document.querySelector('#passwordIcon');

        togglePassword.addEventListener('click', function (e) {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            passwordIcon.textContent = type === 'password' ? 'visibility' : 'visibility_off';
        });
    </script>
</body>

</html>