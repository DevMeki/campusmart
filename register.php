<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Join CampusMarket | Student Registration</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        h1, h2, h3, h4 {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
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
                }
            }
        }
    </script>
</head>

<body class="bg-background text-on-background min-h-screen flex flex-col">
    <main class="flex-grow flex flex-col lg:flex-row items-stretch min-h-screen">
        <section
            class="hidden lg:flex w-1/2 relative bg-primary-container p-margin-desktop flex-col justify-between overflow-hidden">
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <div class="w-full h-full"
                    style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;">
                </div>
            </div>
            <div class="z-10">
                <div class="flex items-center gap-2 mb-12">
                    <span class="material-symbols-outlined text-on-primary-container text-[40px]"
                        style="font-variation-settings: 'FILL' 1;">storefront</span>
                    <span
                        class="font-headline-lg text-headline-lg text-on-primary-container tracking-tight">CampusMarket</span>
                </div>
                <h1 class="text-display-lg font-display-lg text-on-primary-container mb-6 leading-tight">
                    The Reliable Plug for Nigerian Students.
                </h1>
                <p class="text-body-lg font-body-lg text-on-primary-container/80 max-w-md">
                    Join thousands of verified students buying and selling safely within your campus hostel and lecture
                    halls.
                </p>
            </div>
            <div class="z-10 grid grid-cols-2 gap-gutter">
                <div class="bg-surface/10 backdrop-blur-md p-6 rounded-xl border border-white/20">
                    <span class="material-symbols-outlined text-secondary-container mb-4">verified_user</span>
                    <h3 class="text-on-primary-container font-headline-md text-body-md mb-1">Campus Verified</h3>
                    <p class="text-on-primary-container/70 text-label-sm font-label-sm">Only students with valid .edu.ng
                        emails can join the marketplace.</p>
                </div>
                <div class="bg-surface/10 backdrop-blur-md p-6 rounded-xl border border-white/20">
                    <span class="material-symbols-outlined text-secondary-container mb-4">shield_with_heart</span>
                    <h3 class="text-on-primary-container font-headline-md text-body-md mb-1">Secure Meetups</h3>
                    <p class="text-on-primary-container/70 text-label-sm font-label-sm">Transaction safety guaranteed
                        through official campus landmark markers.</p>
                </div>
            </div>
            <div class="absolute bottom-0 right-0 w-2/3 h-2/3 translate-x-1/4 translate-y-1/4 opacity-20">
                <img class="w-full h-full object-cover rounded-full"
                    data-alt="A group of energetic Nigerian university students sitting on a vibrant campus lawn, laughing and interacting with their laptops and smartphones. The scene is bathed in warm, golden afternoon sunlight, reflecting a high-quality, professional photography style with a youthful and secure atmosphere. The colors are rich, emphasizing the brand's Naija Green and Campus Orange palette."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDgNnRhJLW7h8UX4iZ5up_K7h0H7TucJtQU1I08ThVH52FyHNuUBoZQ0pL-0yY_ZPTpNONiNT5i0__LnbLiZqrMbVzaBTMuS5t_GYnQsEzOv84WvsvJnVYxIsYtYeRU-JEO5Y-2-L2WekWuDe-jrCf0p2Se1tnII8Dl5vGLzH_XY-xh2fgusQVdkO3Zu-iGMINSjHRVBmyTMz8U_PLbwHN0TSGInFf_qAs4QCJMcCvFCftGWwEP0Iafu5vWF6BHL-qIjXNaYDl76K8" />
            </div>
        </section>
        <section class="w-full lg:w-1/2 flex flex-col justify-center px-margin-mobile md:px-24 py-12 bg-surface">
            <div class="lg:hidden flex items-center gap-2 mb-8">
                <span class="material-symbols-outlined text-primary text-[32px]"
                    style="font-variation-settings: 'FILL' 1;">storefront</span>
                <span class="font-headline-md text-headline-md text-primary tracking-tight">CampusMarket</span>
            </div>
            <div class="max-w-md w-full mx-auto">
                <header class="mb-10">
                    <h2 class="text-headline-lg font-headline-lg text-on-surface mb-2">Create Account</h2>
                    <p class="text-body-md font-body-md text-on-surface-variant">Start your journey as a verified campus
                        trader.</p>
                </header>
                <form class="space-y-6">
                    <div class="grid grid-cols-1 gap-6">
                        <div class="space-y-2">
                            <label class="block text-label-md font-label-md text-on-surface" for="full_name">Full
                                Name</label>
                            <input
                                class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none text-body-md font-body-md placeholder:text-on-surface-variant/50"
                                id="full_name" name="full_name" placeholder="John Doe" type="text" />
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold" for="email">Student Email</label>
                            <input name="email" required class="w-full px-4 py-3 border border-outline-variant rounded-lg outline-none focus:ring-2 focus:ring-primary" id="email" placeholder="student@university.edu.ng" type="email" />
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold" for="university">University</label>
                            <select name="university" required class="w-full px-4 py-3 border border-outline-variant rounded-lg outline-none focus:ring-2 focus:ring-primary" id="university">
                                <option disabled selected value="">Select your institution</option>
                                <option value="unilag">University of Lagos (UNILAG)</option>
                                <option value="ui">University of Ibadan (UI)</option>
                                <option value="unizik">Nnamdi Azikiwe University (UNIZIK)</option>
                                <option value="mouau">Michael Okpara University of Agriculture, Umudike (MOUAU)</option>
                                <option value="unn">University of Nigeria, Nsukka (UNN)</option>
                                <option value="covenant">Covenant University</option>
                                <option value="oau">Obafemi Awolowo University (OAU)</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold" for="reg_number">Student Registration Number</label>
                            <input name="reg_number" required class="w-full px-4 py-3 border border-outline-variant rounded-lg outline-none focus:ring-2 focus:ring-primary" id="reg_number" placeholder="2024/ABC/12345" type="text" />
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold" for="password">Password</label>
                            <div class="relative">
                                <input name="password" required class="w-full px-4 py-3 border border-outline-variant rounded-lg outline-none focus:ring-2 focus:ring-primary" id="password" placeholder="••••••••" type="password" />
                                <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 cursor-pointer text-on-surface-variant" id="togglePassword">visibility</span>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold" for="confirm_password">Confirm Password</label>
                            <div class="relative">
                                <input name="confirm_password" required class="w-full px-4 py-3 border border-outline-variant rounded-lg outline-none focus:ring-2 focus:ring-primary" id="confirm_password" placeholder="••••••••" type="password" />
                                <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 cursor-pointer text-on-surface-variant" id="toggleConfirmPassword">visibility</span>
                            </div>
                    <div
                        class="flex items-start gap-3 p-4 bg-surface-container-low rounded-xl border border-outline-variant/30">
                        <div class="bg-primary/10 p-2 rounded-full">
                            <span class="material-symbols-outlined text-primary text-[20px]"
                                style="font-variation-settings: 'FILL' 1;">verified</span>
                        </div>
                        <p class="text-label-sm font-label-sm text-on-surface-variant leading-relaxed">
                            By creating an account, you agree to our verification process. We ensure all traders are
                            legitimate students for a safer campus experience.
                        </p>
                    </div>
                    <button type="submit" class="w-full bg-primary text-white py-4 rounded-xl font-bold shadow-lg hover:opacity-90 transition-all">Create Account</button>
                </form>
                <p class="mt-8 text-center text-on-surface-variant">
                    Already have an account? <a href="login.php" class="text-primary font-bold hover:underline">Login</a>
                </p>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelector('form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const submitBtn = e.target.querySelector('button[type="submit"]');
            
            if (formData.get('password') !== formData.get('confirm_password')) {
                Swal.fire('Error', 'Passwords do not match.', 'error');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';

            try {
                const response = await fetch('api/auth/register.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                if (result.success) {
                    Swal.fire('Success', result.message, 'success').then(() => {
                        window.location.href = result.redirect;
                    });
                } else {
                    Swal.fire('Error', result.message, 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Create Account';
                }
            } catch (error) {
                Swal.fire('Error', 'An error occurred.', 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Create Account';
            }
        });

        // Password Toggles
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            togglePassword.textContent = type === 'password' ? 'visibility' : 'visibility_off';
        });

        const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
        const confirmPasswordInput = document.querySelector('#confirm_password');
        toggleConfirmPassword.addEventListener('click', () => {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            toggleConfirmPassword.textContent = type === 'password' ? 'visibility' : 'visibility_off';
        });
    </script>
</body>
</html>