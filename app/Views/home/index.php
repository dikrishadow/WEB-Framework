<!DOCTYPE html>
<html class="dark" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    <script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "primary": "#dc2626",
                    "secondary": "#991b1b",
                    "accent": "#ef4444",
                    "background-light": "#fef2f2",
                    "background-dark": "#1a0f0f",
                    "card-light": "#ffffff",
                    "card-dark": "#2a1a1a",
                },
                fontFamily: {
                    "display": ["Inter", "sans-serif"]
                },
                borderRadius: {
                    "DEFAULT": "0.5rem",
                    "lg": "1rem",
                    "xl": "1.5rem",
                    "full": "9999px"
                },
                animation: {
                    'fade-in': 'fadeIn 0.7s ease-out',
                    'slide-up': 'slideUp 0.7s ease-out',
                    'float': 'float 6s ease-in-out infinite',
                    'pop-in': 'popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275)',
                    'typewriter': 'typewriter 2s steps(20) 1s forwards, blink 0.8s infinite',
                    'pulse-glow': 'pulseGlow 2s ease-in-out infinite',
                },
                keyframes: {
                    fadeIn: {
                        '0%': { opacity: '0' },
                        '100%': { opacity: '1' },
                    },
                    slideUp: {
                        '0%': { transform: 'translateY(20px)', opacity: '0' },
                        '100%': { transform: 'translateY(0)', opacity: '1' },
                    },
                    popIn: {
                        '0%': { transform: 'scale(0.9) translateY(10px)', opacity: '0' },
                        '100%': { transform: 'scale(1) translateY(0)', opacity: '1' },
                    },
                    float: {
                        '0%, 100%': { transform: 'translateY(0)' },
                        '50%': { transform: 'translateY(-10px)' },
                    },
                    typewriter: {
                        '0%': { width: '0%', opacity: '1' },
                        '100%': { width: '100%', opacity: '1' }
                    },
                    blink: {
                        '0%, 100%': { borderColor: 'transparent' },
                        '50%': { borderColor: '#dc2626' }
                    },
                    pulseGlow: {
                        '0%, 100%': {
                            boxShadow: '0 0 5px rgba(220, 38, 38, 0.5)',
                            transform: 'scale(1)'
                        },
                        '50%': {
                            boxShadow: '0 0 20px rgba(220, 38, 38, 0.8)',
                            transform: 'scale(1.02)'
                        }
                    }
                }
            },
        },
    }
    </script>
    <style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL'0, 'wght'400, 'GRAD'0, 'opsz'24
    }

    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .dark ::-webkit-scrollbar-track {
        background: #2a1a1a;
    }

    ::-webkit-scrollbar-thumb {
        background: #dc2626;
        border-radius: 4px;
    }

    .dark ::-webkit-scrollbar-thumb {
        background: #991b1b;
    }

    .gradient-text {
        background: linear-gradient(90deg, #dc2626, #ef4444);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .blood-drip::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #dc2626, transparent);
        animation: drip 3s ease-in-out infinite;
    }

    @keyframes drip {
        0%, 100% {
            transform: scaleX(0);
            opacity: 0;
        }
        50% {
            transform: scaleX(1);
            opacity: 1;
        }
    }

    .typewriter {
        overflow: hidden;
        border-right: 3px solid #dc2626;
        white-space: nowrap;
        margin: 0 auto;
        animation: typewriter 2s steps(20) 1s forwards, blink 0.8s infinite;
        width: 0;
    }

    .megalodon-logo {
        filter: drop-shadow(0 0 10px rgba(220, 38, 38, 0.7));
        transition: all 0.3s ease;
    }

    .megalodon-logo:hover {
        filter: drop-shadow(0 0 20px rgba(220, 38, 38, 1));
        transform: scale(1.05);
    }

    .blood-pool {
        background: radial-gradient(circle, rgba(220, 38, 38, 0.1) 0%, rgba(26, 15, 15, 0) 70%);
    }

    .sharp-card {
        clip-path: polygon(0 0, 100% 0, 100% 85%, 95% 100%, 0 100%);
    }

    .photo-frame {
        position: relative;
        overflow: hidden;
        border: 4px solid #dc2626;
        box-shadow: 0 0 30px rgba(220, 38, 38, 0.3);
    }

    .photo-frame::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border: 2px solid rgba(255, 255, 255, 0.1);
        z-index: 2;
        pointer-events: none;
    }

    .photo-glow {
        box-shadow: 0 0 40px rgba(220, 38, 38, 0.4);
    }

    .profile-photo {
        transition: all 0.5s ease;
        object-fit: cover;
    }

    .profile-photo:hover {
        transform: scale(1.05);
    }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-gray-800 dark:text-gray-200 transition-colors duration-500 min-h-screen">
    <div class="relative flex min-h-screen w-full flex-col group/design-root overflow-x-hidden">
        <div class="absolute inset-0 overflow-hidden pointer-events-none blood-pool">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-primary/20 rounded-full blur-[100px] animate-pulse-glow"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-secondary/20 rounded-full blur-[100px] animate-pulse-glow" style="animation-delay: 1s;"></div>
            <div class="absolute top-20 left-1/4 w-2 h-20 bg-primary/30 rounded-full animate-bounce" style="animation-delay: 0.5s;"></div>
            <div class="absolute top-40 right-1/3 w-2 h-16 bg-primary/40 rounded-full animate-bounce" style="animation-delay: 1.2s;"></div>
        </div>

        <div class="layout-container flex h-full grow flex-col relative z-10">
            <header class="sticky top-0 z-50 flex items-center justify-between whitespace-nowrap border-b border-solid border-primary/20 px-4 sm:px-10 py-3 bg-background-light/90 dark:bg-background-dark/90 backdrop-blur-md transition-all duration-500 blood-drip">
                <div class="flex items-center gap-4">
                    <div class="size-10 text-primary animate-float megalodon-logo">
                        <svg viewBox="0 0 100 100" fill="currentColor">
                            <path d="M30,50 Q50,30 70,50 Q50,70 30,50 Z" fill="currentColor"/>
                            <path d="M70,50 L85,45 L80,55 L70,50 Z" fill="currentColor"/>
                            <path d="M50,30 L55,15 L60,30 L50,30 Z" fill="currentColor"/>
                            <path d="M35,50 L30,45 L32,50 L30,55 Z" fill="currentColor"/>
                            <path d="M40,50 L35,45 L37,50 L35,55 Z" fill="currentColor"/>
                            <path d="M45,50 L40,45 L42,50 L40,55 Z" fill="currentColor"/>
                            <circle cx="60" cy="45" r="3" fill="#1a0f0f"/>
                        </svg>
                    </div>
                    <h2 class="text-gray-900 dark:text-white text-xl font-extrabold leading-tight tracking-[-0.015em] transition-colors blood-drip">
                        <?= $about['name'] ?></h2>
                </div>
                <div class="hidden md:flex flex-1 justify-end gap-10 items-center">
                    <div class="flex items-center gap-9">
                        <a class="text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary text-sm font-semibold leading-normal transition-all duration-300 relative after:content-[''] after:absolute after:w-0 after:h-[2px] after:bg-primary after:left-0 after:-bottom-2 after:transition-all after:duration-300 hover:after:w-full"
                            href="#home">Beranda</a>
                        <a class="text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary text-sm font-semibold leading-normal transition-all duration-300 relative after:content-[''] after:absolute after:w-0 after:h-[2px] after:bg-primary after:left-0 after:-bottom-2 after:transition-all after:duration-300 hover:after:w-full"
                            href="#projects">Proyek</a>
                        <a class="text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary text-sm font-semibold leading-normal transition-all duration-300 relative after:content-[''] after:absolute after:w-0 after:h-[2px] after:bg-primary after:left-0 after:-bottom-2 after:transition-all after:duration-300 hover:after:w-full"
                            href="#about">Tentang</a>
                        <a class="text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary text-sm font-semibold leading-normal transition-all duration-300 relative after:content-[''] after:absolute after:w-0 after:h-[2px] after:bg-primary after:left-0 after:-bottom-2 after:transition-all after:duration-300 hover:after:w-full"
                            href="#contact">Kontak</a>
                    </div>
                    <div class="flex gap-2 items-center">
                        <button id="theme-toggle"
                            class="flex size-10 items-center justify-center rounded-lg bg-gray-200/50 dark:bg-white/10 text-gray-800 dark:text-white transition-all duration-300 hover:bg-primary/20 dark:hover:bg-primary/30 hover:shadow-md hover:shadow-primary/20">
                            <span class="material-symbols-outlined text-xl">brightness_4</span>
                        </button>
                    </div>
                </div>
                <button id="mobile-menu-button"
                    class="md:hidden flex items-center justify-center p-2 rounded-lg bg-gray-200/50 dark:bg-white/10 hover:bg-primary/20 dark:hover:bg-primary/30 transition-all duration-300">
                    <span class="material-symbols-outlined text-2xl text-gray-800 dark:text-white">menu</span>
                </button>
            </header>

            <div id="mobile-menu-overlay" class="fixed inset-0 z-40 bg-black/50 hidden transition-opacity duration-300"
                onclick="toggleMobileMenu()">
            </div>

            <div id="mobile-menu"
                class="fixed top-0 right-0 z-50 w-64 h-full bg-background-light dark:bg-card-dark shadow-2xl transform translate-x-full transition-transform duration-300 md:hidden p-6 flex flex-col space-y-4 sharp-card">
                <button class="self-end p-2" onclick="toggleMobileMenu()">
                    <span class="material-symbols-outlined text-3xl">close</span>
                </button>
                <a class="text-gray-800 dark:text-gray-200 hover:text-primary text-lg font-medium blood-drip" href="#home"
                    onclick="toggleMobileMenu()">Beranda</a>
                <a class="text-gray-800 dark:text-gray-200 hover:text-primary text-lg font-medium blood-drip" href="#projects"
                    onclick="toggleMobileMenu()">Proyek</a>
                <a class="text-gray-800 dark:text-gray-200 hover:text-primary text-lg font-medium blood-drip" href="#about"
                    onclick="toggleMobileMenu()">Tentang</a>
                <a class="text-gray-800 dark:text-gray-200 hover:text-primary text-lg font-medium blood-drip" href="#contact"
                    onclick="toggleMobileMenu()">Kontak</a>
                <button id="mobile-theme-toggle"
                    class="flex items-center gap-3 py-2 px-4 rounded-lg bg-gray-200/50 dark:bg-white/10 text-gray-800 dark:text-white transition-all duration-300 hover:bg-primary/20 dark:hover:bg-primary/30">
                    <span class="material-symbols-outlined text-xl">brightness_4</span>
                    Ganti Tema
                </button>
            </div>

            <main class="flex-1">
                <div class="flex justify-center py-5 sm:px-10 md:px-20 lg:px-40">
                    <div class="flex flex-col max-w-5xl flex-1">
                        <section class="@container py-16 sm:py-24 animate-fade-in" id="home">
                            <div class="flex flex-col-reverse gap-10 px-4 py-10 @[864px]:flex-row @[864px]:gap-16 items-center">
                                <div class="flex flex-col gap-6 text-center @[864px]:text-left @[864px]:justify-center animate-slide-up w-full @[864px]:w-3/5">
                                    <div class="flex flex-col gap-3">
                                        <p class="text-primary text-lg font-semibold tracking-wider blood-drip">Halo, Saya</p>
                                        <h1 class="text-gray-900 dark:text-white text-5xl font-black leading-tight tracking-[-0.033em] @[480px]:text-6xl">
                                            <span class="gradient-text typewriter">Dikriana</span>
                                            <br class="hidden @[480px]:block">
                                            <span class="blood-drip"><?= $about['title'] ?></span>
                                        </h1>
                                        <h2 class="text-gray-600 dark:text-gray-300 text-lg font-normal leading-relaxed @[480px]:text-xl blood-drip">
                                            Predator Digital di Samudera Teknologi</h2>
                                    </div>
                                    <div class="flex-wrap gap-4 flex justify-center @[864px]:justify-start pt-4">
                                        <a href="#projects"
                                            class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary text-white text-base font-bold tracking-[0.015em] hover:bg-opacity-95 transition-all duration-300 hover:shadow-xl hover:shadow-primary/30 group relative z-0 sharp-card">
                                            <span class="relative z-10 truncate">Jelajahi Proyek</span>
                                            <div class="absolute inset-0 bg-gradient-to-r from-primary to-accent transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500 z-0">
                                            </div>
                                        </a>
                                        <button onclick="openGmail()"
                                            class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 border border-primary text-primary text-base font-bold tracking-[0.015em] hover:bg-primary hover:text-white transition-all duration-300 hover:shadow-xl hover:shadow-primary/30 sharp-card">
                                            <span class="truncate">Kirim Email</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="w-full mx-auto max-w-sm @[864px]:max-w-none @[864px]:w-2/5 aspect-square relative group overflow-hidden shadow-2xl transition-all duration-500 hover:scale-[1.02] animate-pop-in photo-frame rounded-2xl photo-glow">
                                    <img src="assets/images/saya1.jpg" alt="Foto Profil Dikriana" 
                                         class="w-full h-full profile-photo object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-2xl flex items-end p-6">
                                        <p class="text-white text-lg font-bold transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                            <?= $about['name'] ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <hr class="border-primary/20 mx-4" />

                        <section class="py-16 sm:py-24 animate-fade-in" id="projects">
                            <h2 class="text-gray-900 dark:text-white text-4xl font-extrabold tracking-[-0.015em] px-4 pb-8 pt-5 text-center blood-drip">
                                Hasil Project</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 px-4">
                                <?php foreach ($portfolios as $index => $portfolio): ?>
                                <div class="bg-card-light dark:bg-card-dark rounded-xl overflow-hidden shadow-lg dark:shadow-black/30 transition-all duration-500 hover:shadow-2xl hover:shadow-primary/20 hover:-translate-y-2 group animate-slide-up sharp-card"
                                    style="animation-delay: <?= $index * 0.1 ?>s;">
                                    <div class="w-full bg-center bg-no-repeat aspect-[4/3] bg-cover relative overflow-hidden cursor-pointer"
                                        onclick="showProjectDetails(<?= htmlspecialchars(json_encode($portfolio)) ?>)"
                                        data-alt="Screenshot of <?= $portfolio['title'] ?>"
                                        style='background-image: url("<?= $portfolio['image_url'] ?>")'>
                                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                            <div class="flex gap-4">
                                                <button class="bg-white/90 text-gray-900 rounded-full p-3 backdrop-blur-sm hover:bg-primary hover:text-white transition-all duration-300 transform hover:scale-110 shadow-lg">
                                                    <span class="material-symbols-outlined">info</span>
                                                </button>
                                                <?php if (!empty($portfolio['live_demo_url'])): ?>
                                                <a href="<?= $portfolio['live_demo_url'] ?>" target="_blank"
                                                    class="bg-white/90 text-gray-900 rounded-full p-3 backdrop-blur-sm hover:bg-primary hover:text-white transition-all duration-300 transform hover:scale-110 shadow-lg">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-6 flex flex-col gap-3">
                                        <p class="text-gray-900 dark:text-white text-xl font-bold tracking-[-0.015em] group-hover:text-primary transition-colors duration-300 blood-drip">
                                            <?= $portfolio['title'] ?></p>
                                        <p class="text-gray-600 dark:text-gray-300 text-sm line-clamp-2 min-h-[40px]">
                                            <?= $portfolio['description'] ?></p>
                                        <div class="flex flex-wrap gap-2 pt-2 min-h-[40px]">
                                            <?php if (is_array($portfolio['technologies'])): ?>
                                            <?php foreach (array_slice($portfolio['technologies'], 0, 3) as $tech): ?>
                                            <span class="text-xs font-semibold px-3 py-1 bg-primary/10 text-primary rounded-full transition-all duration-300 hover:bg-primary/20 hover:scale-105"><?= $tech ?></span>
                                            <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                        <button onclick="showProjectDetails(<?= htmlspecialchars(json_encode($portfolio)) ?>)"
                                            class="flex items-center justify-center overflow-hidden rounded-lg h-10 px-4 mt-2 bg-primary/10 text-primary text-sm font-medium leading-normal hover:bg-primary hover:text-white transition-all duration-300 hover:shadow-lg hover:scale-[1.02] sharp-card">
                                            <span class="truncate">Serang Detail</span>
                                        </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </section>

                        <hr class="border-primary/20 mx-4" />

                        <section class="py-16 sm:py-24 animate-fade-in" id="about">
                            <h2 class="text-gray-900 dark:text-white text-4xl font-extrabold tracking-[-0.015em] px-4 pb-8 pt-5 text-center md:text-left blood-drip">
                                Tentang Saya</h2>
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-12 px-4 items-center">
                                <div class="md:col-span-2 order-2 md:order-1">
                                    <div class="w-full max-w-sm mx-auto md:max-w-none aspect-square relative rounded-2xl shadow-2xl dark:shadow-black/40 transition-all duration-500 hover:shadow-primary/30 hover:scale-[1.02] overflow-hidden photo-frame photo-glow">
                                        <img src="/assets/images/saya2.jpg" alt="Foto Profil Dikriana" 
                                             class="w-full h-full profile-photo object-cover">
                                        <div class="absolute inset-0 bg-gradient-to-br from-primary/10 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                                            <p class="text-white text-lg font-bold transform translate-y-4 hover:translate-y-0 transition-transform duration-500">
                                                <?= $about['name'] ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="md:col-span-3 flex flex-col gap-8 order-1 md:order-2 animate-slide-up">
                                    <p class="text-gray-600 dark:text-gray-300 text-lg leading-relaxed blood-drip">
                                        <?= $about['description'] ?>
                                    </p>
                                    <div class="flex flex-col gap-4 p-5 bg-card-light/50 dark:bg-white/5 rounded-xl border border-primary/20 sharp-card">
                                        <h3 class="text-gray-900 dark:text-white text-xl font-bold border-b border-primary/20 pb-2 blood-drip">
                                            Senjata Mematikan</h3>
                                        <div class="flex flex-wrap gap-3">
                                            <?php if (!empty($skills)): ?>
                                            <?php foreach ($skills as $skill): ?>
                                            <span class="text-sm font-medium px-4 py-2 bg-primary/20 text-primary rounded-full shadow-md transition-all duration-300 hover:bg-primary hover:text-white hover:scale-105 transform hover:-rotate-1 sharp-card"><?= $skill['skill_name'] ?></span>
                                            <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <a href="<?= $about['resume_url'] ?>" download
                                        class="flex max-w-sm cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-5 bg-primary text-white text-base font-bold tracking-[0.015em] hover:bg-opacity-90 transition-all duration-300 hover:shadow-xl hover:shadow-primary/30 group relative z-0 mt-4 sharp-card">
                                        <span class="material-symbols-outlined text-xl mr-2">download</span>
                                        <span class="relative z-10 truncate">Unduh Portofolio</span>
                                        <div class="absolute inset-0 bg-gradient-to-r from-primary to-accent transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500 z-0">
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </section>

                        <hr class="border-primary/20 mx-4" />

                        <section class="py-16 sm:py-24 animate-fade-in" id="contact">
                            <h2 class="text-gray-900 dark:text-white text-4xl font-extrabold tracking-[-0.015em] px-4 pb-8 pt-5 text-center blood-drip">
                                Kontak dan Pesan</h2>
                            
                            <?php if (session()->getFlashdata('success')): ?>
                            <div class="max-w-2xl mx-auto px-4 mb-6">
                                <div class="bg-green-100 text-green-800 border border-green-200 p-4 rounded-lg sharp-card">
                                    <div class="flex items-center">
                                        <span class="material-symbols-outlined mr-2">check_circle</span>
                                        <?= session()->getFlashdata('success') ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (session()->getFlashdata('error')): ?>
                            <div class="max-w-2xl mx-auto px-4 mb-6">
                                <div class="bg-red-100 text-red-800 border border-red-200 p-4 rounded-lg sharp-card">
                                    <div class="flex items-center">
                                        <span class="material-symbols-outlined mr-2">error</span>
                                        <?= session()->getFlashdata('error') ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="max-w-4xl mx-auto px-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="bg-card-light dark:bg-card-dark p-8 rounded-xl shadow-lg sharp-card">
                                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 blood-drip">Hubungi</h3>
                                        <div class="space-y-6">
                                            <div class="flex items-start gap-4">
                                                <div class="bg-primary/10 p-3 rounded-full">
                                                    <span class="material-symbols-outlined text-primary text-xl">mail</span>
                                                </div>
                                                <div>
                                                    <h4 class="font-semibold text-gray-900 dark:text-white">Email</h4>
                                                    <p class="text-gray-600 dark:text-gray-300"><?= $about['email'] ?></p>
                                                    <button onclick="openGmail()" class="text-primary hover:underline text-sm mt-1 inline-block blood-drip">
                                                        Kirim Gmail
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-card-light dark:bg-card-dark p-8 rounded-xl shadow-lg sharp-card">
                                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 blood-drip">Kirim Pesan Cepat</h3>
                                        <form method="POST" action="<?= site_url('contact/submit') ?>" class="space-y-4">
                                            <?= csrf_field() ?>
                                            <div>
                                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama *</label>
                                                <input type="text" id="name" name="name" required
                                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 sharp-card"
                                                    placeholder="Masukkan nama Anda">
                                            </div>
                                            <div>
                                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email *</label>
                                                <input type="email" id="email" name="email" required
                                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 sharp-card"
                                                    placeholder="nama@email.com">
                                            </div>
                                            <div>
                                                <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Subjek</label>
                                                <input type="text" id="subject" name="subject"
                                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 sharp-card"
                                                    placeholder="Subjek pesan">
                                            </div>
                                            <div>
                                                <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pesan *</label>
                                                <textarea id="message" name="message" rows="4" required
                                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 sharp-card"
                                                    placeholder="Tulis pesan Anda di sini..."></textarea>
                                            </div>
                                            <button type="submit"
                                                class="w-full flex items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary text-white text-base font-bold tracking-[0.015em] hover:bg-opacity-95 transition-all duration-300 hover:shadow-xl hover:shadow-primary/30 group relative z-0 sharp-card">
                                                <span class="relative z-10 truncate">Kirim Pesan</span>
                                                <div class="absolute inset-0 bg-gradient-to-r from-primary to-accent transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500 z-0">
                                                </div>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </section>

                    </div>
                </div>
                <footer class="bg-card-light dark:bg-card-dark border-t border-primary/20 mt-10 shadow-inner">
                    <div class="max-w-5xl mx-auto py-8 px-4 sm:px-10 md:px-20 lg:px-40 flex flex-col sm:flex-row justify-between items-center gap-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400 blood-drip">© 2024 <?= $about['name'] ?>. Semua mangsa dilindungi.</p>
                        <div class="flex gap-6">
                            <a class="text-gray-500 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition-all duration-300 hover:scale-110"
                                href="<?= $about['github_url'] ?>" target="_blank" aria-label="GitHub">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-6 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.626 0-12 5.374-12 12 0 5.373 3.43 9.366 8.257 10.842.602.11.82-.26.82-.577v-1.996c-3.337.725-4.041-1.579-4.041-1.579-.544-1.385-1.327-1.751-1.327-1.751-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.835 2.809 1.305 3.495.999.108-.77.422-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.31.469-2.381 1.236-3.22-.124-.304-.536-1.521.117-3.176 0 0 1.008-.322 3.301 1.23A11.089 11.089 0 0112 5.82c1.025 0 2.05.136 3.013.407 2.292-1.552 3.3-1.23 3.3-1.23.653 1.655.241 2.872.118 3.176.767.839 1.235 1.91 1.235 3.22 0 4.587-2.807 5.621-5.474 5.918.432.37.817 1.103.817 2.223v3.293c0 .319.219.692.824.576C20.57 21.36 24 17.366 24 12 24 5.374 18.626 0 12 0z" />
                                </svg>
                            </a>
                            <a class="text-gray-500 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition-all duration-300 hover:scale-110"
                                href="<?= $about['linkedin_url'] ?>" target="_blank" aria-label="LinkedIn">
                                <span class="material-symbols-outlined text-2xl">business_center</span>
                            </a>
                            <button onclick="openGmail()" class="text-gray-500 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition-all duration-300 hover:scale-110"
                                aria-label="Email">
                                <span class="material-symbols-outlined text-2xl">alternate_email</span>
                            </button>
                        </div>
                    </div>
                </footer>
            </main>
        </div>
    </div>

    <!-- Modal Project Details -->
    <div id="project-detail-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-sm transition-opacity duration-300 opacity-0" onclick="hideProjectDetails()">
        <div class="bg-card-light dark:bg-card-dark rounded-xl shadow-2xl w-full max-w-2xl transform scale-95 transition-all duration-300 animate-pop-in sharp-card" onclick="event.stopPropagation()">
            <div class="p-6 sm:p-8">
                <div class="flex justify-between items-start border-b border-primary/20 pb-4 mb-4">
                    <h3 id="modal-title" class="text-2xl font-bold text-gray-900 dark:text-white blood-drip">Project Title</h3>
                    <button onclick="hideProjectDetails()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors">
                        <span class="material-symbols-outlined text-3xl">close</span>
                    </button>
                </div>
                <div id="modal-content" class="space-y-4 max-h-[70vh] overflow-y-auto pr-2">
                    <img id="modal-image" src="" alt="Project Screenshot" class="w-full rounded-lg aspect-video object-cover mb-4 border border-primary/20" />
                    <p id="modal-description" class="text-gray-700 dark:text-gray-300 text-base leading-relaxed"></p>
                    <div class="pt-2">
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 blood-drip">Teknologi yang Digunakan</h4>
                        <div id="modal-technologies" class="flex flex-wrap gap-2"></div>
                    </div>
                    <div class="flex gap-4 pt-4 border-t border-primary/20 mt-6">
                        <a id="modal-live-demo-link" href="#" target="_blank" class="flex-1 flex items-center justify-center rounded-lg h-10 px-4 bg-primary text-white text-sm font-medium hover:bg-opacity-90 transition-all duration-300 hover:shadow-lg sharp-card">
                            <span class="material-symbols-outlined text-xl mr-2">visibility</span>
                            Live Demo
                        </a>
                        <a id="modal-github-link" href="#" target="_blank" class="flex-1 flex items-center justify-center rounded-lg h-10 px-4 bg-gray-200 dark:bg-white/10 text-gray-800 dark:text-white text-sm font-medium hover:bg-primary/20 dark:hover:bg-primary/30 transition-all duration-300 hover:shadow-lg sharp-card">
                            <span class="material-symbols-outlined text-xl mr-2">code</span>
                            Source Code
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Data proyek
    const project1 = {
        title: "Sistem Manajemen Inventaris",
        description: "Sistem manajemen inventaris berbasis web dengan fitur pelacakan stok real-time, laporan analitik, dan notifikasi stok rendah. Sistem ini membantu bisnis mengoptimalkan pengelolaan inventaris mereka dengan antarmuka yang intuitif dan mudah digunakan.",
        technologies: ["Laravel", "Vue.js", "MySQL", "Bootstrap", "REST API"],
        image_url: "https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80",
        live_demo_url: "#",
        github_url: "#"
    };

    const project2 = {
        title: "Platform E-Commerce", 
        description: "Platform e-commerce lengkap dengan sistem pembayaran terintegrasi, manajemen produk, keranjang belanja, dan dashboard admin. Mendukung berbagai metode pembayaran dan memiliki sistem rekomendasi produk yang cerdas.",
        technologies: ["React", "Node.js", "MongoDB", "Express.js", "Stripe API"],
        image_url: "https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80",
        live_demo_url: "#",
        github_url: "#"
    };

    const project3 = {
        title: "Aplikasi Manajemen Tugas",
        description: "Aplikasi produktivitas dengan fitur kolaborasi tim, pelacakan waktu, integrasi kalender, dan papan Kanban. Memungkinkan tim untuk mengatur proyek, menetapkan tugas, dan melacak kemajuan secara real-time.",
        technologies: ["JavaScript", "Express.js", "PostgreSQL", "Socket.io", "JWT"],
        image_url: "https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1139&q=80",
        live_demo_url: "#",
        github_url: "#"
    };

    // Fungsi untuk membuka Gmail
    function openGmail() {
        const email = '<?= $about['email'] ?>';
        const subject = 'Hubungan dari Portfolio <?= $about['name'] ?>';
        const body = 'Halo <?= $about['name'] ?>,\n\nSaya tertarik untuk berhubungan dengan Anda setelah melihat portfolio Anda.\n\nSalam,\n[Nama Anda]';
        
        const gmailUrl = `https://mail.google.com/mail/?view=cm&fs=1&to=${email}&su=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
        window.open(gmailUrl, '_blank');
    }

    // Dark/Light Mode Toggle
    const themeToggle = document.getElementById('theme-toggle');
    const mobileThemeToggle = document.getElementById('mobile-theme-toggle');
    const html = document.documentElement;

    function updateThemeIcon(isDark) {
        const iconName = isDark ? 'light_mode' : 'dark_mode';
        themeToggle.querySelector('.material-symbols-outlined').textContent = iconName;
        mobileThemeToggle.querySelector('.material-symbols-outlined').textContent = iconName;
    }

    function toggleDarkMode() {
        html.classList.toggle('dark');
        const isDark = html.classList.contains('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        updateThemeIcon(isDark);
    }

    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        html.classList.add('dark');
        updateThemeIcon(true);
    } else {
        html.classList.remove('dark');
        updateThemeIcon(false);
    }

    themeToggle.addEventListener('click', toggleDarkMode);
    mobileThemeToggle.addEventListener('click', toggleDarkMode);

    // Mobile Menu Functionality
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');

    function toggleMobileMenu() {
        const isMenuOpen = mobileMenu.classList.contains('translate-x-0');
        if (isMenuOpen) {
            mobileMenu.classList.remove('translate-x-0');
            mobileMenu.classList.add('translate-x-full');
            mobileMenuOverlay.classList.remove('opacity-100', 'block');
            mobileMenuOverlay.classList.add('opacity-0', 'hidden');
            document.body.style.overflow = '';
        } else {
            mobileMenu.classList.remove('translate-x-full');
            mobileMenu.classList.add('translate-x-0');
            mobileMenuOverlay.classList.remove('hidden', 'opacity-0');
            mobileMenuOverlay.classList.add('block');
            setTimeout(() => mobileMenuOverlay.classList.add('opacity-100'), 10);
            document.body.style.overflow = 'hidden';
        }
    }

    document.getElementById('mobile-menu-button').addEventListener('click', toggleMobileMenu);

    // Project Detail Modal
    const modal = document.getElementById('project-detail-modal');
    const modalTitle = document.getElementById('modal-title');
    const modalDescription = document.getElementById('modal-description');
    const modalTechnologies = document.getElementById('modal-technologies');
    const modalImage = document.getElementById('modal-image');
    const modalLiveDemoLink = document.getElementById('modal-live-demo-link');
    const modalGithubLink = document.getElementById('modal-github-link');
    const modalContent = modal.querySelector('.max-w-2xl');

    function showProjectDetails(project) {
        modalTitle.textContent = project.title;
        modalDescription.textContent = project.description;
        modalImage.src = project.image_url;

        modalTechnologies.innerHTML = '';
        if (Array.isArray(project.technologies)) {
            project.technologies.forEach(tech => {
                const span = document.createElement('span');
                span.className = 'text-sm font-medium px-3 py-1 bg-primary/20 text-primary rounded-full';
                span.textContent = tech;
                modalTechnologies.appendChild(span);
            });
        }

        if (project.live_demo_url) {
            modalLiveDemoLink.href = project.live_demo_url;
            modalLiveDemoLink.classList.remove('hidden');
        } else {
            modalLiveDemoLink.classList.add('hidden');
        }

        if (project.github_url) {
            modalGithubLink.href = project.github_url;
            modalGithubLink.classList.remove('hidden');
        } else {
            modalGithubLink.classList.add('hidden');
        }

        modal.classList.remove('hidden', 'opacity-0');
        modalContent.classList.remove('scale-95');
        setTimeout(() => {
            modal.classList.add('opacity-100');
            modalContent.classList.add('scale-100');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function hideProjectDetails() {
        modal.classList.remove('opacity-100');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 300);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            hideProjectDetails();
        }
    });
    </script>
</body>
</html>