<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>CampusMarket | The Reliable Plug for Nigerian Students</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap"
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

        .campus-gradient {
            background: linear-gradient(135deg, rgba(0, 107, 63, 0.05) 0%, rgba(254, 165, 32, 0.05) 100%);
        }
    </style>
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
                    },
                    "keyframes": {
                        "marquee": {
                            "0%": { "transform": "translateX(0)" },
                            "100%": { "transform": "translateX(-50%)" }
                        }
                    },
                    "animation": {
                        "marquee": "marquee 30s linear infinite"
                    }
                },
            },
        }
    </script>
</head>

<body class="bg-background text-on-background font-body-md overflow-x-hidden">
    <?php 
    include "components/header.php";
    ?>
    <main class="pt-16">
        <!-- Hero Section -->
        <section class="relative min-h-screen lg:min-h-[870px] flex items-center campus-gradient overflow-hidden">
            <div
                class="max-w-container-max mx-auto px-gutter grid grid-cols-1 lg:grid-cols-2 gap-12 items-center w-full py-12 lg:py-16">
                <div class="z-10 text-center lg:text-left">
                    <div
                        class="inline-flex items-center bg-primary-container/10 text-primary px-4 py-2 rounded-full mb-6 border border-primary/20">
                        <span class="material-symbols-outlined text-sm mr-2" data-icon="verified" data-weight="fill"
                            style="font-variation-settings: 'FILL' 1;">verified</span>
                        <span class="font-label-md">Nigeria's #1 Trusted Student Market</span>
                    </div>
                    <h1 class="font-display-lg text-display-lg text-on-surface mb-6 leading-tight text-4xl md:text-5xl lg:text-display-lg">
                        The Reliable <span class="text-primary">Plug</span> For Your Campus Life.
                    </h1>
                    <p class="font-body-lg text-body-lg text-on-surface-variant mb-10 max-w-lg mx-auto lg:mx-0">
                        Buy and sell everything from textbooks to laptops within your university community. Fast,
                        secure, and student-verified.
                    </p>
                    <!-- University Selector & Search -->
                    <div
                        class="bg-surface-container-lowest p-4 rounded-3xl shadow-lg border border-outline-variant max-w-xl mx-auto lg:mx-0">
                        <div class="flex flex-col md:flex-row gap-3">
                            <div class="relative flex-1 group">
                                <span
                                    class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-primary"
                                    data-icon="school">school</span>
                                <select
                                    class="w-full pl-12 pr-4 py-4 bg-surface rounded-2xl border-outline focus:border-primary focus:ring-1 focus:ring-primary appearance-none font-label-md cursor-pointer">
                                    <option>Select University (e.g. UNILAG)</option>
                                    <option>University of Lagos (UNILAG)</option>
                                    <option>University of Ibadan (UI)</option>
                                    <option>University of Benin (UNIBEN)</option>
                                    <option>Obafemi Awolowo University (OAU)</option>
                                </select>
                            </div>
                            <button
                                class="bg-secondary-container text-on-secondary-container font-label-md px-8 py-4 rounded-2xl flex items-center justify-center gap-2 hover:opacity-90 transition-all active:scale-95 shadow-md">
                                <span class="material-symbols-outlined" data-icon="search">search</span>
                                Find Deals
                            </button>
                        </div>
                    </div>
                    <div class="mt-8 flex items-center justify-center lg:justify-start gap-6 flex-wrap">
                        <div class="flex -space-x-3">
                            <img class="w-12 h-12 rounded-full border-2 border-surface object-cover"
                                data-alt="Close-up portrait of a smiling Nigerian female student with braided hair, radiating youthful energy and confidence, set against a blurred university courtyard background with soft daylight."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBr4gPvwb2i3z6YcPXxDHDPbjKuQKWNiiRvjkYgA2kGbzH3eToz3rgS81VEBiRVa5KkCm_aYBC6yRQ_DHKHrYZfQF_Jtgb9UdffRo0HAyBfn-Rw2oJFYt-2HnbwCe9J6TpCMbV5Xrk7vo02xtt9Qv6Acc0QPb7GrUX1s5wIQFdnMHXA4AdV3jsI_BXlaUd6GbQsxR3vu4lwaWzh_8CJviK9zBQmhhgeXQc4o0Sg0-J1XOaMUNuKeyNyqUCu_MUC1mFQtVygENuJjB8" />
                            <img class="w-12 h-12 rounded-full border-2 border-surface object-cover"
                                data-alt="A portrait of a cheerful Nigerian male student wearing a stylish casual outfit, smiling warmly towards the camera in a modern campus setting with vibrant green foliage and bright natural lighting."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBm3y9P8NSfTXFmNh-Fzl76MZkX6gxrkFkUXH_kitjz6NVvMZc67GmSdWGjj7Zc_tc0ttxaTsb78EWGFsiVMxNj8UuRSNym6uwFJPzbUzTVlkn9hFI--kjiThju3d4sBFcQV8CfBnbGXGsL4oJllfMZS_VAa2ZOHOirDJrHsEoQX3w7Oi1DGumPJPtw5MX3Qu-URfKZHBb6C1m0dKQlGnsC18G0jALhgS5JBxG9Q7irvsr3uFi-MXWLEBvKPqzkyywCraEEEcwetrE" />
                            <img class="w-12 h-12 rounded-full border-2 border-surface object-cover"
                                data-alt="Profile of a young Nigerian student focused on their laptop in a bright university library, with sunlight streaming through large windows creating a productive and vibrant academic atmosphere."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDuXYWHEpUZRoeBDPDLhSVqet-Gq-4LLoLT_2YnZxw_3BuNqamuu3ZyETcIax_JZ4ycRBscnw2ppJns0lIUaIc2PE-RlUfba80srzTmui27M0oz09UIAXK_u1npfpyjYicFetevpRAm7zMDHHSHaYlu1WnGzelJYA9rDyUsg8Ff7qcv-wMf7VEWnfiuhJLXbhQScfTr3p0HYaI9nLB5b7WaHJBsdBGAJ40IB5VPrT9TYLnCRZjGQNoMhOk31BxbqiFYD_hOkBeaZHg" />
                            <div
                                class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-label-md border-2 border-surface">
                                5k+
                            </div>
                        </div>
                        <p class="font-label-sm text-on-surface-variant">Active students at <span
                                class="font-bold text-primary">UNILAG</span> today</p>
                    </div>
                </div>
                <div class="relative w-full max-w-lg mx-auto lg:max-w-none">
                    <div class="absolute -top-10 -right-10 w-48 h-48 lg:w-64 lg:h-64 bg-primary/10 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-10 -left-10 w-48 h-48 lg:w-64 lg:h-64 bg-secondary-container/20 rounded-full blur-3xl">
                    </div>
                    <div
                        class="relative rounded-[32px] lg:rounded-[40px] overflow-hidden border-4 lg:border-8 border-surface-container-lowest shadow-2xl rotate-2">
                        <img class="w-full h-auto aspect-[4/3] lg:aspect-auto object-cover"
                            data-alt="A group of diverse Nigerian university students laughing and walking together across a sunny, modern campus with green lawns and contemporary architecture. The lighting is golden and high-energy, emphasizing a vibrant student lifestyle and community feel."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDRqzcAf70v4V4WD-GL54JAJ7e-wSfxnOtH6AtsCjBoGrR_fkEw7XL0x6ZEWPkDUJ26A89OT47WCQV9OjQfolvGMygRzd-WRdM3YMsWjc3BPdEyiuhQIvkAWDTN8uzfzTNUTCkzRCx115O7tM_sItR35kbtVQFShvscKk7YeTk5YmpN2Tsv-I1zqsmoeW7LHnxMU_oWIw5wgFk7eQmlA9wcj0t1-AMb29Fp5wQ_9IguZNcj7nTnx0WC1JhHnl2nL-hSUCXa3yq4y6g" />
                        <div
                            class="absolute bottom-4 left-4 right-4 lg:bottom-6 lg:left-6 lg:right-6 bg-surface/90 backdrop-blur-md p-3 lg:p-4 rounded-xl lg:rounded-2xl flex items-center justify-between border border-white/20">
                            <div>
                                <p class="font-label-sm text-on-surface-variant text-[10px] lg:text-xs">Featured Seller</p>
                                <p class="font-headline-md text-primary text-sm lg:text-lg">Chidi's Electronics</p>
                            </div>
                            <div
                                class="flex items-center bg-primary text-on-primary px-2 py-1 lg:px-3 lg:py-1 rounded-full text-[10px] lg:text-xs font-bold">
                                <span class="material-symbols-outlined text-[12px] lg:text-[14px] mr-1" data-icon="verified"
                                    data-weight="fill" style="font-variation-settings: 'FILL' 1;">verified</span>
                                Verified
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Trust Badges -->
        <!-- Trust Badges -->
        <div class="bg-surface-container-low py-8 lg:py-12 border-y border-outline-variant overflow-hidden">
            <!-- Desktop View -->
            <div class="hidden lg:flex max-w-container-max mx-auto px-gutter justify-around gap-12">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-4xl" data-icon="shield_person">shield_person</span>
                    <div>
                        <p class="font-label-md text-on-surface text-base">Campus Verified</p>
                        <p class="font-label-sm text-on-surface-variant">Safe meetups on campus</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-4xl" data-icon="payments">payments</span>
                    <div>
                        <p class="font-label-md text-on-surface text-base">Secure Escrow</p>
                        <p class="font-label-sm text-on-surface-variant">Pay when you receive</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-4xl" data-icon="groups">groups</span>
                    <div>
                        <p class="font-label-md text-on-surface text-base">Student Only</p>
                        <p class="font-label-sm text-on-surface-variant">Verified .edu.ng users</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-4xl" data-icon="rocket_launch">rocket_launch</span>
                    <div>
                        <p class="font-label-md text-on-surface text-base">Fast Deals</p>
                        <p class="font-label-sm text-on-surface-variant">Buy within 30 minutes</p>
                    </div>
                </div>
            </div>

            <!-- Mobile Marquee View -->
            <div class="lg:hidden flex overflow-hidden whitespace-nowrap">
                <div class="flex gap-12 animate-marquee min-w-full">
                    <!-- Original Set -->
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="material-symbols-outlined text-primary text-3xl" data-icon="shield_person">shield_person</span>
                        <div>
                            <p class="font-label-md text-on-surface text-sm">Campus Verified</p>
                            <p class="font-label-sm text-on-surface-variant text-[10px]">Safe meetups on campus</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="material-symbols-outlined text-primary text-3xl" data-icon="payments">payments</span>
                        <div>
                            <p class="font-label-md text-on-surface text-sm">Secure Escrow</p>
                            <p class="font-label-sm text-on-surface-variant text-[10px]">Pay when you receive</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="material-symbols-outlined text-primary text-3xl" data-icon="groups">groups</span>
                        <div>
                            <p class="font-label-md text-on-surface text-sm">Student Only</p>
                            <p class="font-label-sm text-on-surface-variant text-[10px]">Verified .edu.ng users</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="material-symbols-outlined text-primary text-3xl" data-icon="rocket_launch">rocket_launch</span>
                        <div>
                            <p class="font-label-md text-on-surface text-sm">Fast Deals</p>
                            <p class="font-label-sm text-on-surface-variant text-[10px]">Buy within 30 minutes</p>
                        </div>
                    </div>
                    <!-- Duplicate Set for Seamless Loop -->
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="material-symbols-outlined text-primary text-3xl" data-icon="shield_person">shield_person</span>
                        <div>
                            <p class="font-label-md text-on-surface text-sm">Campus Verified</p>
                            <p class="font-label-sm text-on-surface-variant text-[10px]">Safe meetups on campus</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="material-symbols-outlined text-primary text-3xl" data-icon="payments">payments</span>
                        <div>
                            <p class="font-label-md text-on-surface text-sm">Secure Escrow</p>
                            <p class="font-label-sm text-on-surface-variant text-[10px]">Pay when you receive</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="material-symbols-outlined text-primary text-3xl" data-icon="groups">groups</span>
                        <div>
                            <p class="font-label-md text-on-surface text-sm">Student Only</p>
                            <p class="font-label-sm text-on-surface-variant text-[10px]">Verified .edu.ng users</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="material-symbols-outlined text-primary text-3xl" data-icon="rocket_launch">rocket_launch</span>
                        <div>
                            <p class="font-label-md text-on-surface text-sm">Fast Deals</p>
                            <p class="font-label-sm text-on-surface-variant text-[10px]">Buy within 30 minutes</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Trending Categories (Asymmetric Bento Grid) -->
        <section class="py-16 lg:py-24 bg-surface">
            <div class="max-w-container-max mx-auto px-gutter">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
                    <div>
                        <h2 class="font-headline-lg text-3xl lg:text-headline-lg text-on-surface mb-2">Trending on Your Campus</h2>
                        <p class="font-body-md text-on-surface-variant">What students are buying right now at <span
                                class="text-primary font-bold">UNILAG</span></p>
                    </div>
                    <button class="text-primary font-label-md flex items-center gap-2 hover:underline">
                        View All Categories <span class="material-symbols-outlined"
                            data-icon="arrow_forward">arrow_forward</span>
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 md:grid-rows-2 gap-4 lg:gap-6 md:h-[600px]">
                    <!-- Large Feature -->
                    <div class="md:col-span-2 md:row-span-2 relative h-[300px] md:h-auto rounded-3xl overflow-hidden group cursor-pointer">
                        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            data-alt="A sleek modern laptop resting on a wooden campus desk next to a notebook and a cup of coffee. The setting is bright and academic with Naija Green accent colors in the surroundings, suggesting a high-performance student workspace with clear morning sunlight."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuD61eat29sq5Ws9RJE6M9J7zrAt5MKPYtqs06Hjh3VeAAa7fwZSNX-cP5DOJexfhBgUXpl8NvH6_Q5GGzhx9wu9rYyEHIfx8oDnM8oZm4ISrS0KgW8pRO1JtnF9J_iRRog8Kgke52TT4A7HVW65ByeGueNakK5srAMbIbGmUL3bp0nOcrRn1EZDDPdF0w6iWiW3Kw6WhnlS-MwrJICZYl8msfjdLynUWPMglpSqqAujiHREyXcMc5zgtvHwPqwj_92Ho_dl3WZ_-Ug" />
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex flex-col justify-end p-6 lg:p-8">
                            <span
                                class="bg-primary text-on-primary text-[10px] uppercase tracking-widest font-bold px-3 py-1 rounded-full w-fit mb-4">Most
                                Popular</span>
                            <h3 class="text-white font-headline-lg text-2xl lg:text-3xl mb-2">Laptops &amp; Gadgets</h3>
                            <p class="text-white/80 font-label-sm">Over 1,200 deals live now</p>
                        </div>
                    </div>
                    <!-- Side Top -->
                    <div class="md:col-span-2 relative h-[200px] md:h-auto rounded-3xl overflow-hidden group cursor-pointer">
                        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            data-alt="A stack of academic textbooks on a library table, with a soft-focus campus background showing students studying. The lighting is warm and intellectual, featuring earthy tones and vibrant green book covers that align with the Nigerian university vibe."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCehsQ61RgLbVd3DZkUveYUkyOMRnEQLBtVENFtliaL10WfAu2jFAQuHc2Zpyv4JXGu2z4HiwQUxJzafGYsYgwoa5n5Adsg83E0CRj2GRFB9DKrnv2hKbA7a5fw9JKmtNd3HsVRHPLtGNK4oT6MffPXIdGBqrxD8UhwPlT7a0IXh49b37VJUZD8Tz4a0WSaN9ZrVLsuO4k_BKl-TjHCRYp4G4ewRnoaFuh9hTBvd-ssNGKtP_dBPU87Rf5Xykwf19XmlNMZLjikkZo" />
                        <div
                            class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition-colors flex flex-col justify-center items-center">
                            <h3 class="text-white font-headline-md text-xl lg:text-2xl">Textbooks &amp; Handouts</h3>
                            <div
                                class="mt-4 bg-white/20 backdrop-blur-md px-4 py-2 rounded-xl text-white font-label-sm border border-white/30">
                                40% Off Resale
                            </div>
                        </div>
                    </div>
                    <!-- Side Bottom 1 -->
                    <div class="md:col-span-1 relative h-[200px] md:h-auto rounded-3xl overflow-hidden group cursor-pointer">
                        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            data-alt="A flat lay of stylish student fashion including a denim jacket, sneakers, and a backpack on a clean white surface with Naija Green leaf decorations. The aesthetic is clean, minimalist, and trendy, targeting a fashion-conscious Nigerian student demographic."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDcx_Iss4p6uSzU7w8uTNH1bq4mlxqbPDeivHhWiHfycGBsk2coAV6OOL9BGKs3KjAbvG3LAZu-YIv6mFLK-6ivoqXo9SZ86abUJVOqIgmJnVZKWXRC9TdPSQWZpb1JlD8f16P3Gs3p1xAnhwFmb9jY9qeTw_SqCOe8-DbP8WbtzRYxjUGCg42KjbcB42sinGdb0Fs46jZAWjrIBgGndRHAXUf3IwDW0IFo0qAHFz8GzlIUWs77KOKV4eufny_JpJQq0oCBtT2SkEI" />
                        <div class="absolute inset-0 bg-black/40 flex flex-col justify-end p-6">
                            <h3 class="text-white font-label-md text-lg">Fashion</h3>
                        </div>
                    </div>
                    <!-- Side Bottom 2 -->
                    <div class="md:col-span-1 relative h-[200px] md:h-auto rounded-3xl overflow-hidden group cursor-pointer">
                        <div
                            class="absolute inset-0 bg-secondary-container flex flex-col justify-center items-center p-6 text-center">
                            <span class="material-symbols-outlined text-4xl text-on-secondary-container mb-4"
                                data-icon="bed">bed</span>
                            <h3 class="text-on-secondary-container font-headline-md text-lg">Hostel Gear</h3>
                            <p class="text-on-secondary-container/70 font-label-sm mt-2">Fans, Fridges &amp; More</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- CTA Section -->
        <section class="py-16 lg:py-24 bg-primary overflow-hidden relative">
            <div class="absolute top-0 right-0 w-full lg:w-1/3 h-full opacity-5 lg:opacity-10 pointer-events-none">
                <span class="material-symbols-outlined text-[300px] lg:text-[400px]" data-icon="storefront">storefront</span>
            </div>
            <div class="max-w-container-max mx-auto px-gutter text-center relative z-10">
                <h2 class="font-display-lg text-3xl md:text-5xl lg:text-display-lg text-on-primary mb-8 max-w-3xl mx-auto leading-tight">
                    Making some <span class="text-secondary-fixed">extra cash</span> as a student has never been easier.
                </h2>
                <p class="font-body-lg text-body-lg text-on-primary-container mb-12 max-w-2xl mx-auto opacity-90 text-base md:text-lg lg:text-body-lg">
                    Join over 20,000 students across Nigeria who are selling their items on CampusMarket. Sign up with
                    your university email and start listing in 60 seconds.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="profile/product_upload.php"
                        class="bg-secondary-container text-on-secondary-container font-headline-md px-12 py-5 rounded-2xl hover:scale-105 transition-transform shadow-xl w-full sm:w-auto">
                        Start Selling Now
                    </a>
                    <button
                        class="bg-transparent border-2 border-on-primary text-on-primary font-headline-md px-12 py-5 rounded-2xl hover:bg-on-primary hover:text-primary transition-all w-full sm:w-auto">
                        Learn How it Works
                    </button>
                </div>
            </div>
        </section>
    </main>
    <?php 
    include "components/footer.php";
    ?>
</body>

</html>