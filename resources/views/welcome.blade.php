<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sekar Tanjung Maulidia | Backend Developer & Automation Specialist</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="Portofolio Profesional Sekar Tanjung Maulidia - Mahasiswa Sistem Informasi asal Cirebon yang berfokus pada Backend Development, Database Management, dan Workflow Automation.">
    <meta name="keywords" content="Sekar Tanjung Maulidia, Sekar Cirebon, Backend Developer Cirebon, Database Management, n8n, Automation Specialist, Laravel, MySQL, Sistem Informasi">
    <meta name="author" content="Sekar Tanjung Maulidia">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Config Customization -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#020617', // Slate 950
                            card: '#0f172a', // Slate 900
                            border: '#1e293b', // Slate 800
                            emerald: '#10b981', // Emerald 500
                            cyan: '#06b6d4', // Cyan 500
                        }
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                        mono: ['Fira Code', 'monospace'],
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'spin-slow': 'spin 12s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Custom Scrollbar & General Styling -->
    <style>
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #020617;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #10b981;
        }
        .glass-panel {
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glass-panel-hover:hover {
            border: 1px solid rgba(16, 185, 129, 0.2);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.1);
        }
        .glow-cyan {
            box-shadow: 0 0 30px rgba(6, 182, 212, 0.15);
        }
        .glow-emerald {
            box-shadow: 0 0 30px rgba(16, 185, 129, 0.15);
        }
        @keyframes blink {
            50% { opacity: 0; }
        }
        .cursor-blink::after {
            content: '|';
            animation: blink 1s step-start infinite;
            color: #10b981;
        }
    </style>
</head>
<body class="bg-brand-dark text-slate-100 font-sans selection:bg-brand-emerald selection:text-brand-dark min-h-screen relative overflow-x-hidden">

    <!-- Background Grid & Glowing Orbs -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#0f172a_1px,transparent_1px),linear-gradient(to_bottom,#0f172a_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] -z-10 opacity-70"></div>
    <div class="absolute top-[20%] left-[-10%] w-[300px] md:w-[600px] h-[300px] md:h-[600px] rounded-full bg-brand-cyan/10 blur-[100px] md:blur-[180px] -z-10 animate-pulse-slow"></div>
    <div class="absolute top-[60%] right-[-10%] w-[250px] md:w-[500px] h-[250px] md:h-[500px] rounded-full bg-brand-emerald/10 blur-[100px] md:blur-[150px] -z-10 animate-pulse-slow" style="animation-delay: 2s;"></div>

    <!-- Navigation Header -->
    <header class="fixed top-0 left-0 w-full z-50 transition-all duration-300" id="main-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                <!-- Logo -->
                <a href="#home" class="flex items-center space-x-2 text-xl font-bold tracking-tight">
                    <span class="text-brand-emerald">&lt;</span>
                    <span>Sekar.T</span>
                    <span class="text-brand-cyan">/&gt;</span>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="nav-link text-sm font-medium text-slate-300 hover:text-brand-emerald transition-colors">Home</a>
                    <a href="#about" class="nav-link text-sm font-medium text-slate-300 hover:text-brand-emerald transition-colors">About</a>
                    <a href="#skills" class="nav-link text-sm font-medium text-slate-300 hover:text-brand-emerald transition-colors">Skills</a>
                    <a href="#projects" class="nav-link text-sm font-medium text-slate-300 hover:text-brand-emerald transition-colors">Projects</a>
                    <a href="#contact" class="nav-link text-sm font-medium text-slate-300 hover:text-brand-emerald transition-colors">Contact</a>
                </nav>

                <!-- CTA Button -->
                <div class="hidden md:block">
                    <a href="mailto:jeonskr9@gmail.com" class="inline-flex items-center justify-center px-4 py-2 text-xs font-semibold rounded-md border border-brand-emerald/30 text-brand-emerald bg-brand-emerald/5 hover:bg-brand-emerald/10 hover:border-brand-emerald transition-all duration-200 glow-emerald">
                        Hubungi Saya
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" aria-label="Toggle Menu" class="p-2 rounded-md text-slate-400 hover:text-brand-emerald focus:outline-none transition-colors">
                        <i data-lucide="menu" class="w-6 h-6" id="menu-icon"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Nav Menu -->
        <div id="mobile-menu" class="hidden md:hidden glass-panel border-b border-brand-border/60 transition-all duration-300 opacity-0 transform -translate-y-4">
            <div class="px-2 pt-2 pb-4 space-y-1 sm:px-3">
                <a href="#home" class="mobile-nav-link block px-3 py-2.5 rounded-md text-base font-medium text-slate-300 hover:text-brand-emerald hover:bg-slate-900/50 transition-all">Home</a>
                <a href="#about" class="mobile-nav-link block px-3 py-2.5 rounded-md text-base font-medium text-slate-300 hover:text-brand-emerald hover:bg-slate-900/50 transition-all">About</a>
                <a href="#skills" class="mobile-nav-link block px-3 py-2.5 rounded-md text-base font-medium text-slate-300 hover:text-brand-emerald hover:bg-slate-900/50 transition-all">Skills</a>
                <a href="#projects" class="mobile-nav-link block px-3 py-2.5 rounded-md text-base font-medium text-slate-300 hover:text-brand-emerald hover:bg-slate-900/50 transition-all">Projects</a>
                <a href="#contact" class="mobile-nav-link block px-3 py-2.5 rounded-md text-base font-medium text-slate-300 hover:text-brand-emerald hover:bg-slate-900/50 transition-all">Contact</a>
                <div class="pt-4 pb-2 border-t border-brand-border/30 px-3">
                    <a href="mailto:jeonskr9@gmail.com" class="flex items-center justify-center w-full px-4 py-2.5 text-sm font-semibold rounded-md border border-brand-emerald text-brand-emerald bg-brand-emerald/10">
                        Hubungi Saya
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16 space-y-24 md:space-y-32">

        <!-- 1. Hero Section -->
        <section id="home" class="min-h-[calc(100vh-120px)] flex flex-col justify-center py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Hero Text -->
                <div class="lg:col-span-7 space-y-6 text-left order-2 lg:order-1">
                    <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full glass-panel text-xs text-brand-emerald font-semibold border border-brand-emerald/20">
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-emerald opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-emerald"></span>
                        </span>
                        <span>Mahasiswa Sistem Informasi</span>
                    </div>

                    <div class="space-y-2">
                        <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold tracking-tight text-white leading-tight">
                            Sekar Tanjung Maulidia
                        </h1>
                        <h2 class="text-xl sm:text-2xl md:text-3xl font-semibold text-transparent bg-clip-text bg-gradient-to-r from-brand-emerald via-emerald-400 to-brand-cyan">
                            Backend Developer & Automation Specialist
                        </h2>
                        <div class="flex items-center space-x-2 text-slate-400 font-medium text-sm sm:text-base pt-1">
                            <span>📍</span>
                            <span>Kota Cirebon, Indonesia</span>
                        </div>
                    </div>

                    <p class="text-base sm:text-lg text-slate-400 max-w-xl leading-relaxed">
                        Menjembatani proses bisnis dengan solusi teknologi yang andal melalui arsitektur server yang efisien, manajemen data yang aman, dan otomatisasi alur kerja tanpa hambatan.
                    </p>

                    <!-- Technical Sub-Headline Typewriter -->
                    <div class="text-slate-500 font-mono text-xs sm:text-sm h-5">
                        <span id="typing-text" class="cursor-blink"></span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-2">
                        <a href="#projects" class="inline-flex items-center justify-center px-6 py-3 rounded-lg text-sm font-semibold text-brand-dark bg-brand-emerald hover:bg-emerald-400 transition-all duration-200 transform hover:-translate-y-0.5 shadow-lg shadow-brand-emerald/25">
                            <span>Lihat Proyek</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 ml-2"></i>
                        </a>
                        <a href="#contact" class="inline-flex items-center justify-center px-6 py-3 rounded-lg text-sm font-semibold text-slate-300 hover:text-white glass-panel border border-brand-border hover:border-slate-700 transition-all duration-200 transform hover:-translate-y-0.5">
                            <span>Hubungi Saya</span>
                            <i data-lucide="mail" class="w-4 h-4 ml-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Hero Visual (Profile Photo & Floating Badges) -->
                <div class="lg:col-span-5 flex justify-center order-1 lg:order-2">
                    <div class="relative w-64 h-64 sm:w-80 sm:h-80 md:w-96 md:h-96 flex items-center justify-center">
                        <!-- Outer animated border rings -->
                        <div class="absolute inset-0 rounded-full border-2 border-dashed border-brand-cyan/20 animate-spin-slow"></div>
                        <div class="absolute inset-4 rounded-full border border-brand-emerald/30 animate-pulse-slow"></div>
                        
                        <!-- Glowing backdrop orb -->
                        <div class="absolute inset-8 rounded-full bg-gradient-to-tr from-brand-cyan/20 to-brand-emerald/20 blur-md"></div>

                        <!-- Main Profile Photo Frame -->
                        <div class="relative w-48 h-48 sm:w-60 sm:h-60 md:w-72 md:h-72 rounded-full overflow-hidden border-4 border-brand-border glass-panel glow-emerald flex items-center justify-center bg-slate-900 group">
                            <!-- MASUKKAN LINK FOTO KAMU DI SINI -->
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=600" alt="Sekar Tanjung Maulidia" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        </div>

                        <!-- Floating Badges -->
                        <div class="absolute top-4 -left-4 sm:left-2 bg-slate-900/90 border border-brand-border/80 px-3.5 py-2 rounded-xl backdrop-blur-md flex items-center space-x-2 animate-float glow-cyan" style="animation-delay: 0.5s;">
                            <div class="p-1 rounded bg-brand-cyan/15 text-brand-cyan">
                                <i data-lucide="database" class="w-4.5 h-4.5"></i>
                            </div>
                            <div class="text-left">
                                <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">Database</p>
                                <p class="text-xs text-white font-bold">Optimized</p>
                            </div>
                        </div>

                        <div class="absolute -bottom-2 left-6 bg-slate-900/90 border border-brand-border/80 px-3.5 py-2 rounded-xl backdrop-blur-md flex items-center space-x-2 animate-float glow-emerald" style="animation-delay: 2.5s;">
                            <div class="p-1 rounded bg-brand-emerald/15 text-brand-emerald">
                                <i data-lucide="zap" class="w-4.5 h-4.5"></i>
                            </div>
                            <div class="text-left">
                                <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">n8n Flows</p>
                                <p class="text-xs text-white font-bold">15+ Active</p>
                            </div>
                        </div>

                        <div class="absolute top-1/2 -right-12 bg-slate-900/90 border border-brand-border/80 px-3.5 py-2 rounded-xl backdrop-blur-md flex items-center space-x-2 animate-float glow-cyan" style="animation-delay: 4.5s;">
                            <div class="p-1 rounded bg-brand-cyan/15 text-brand-cyan">
                                <i data-lucide="code" class="w-4.5 h-4.5"></i>
                            </div>
                            <div class="text-left">
                                <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">Framework</p>
                                <p class="text-xs text-white font-bold">Laravel Core</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. About Me Section -->
        <section id="about" class="scroll-mt-24">
            <div class="space-y-12">
                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-emerald">Tentang Saya</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Konektivitas & Optimalisasi Sistem</h2>
                    <div class="w-16 h-1 bg-brand-emerald mx-auto rounded-full mt-2"></div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-stretch">
                    <!-- Text Narasi -->
                    <div class="lg:col-span-7 glass-panel rounded-2xl p-6 sm:p-8 flex flex-col justify-between border border-brand-border/60">
                        <div class="space-y-6">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center">
                                <i data-lucide="user" class="text-brand-emerald mr-3"></i>
                                Sekar Tanjung Maulidia
                            </h3>
                            <p class="text-slate-300 leading-relaxed text-sm sm:text-base">
                                Halo! Saya Sekar Tanjung Maulidia, mahasiswa Sistem Informasi asal Cirebon yang memiliki ketertarikan tinggi pada dunia <strong class="text-brand-emerald">Backend Development</strong>, <strong class="text-brand-emerald">Database Management</strong>, dan <strong class="text-brand-emerald">Workflow Automation</strong>. Saya fokus mendalami bagaimana teknologi dapat digunakan untuk mengoptimalkan proses bisnis secara efisien.
                            </p>
                            <p class="text-slate-300 leading-relaxed text-sm sm:text-base">
                                Selama studi, saya aktif mengembangkan berbagai proyek aplikasi berbasis web dan arsitektur database. Saya senang merancang database relasional yang bersih, mengoptimalkan query SQL untuk performa yang optimal, serta merangkai workflow otomatis menggunakan node API untuk menghubungkan berbagai ekosistem aplikasi bisnis secara efisien.
                            </p>
                        </div>

                        <!-- Quick Info Points -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-8 border-t border-brand-border/40 mt-8">
                            <div class="flex items-center space-x-3 text-slate-300">
                                <i data-lucide="graduation-cap" class="w-5 h-5 text-brand-cyan shrink-0"></i>
                                <span class="text-xs sm:text-sm font-medium">Sistem Informasi</span>
                            </div>
                            <div class="flex items-center space-x-3 text-slate-300">
                                <i data-lucide="map-pin" class="w-5 h-5 text-brand-cyan shrink-0"></i>
                                <span class="text-xs sm:text-sm font-medium">Kota Cirebon</span>
                            </div>
                            <div class="flex items-center space-x-3 text-slate-300">
                                <i data-lucide="settings" class="w-5 h-5 text-brand-cyan shrink-0"></i>
                                <span class="text-xs sm:text-sm font-medium">Otomatisasi API</span>
                            </div>
                        </div>
                    </div>

                    <!-- Core Pillars Card Column -->
                    <div class="lg:col-span-5 flex flex-col gap-6 justify-between">
                        <!-- Pillar 1 -->
                        <div class="glass-panel glass-panel-hover rounded-xl p-5 border border-brand-border/50 flex space-x-4 transition-all duration-200">
                            <div class="p-3 rounded-lg bg-brand-emerald/10 text-brand-emerald h-fit shrink-0">
                                <i data-lucide="layers" class="w-5 h-5"></i>
                            </div>
                            <div class="space-y-1">
                                <h4 class="text-sm sm:text-base font-bold text-white">Arsitektur Backend Pertama</h4>
                                <p class="text-xs sm:text-sm text-slate-400">Merancang logika server yang modular, aman, dan mudah dikembangkan berbasis Laravel PHP.</p>
                            </div>
                        </div>

                        <!-- Pillar 2 -->
                        <div class="glass-panel glass-panel-hover rounded-xl p-5 border border-brand-border/50 flex space-x-4 transition-all duration-200">
                            <div class="p-3 rounded-lg bg-brand-cyan/10 text-brand-cyan h-fit shrink-0">
                                <i data-lucide="database" class="w-5 h-5"></i>
                            </div>
                            <div class="space-y-1">
                                <h4 class="text-sm sm:text-base font-bold text-white">Manajemen Database Relasional</h4>
                                <p class="text-xs sm:text-sm text-slate-400">Merancang ERD presisi, optimasi indeks, serta struktur query handal MySQL dan Oracle SQL.</p>
                            </div>
                        </div>

                        <!-- Pillar 3 -->
                        <div class="glass-panel glass-panel-hover rounded-xl p-5 border border-brand-border/50 flex space-x-4 transition-all duration-200">
                            <div class="p-3 rounded-lg bg-brand-emerald/10 text-brand-emerald h-fit shrink-0">
                                <i data-lucide="route" class="w-5 h-5"></i>
                            </div>
                            <div class="space-y-1">
                                <h4 class="text-sm sm:text-base font-bold text-white">Otomatisasi Tanpa Kode / Rendah Kode</h4>
                                <p class="text-xs sm:text-sm text-slate-400">Mengintegrasikan API Google Workspace dan webhook melalui n8n untuk efisiensi bisnis operasional.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Skills Section -->
        <section id="skills" class="scroll-mt-24">
            <div class="space-y-12">
                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-cyan">Keahlian</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Kombinasi Teknologi & Analisis</h2>
                    <div class="w-16 h-1 bg-brand-cyan mx-auto rounded-full mt-2"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Category 1: Backend & DB -->
                    <div class="glass-panel rounded-2xl p-6 sm:p-8 border border-brand-border/60 flex flex-col justify-between space-y-6">
                        <div class="space-y-4">
                            <div class="flex items-center space-x-3 pb-3 border-b border-brand-border/40">
                                <div class="p-2 rounded bg-brand-emerald/15 text-brand-emerald">
                                    <i data-lucide="server" class="w-5 h-5"></i>
                                </div>
                                <h3 class="text-lg font-bold text-white">Backend & Database</h3>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-400">Fondasi utama pembangunan aplikasi server-side yang andal dan struktur penyimpanan data teratur.</p>
                            
                            <!-- Skill Items -->
                            <div class="space-y-4 pt-2">
                                <div>
                                    <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                                        <span class="font-medium text-slate-300">PHP (Laravel Framework)</span>
                                        <span class="text-brand-emerald">85%</span>
                                    </div>
                                    <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-brand-border">
                                        <div class="bg-brand-emerald h-full rounded-full" style="width: 85%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                                        <span class="font-medium text-slate-300">MySQL & Relational Database</span>
                                        <span class="text-brand-emerald">90%</span>
                                    </div>
                                    <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-brand-border">
                                        <div class="bg-brand-emerald h-full rounded-full" style="width: 90%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                                        <span class="font-medium text-slate-300">Oracle SQL</span>
                                        <span class="text-brand-emerald">75%</span>
                                    </div>
                                    <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-brand-border">
                                        <div class="bg-brand-emerald h-full rounded-full" style="width: 75%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 pt-4">
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">PHP</span>
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">Laravel</span>
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">MySQL</span>
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">Oracle</span>
                        </div>
                    </div>

                    <!-- Category 2: Tools & Integrasi -->
                    <div class="glass-panel rounded-2xl p-6 sm:p-8 border border-brand-border/60 flex flex-col justify-between space-y-6">
                        <div class="space-y-4">
                            <div class="flex items-center space-x-3 pb-3 border-b border-brand-border/40">
                                <div class="p-2 rounded bg-brand-cyan/15 text-brand-cyan">
                                    <i data-lucide="link" class="w-5 h-5"></i>
                                </div>
                                <h3 class="text-lg font-bold text-white">Tools & Integrasi</h3>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-400">Integrasi API, otomatisasi alur kerja, pengujian API, dan control versioning.</p>
                            
                            <!-- Skill Items -->
                            <div class="space-y-4 pt-2">
                                <div>
                                    <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                                        <span class="font-medium text-slate-300">n8n Workflow Automation</span>
                                        <span class="text-brand-cyan">85%</span>
                                    </div>
                                    <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-brand-border">
                                        <div class="bg-brand-cyan h-full rounded-full" style="width: 85%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                                        <span class="font-medium text-slate-300">Postman & API Testing</span>
                                        <span class="text-brand-cyan">80%</span>
                                    </div>
                                    <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-brand-border">
                                        <div class="bg-brand-cyan h-full rounded-full" style="width: 80%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                                        <span class="font-medium text-slate-300">Git & GitHub</span>
                                        <span class="text-brand-cyan">80%</span>
                                    </div>
                                    <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-brand-border">
                                        <div class="bg-brand-cyan h-full rounded-full" style="width: 80%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 pt-4">
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">n8n</span>
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">Postman</span>
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">Git</span>
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">APIs</span>
                        </div>
                    </div>

                    <!-- Category 3: Analisis & Desain -->
                    <div class="glass-panel rounded-2xl p-6 sm:p-8 border border-brand-border/60 flex flex-col justify-between space-y-6">
                        <div class="space-y-4">
                            <div class="flex items-center space-x-3 pb-3 border-b border-brand-border/40">
                                <div class="p-2 rounded bg-brand-emerald/15 text-brand-emerald">
                                    <i data-lucide="bezier" class="w-5 h-5"></i>
                                </div>
                                <h3 class="text-lg font-bold text-white">Analisis & Desain</h3>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-400">Analisis kebutuhan bisnis, visualisasi alur operasional, dan perancangan maket desain.</p>
                            
                            <!-- Skill Items -->
                            <div class="space-y-4 pt-2">
                                <div>
                                    <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                                        <span class="font-medium text-slate-300">Entity Relationship Diagram (ERD)</span>
                                        <span class="text-brand-emerald">90%</span>
                                    </div>
                                    <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-brand-border">
                                        <div class="bg-brand-emerald h-full rounded-full" style="width: 90%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                                        <span class="font-medium text-slate-300">BPMN Business Modeling</span>
                                        <span class="text-brand-emerald">80%</span>
                                    </div>
                                    <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-brand-border">
                                        <div class="bg-brand-emerald h-full rounded-full" style="width: 80%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                                        <span class="font-medium text-slate-300">UI/UX Wireframing & Figma</span>
                                        <span class="text-brand-emerald">75%</span>
                                    </div>
                                    <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-brand-border">
                                        <div class="bg-brand-emerald h-full rounded-full" style="width: 75%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 pt-4">
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">ERD</span>
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">BPMN</span>
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">Figma</span>
                            <span class="px-2.5 py-1 bg-slate-950 border border-brand-border rounded-md text-xs text-slate-300 font-mono">Wireframe</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Projects Section (Filterable Showcase) -->
        <section id="projects" class="scroll-mt-24">
            <div class="space-y-12">
                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-emerald">Proyek</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Showcase Studi Kasus Nyata</h2>
                    <div class="w-16 h-1 bg-brand-emerald mx-auto rounded-full mt-2"></div>
                </div>

                <!-- Filter Controls -->
                <div class="flex justify-center">
                    <div class="inline-flex p-1.5 rounded-xl bg-slate-950 border border-brand-border/60">
                        <button class="project-filter-btn px-4 sm:px-6 py-2 text-xs sm:text-sm font-semibold rounded-lg transition-all duration-200 bg-brand-emerald text-brand-dark" data-filter="all">
                            Semua
                        </button>
                        <button class="project-filter-btn px-4 sm:px-6 py-2 text-xs sm:text-sm font-semibold rounded-lg text-slate-400 hover:text-slate-100 transition-all duration-200" data-filter="laravel">
                            Laravel & Web
                        </button>
                        <button class="project-filter-btn px-4 sm:px-6 py-2 text-xs sm:text-sm font-semibold rounded-lg text-slate-400 hover:text-slate-100 transition-all duration-200" data-filter="automation">
                            Otomatisasi
                        </button>
                    </div>
                </div>

                <!-- Project Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="projects-grid">
                    <!-- Project Card 1 (Laravel / Backend) -->
                    <div class="project-card glass-panel rounded-2xl overflow-hidden border border-brand-border flex flex-col justify-between transition-all duration-300 group hover:-translate-y-1" data-category="laravel">
                        <div>
                            <!-- Visual Banner Placeholder -->
                            <div class="relative h-44 bg-gradient-to-br from-brand-cyan/20 to-brand-card/90 flex items-center justify-center p-6 border-b border-brand-border/50">
                                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(6,182,212,0.1),transparent_70%)]"></div>
                                <i data-lucide="wallet" class="w-16 h-16 text-brand-cyan group-hover:scale-110 transition-transform duration-300"></i>
                            </div>

                            <div class="p-6 space-y-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="text-[10px] font-bold tracking-wider uppercase px-2 py-0.5 rounded bg-brand-emerald/10 text-brand-emerald">Laravel</span>
                                    <span class="text-[10px] font-bold tracking-wider uppercase px-2 py-0.5 rounded bg-brand-cyan/10 text-brand-cyan">MySQL</span>
                                </div>
                                <h3 class="text-lg font-bold text-white">Project IWK-RW04</h3>
                                <p class="text-xs text-slate-400 uppercase tracking-widest font-mono">Sistem Keuangan RT/RW</p>
                                
                                <div class="space-y-3 pt-2 text-xs sm:text-sm">
                                    <div class="space-y-1.5">
                                        <div class="flex items-center text-red-400 font-semibold text-[11px] uppercase tracking-wider">
                                            <i data-lucide="alert-triangle" class="w-3.5 h-3.5 mr-1.5"></i>
                                            Tantangan / Masalah
                                        </div>
                                        <p class="text-slate-400 pl-5 border-l border-red-500/20">
                                            Pencatatan keuangan RT/RW masih dikerjakan manual di buku besar, rentan manipulasi data, lambat, serta menyulitkan transparansi laporan bulanan untuk warga.
                                        </p>
                                    </div>
                                    <div class="space-y-1.5">
                                        <div class="flex items-center text-brand-emerald font-semibold text-[11px] uppercase tracking-wider">
                                            <i data-lucide="check-circle" class="w-3.5 h-3.5 mr-1.5"></i>
                                            Solusi Teknis
                                        </div>
                                        <p class="text-slate-300 pl-5 border-l border-brand-emerald/20">
                                            Membangun web server Laravel terstruktur dengan otorisasi multi-role. Logika audit transaksi real-time, pencatatan otomatis iuran warga, dan visualisasi grafik keuangan menggunakan ChartJS.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 pt-0 flex gap-3">
                            <a href="https://github.com" target="_blank" class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-semibold text-white glass-panel border border-brand-border hover:border-slate-600 transition-colors">
                                <i data-lucide="github" class="w-4 h-4 mr-2"></i>
                                GitHub
                            </a>
                            <a href="#" onclick="alert('Demo langsung sedang disiapkan di server staging.'); return false;" class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-semibold text-brand-dark bg-brand-emerald hover:bg-emerald-400 transition-colors">
                                <i data-lucide="external-link" class="w-4 h-4 mr-2"></i>
                                Live Demo
                            </a>
                        </div>
                    </div>

                    <!-- Project Card 2 (Laravel / DB) -->
                    <div class="project-card glass-panel rounded-2xl overflow-hidden border border-brand-border flex flex-col justify-between transition-all duration-300 group hover:-translate-y-1" data-category="laravel">
                        <div>
                            <!-- Visual Banner Placeholder -->
                            <div class="relative h-44 bg-gradient-to-br from-brand-emerald/20 to-brand-card/90 flex items-center justify-center p-6 border-b border-brand-border/50">
                                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(16,185,129,0.1),transparent_70%)]"></div>
                                <i data-lucide="trash-2" class="w-16 h-16 text-brand-emerald group-hover:scale-110 transition-transform duration-300"></i>
                            </div>

                            <div class="p-6 space-y-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="text-[10px] font-bold tracking-wider uppercase px-2 py-0.5 rounded bg-brand-emerald/10 text-brand-emerald">Laravel</span>
                                    <span class="text-[10px] font-bold tracking-wider uppercase px-2 py-0.5 rounded bg-brand-cyan/10 text-brand-cyan">MySQL</span>
                                </div>
                                <h3 class="text-lg font-bold text-white">Project Jelantah Rangers</h3>
                                <p class="text-xs text-slate-400 uppercase tracking-widest font-mono">Sistem Kelola Limbah Minyak</p>
                                
                                <div class="space-y-3 pt-2 text-xs sm:text-sm">
                                    <div class="space-y-1.5">
                                        <div class="flex items-center text-red-400 font-semibold text-[11px] uppercase tracking-wider">
                                            <i data-lucide="alert-triangle" class="w-3.5 h-3.5 mr-1.5"></i>
                                            Tantangan / Masalah
                                        </div>
                                        <p class="text-slate-400 pl-5 border-l border-red-500/20">
                                            Penyaluran minyak jelantah bekas dari rumah tangga tidak terpantau, mengakibatkan limbah dibuang sembarangan dan rantai pasokan pengumpul terhambat data tidak valid.
                                        </p>
                                    </div>
                                    <div class="space-y-1.5">
                                        <div class="flex items-center text-brand-emerald font-semibold text-[11px] uppercase tracking-wider">
                                            <i data-lucide="check-circle" class="w-3.5 h-3.5 mr-1.5"></i>
                                            Solusi Teknis
                                        </div>
                                        <p class="text-slate-300 pl-5 border-l border-brand-emerald/20">
                                            Merancang basis data relasional MySQL ternormalisasi 3NF. Membangun platform dashboard monitoring data setoran jelantah, integrasi titik kumpul Maps, serta laporan kalkulasi otomatis kompensasi finansial warga.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 pt-0 flex gap-3">
                            <a href="https://github.com" target="_blank" class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-semibold text-white glass-panel border border-brand-border hover:border-slate-600 transition-colors">
                                <i data-lucide="github" class="w-4 h-4 mr-2"></i>
                                GitHub
                            </a>
                            <a href="#" onclick="alert('Demo langsung sedang disiapkan di server staging.'); return false;" class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-semibold text-brand-dark bg-brand-emerald hover:bg-emerald-400 transition-colors">
                                <i data-lucide="external-link" class="w-4 h-4 mr-2"></i>
                                Live Demo
                            </a>
                        </div>
                    </div>

                    <!-- Project Card 3 (Automation) -->
                    <div class="project-card glass-panel rounded-2xl overflow-hidden border border-brand-border flex flex-col justify-between transition-all duration-300 group hover:-translate-y-1" data-category="automation">
                        <div>
                            <!-- Visual Banner Placeholder -->
                            <div class="relative h-44 bg-gradient-to-br from-brand-cyan/20 to-brand-emerald/10 flex items-center justify-center p-6 border-b border-brand-border/50">
                                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(6,182,212,0.1),transparent_70%)]"></div>
                                <i data-lucide="git-branch" class="w-16 h-16 text-brand-cyan group-hover:scale-110 transition-transform duration-300"></i>
                            </div>

                            <div class="p-6 space-y-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="text-[10px] font-bold tracking-wider uppercase px-2 py-0.5 rounded bg-slate-900 border border-brand-border text-slate-300">n8n Node</span>
                                    <span class="text-[10px] font-bold tracking-wider uppercase px-2 py-0.5 rounded bg-brand-cyan/10 text-brand-cyan">Google API</span>
                                </div>
                                <h3 class="text-lg font-bold text-white">Sistem Automasi Alur Kerja</h3>
                                <p class="text-xs text-slate-400 uppercase tracking-widest font-mono">Google Workspace Integration</p>
                                
                                <div class="space-y-3 pt-2 text-xs sm:text-sm">
                                    <div class="space-y-1.5">
                                        <div class="flex items-center text-red-400 font-semibold text-[11px] uppercase tracking-wider">
                                            <i data-lucide="alert-triangle" class="w-3.5 h-3.5 mr-1.5"></i>
                                            Tantangan / Masalah
                                        </div>
                                        <p class="text-slate-400 pl-5 border-l border-red-500/20">
                                            Laporan keluhan pelanggan dari Google Forms harus disalin manual ke spreadsheet internal, lalu tim teknis harus dihubungi lewat pesan manual satu per satu, sehingga memicu keterlambatan respon.
                                        </p>
                                    </div>
                                    <div class="space-y-1.5">
                                        <div class="flex items-center text-brand-emerald font-semibold text-[11px] uppercase tracking-wider">
                                            <i data-lucide="check-circle" class="w-3.5 h-3.5 mr-1.5"></i>
                                            Solusi Teknis
                                        </div>
                                        <p class="text-slate-300 pl-5 border-l border-brand-emerald/20">
                                            Merancang arsitektur n8n workflow. Formulir diproses otomatis lewat webhook, data divalidasi dan dicatat ke Google Sheets, sekaligus memicu notifikasi instan ke ruang kerja Discord/Slack dengan status tugas.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 pt-0 flex gap-3">
                            <a href="https://github.com" target="_blank" class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-semibold text-white glass-panel border border-brand-border hover:border-slate-600 transition-colors">
                                <i data-lucide="github" class="w-4 h-4 mr-2"></i>
                                GitHub
                            </a>
                            <a href="#" onclick="alert('Workflow n8n dieksekusi secara privat. Silakan lihat dokumentasi workflow di GitHub.'); return false;" class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-semibold text-brand-dark bg-brand-emerald hover:bg-emerald-400 transition-colors">
                                <i data-lucide="file-text" class="w-4 h-4 mr-2"></i>
                                Dokumentasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. Contact Section -->
        <section id="contact" class="scroll-mt-24">
            <div class="space-y-12">
                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-cyan">Hubungi Saya</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Kembangkan Solusi Bersama</h2>
                    <div class="w-16 h-1 bg-brand-cyan mx-auto rounded-full mt-2"></div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                    <!-- Contact Information & CV Download -->
                    <div class="lg:col-span-5 space-y-6">
                        <div class="glass-panel rounded-2xl p-6 sm:p-8 border border-brand-border/60 space-y-6">
                            <h3 class="text-xl font-bold text-white">Mari Berdiskusi</h3>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                Saya selalu terbuka untuk kolaborasi proyek backend, optimalisasi arsitektur basis data, integrasi otomatisasi proses n8n, atau sekadar berdiskusi mengenai tren Sistem Informasi saat ini.
                            </p>

                            <div class="space-y-4 pt-4 border-t border-brand-border/40">
                                <div class="flex items-center space-x-4">
                                    <div class="p-3 rounded-lg bg-brand-emerald/10 text-brand-emerald">
                                        <i data-lucide="mail" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-slate-500 font-semibold uppercase">Email</p>
                                        <a href="mailto:jeonskr9@gmail.com" class="text-sm font-medium hover:text-brand-emerald transition-colors">jeonskr9@gmail.com</a>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <div class="p-3 rounded-lg bg-brand-cyan/10 text-brand-cyan">
                                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-slate-500 font-semibold uppercase">Domisili</p>
                                        <p class="text-sm font-medium text-slate-300">Cirebon, Indonesia</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CV Download Button Frame -->
                        <div class="glass-panel rounded-2xl p-6 sm:p-8 border border-brand-border/60 flex flex-col sm:flex-row items-center justify-between gap-6">
                            <div class="space-y-1 text-center sm:text-left">
                                <h4 class="text-base font-bold text-white">Curriculum Vitae</h4>
                                <p class="text-xs text-slate-400">Unduh dokumen kualifikasi lengkap saya.</p>
                            </div>
                            <button id="download-cv-btn" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-3 rounded-lg text-xs font-semibold text-brand-dark bg-brand-cyan hover:bg-cyan-400 transition-colors shadow-lg shadow-brand-cyan/20">
                                <i data-lucide="download" class="w-4 h-4 mr-2"></i>
                                Unduh CV
                            </button>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="lg:col-span-7">
                        <form id="contact-form" class="glass-panel rounded-2xl p-6 sm:p-8 border border-brand-border/60 space-y-6">
                            <!-- Status Toast Message Inside Form -->
                            <div id="form-status" class="hidden p-4 rounded-lg text-xs sm:text-sm flex items-center space-x-2"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="name" class="text-xs sm:text-sm font-medium text-slate-300">Nama Lengkap</label>
                                    <input type="text" id="name" name="name" placeholder="Nama Anda" required class="w-full px-4 py-3 rounded-lg bg-slate-950 border border-brand-border/80 text-white placeholder-slate-600 focus:outline-none focus:border-brand-emerald transition-colors text-sm">
                                </div>
                                <div class="space-y-2">
                                    <label for="email" class="text-xs sm:text-sm font-medium text-slate-300">Alamat Email</label>
                                    <input type="email" id="email" name="email" placeholder="email@contoh.com" required class="w-full px-4 py-3 rounded-lg bg-slate-950 border border-brand-border/80 text-white placeholder-slate-600 focus:outline-none focus:border-brand-emerald transition-colors text-sm">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label for="message" class="text-xs sm:text-sm font-medium text-slate-300">Pesan</label>
                                <textarea id="message" name="message" rows="5" placeholder="Tuliskan detail kolaborasi atau pesan Anda di sini..." required class="w-full px-4 py-3 rounded-lg bg-slate-950 border border-brand-border/80 text-white placeholder-slate-600 focus:outline-none focus:border-brand-emerald transition-colors text-sm resize-none"></textarea>
                            </div>

                            <button type="submit" id="submit-btn" class="w-full inline-flex items-center justify-center px-6 py-3 rounded-lg text-sm font-semibold text-brand-dark bg-brand-emerald hover:bg-emerald-400 transition-colors shadow-lg shadow-brand-emerald/20">
                                <span id="submit-text">Kirim Pesan</span>
                                <i data-lucide="send" class="w-4 h-4 ml-2" id="submit-icon"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-brand-border/50 bg-brand-dark py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
                <!-- Brand/Logo -->
                <div class="text-center sm:text-left space-y-1">
                    <p class="text-sm font-bold tracking-tight text-white">&lt;Sekar Tanjung Maulidia /&gt;</p>
                    <p class="text-xs text-slate-500">Backend Development & Automation Specialist</p>
                </div>

                <!-- Copyright -->
                <p class="text-xs text-slate-500 text-center sm:order-last">
                    &copy; 2026 Sekar Tanjung Maulidia. All rights reserved.
                </p>

                <!-- Social Links -->
                <div class="flex space-x-4">
                    <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn Profile" class="p-2.5 rounded-lg glass-panel border border-brand-border/60 text-slate-400 hover:text-brand-emerald hover:border-brand-emerald/30 transition-all duration-200">
                        <i data-lucide="linkedin" class="w-4 h-4"></i>
                    </a>
                    <a href="https://github.com" target="_blank" aria-label="GitHub Profile" class="p-2.5 rounded-lg glass-panel border border-brand-border/60 text-slate-400 hover:text-brand-cyan hover:border-brand-cyan/30 transition-all duration-200">
                        <i data-lucide="github" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript Vanilla Logic -->
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // 1. Navbar Dynamic Background & Scroll Active States
        const header = document.getElementById('main-header');
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.nav-link');

        window.addEventListener('scroll', () => {
            // Header opacity scroll effect
            if (window.scrollY > 50) {
                header.classList.add('glass-panel', 'border-b', 'border-brand-border/40', 'py-1');
                header.classList.remove('py-0');
            } else {
                header.classList.remove('glass-panel', 'border-b', 'border-brand-border/40', 'py-1');
                header.classList.add('py-0');
            }

            // Scrollspy active state
            let currentSectionId = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 120;
                if (window.scrollY >= sectionTop) {
                    currentSectionId = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('text-brand-emerald', 'font-bold');
                link.classList.add('text-slate-300');
                if (link.getAttribute('href') === `#${currentSectionId}`) {
                    link.classList.add('text-brand-emerald', 'font-bold');
                    link.classList.remove('text-slate-300');
                }
            });
        });

        // 2. Mobile Responsive Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        mobileMenuBtn.addEventListener('click', () => {
            const isMenuOpen = !mobileMenu.classList.contains('hidden');
            if (isMenuOpen) {
                // Close menu
                mobileMenu.classList.add('opacity-0', '-translate-y-4');
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 300);
                menuIcon.setAttribute('data-lucide', 'menu');
            } else {
                // Open menu
                mobileMenu.classList.remove('hidden');
                setTimeout(() => {
                    mobileMenu.classList.remove('opacity-0', '-translate-y-4');
                }, 10);
                menuIcon.setAttribute('data-lucide', 'x');
            }
            lucide.createIcons();
        });

        // Close mobile nav when clicking a link
        const mobileLinks = document.querySelectorAll('.mobile-nav-link');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('opacity-0', '-translate-y-4', 'hidden');
                menuIcon.setAttribute('data-lucide', 'menu');
                lucide.createIcons();
            });
        });

        // 3. Technical Specialties Typewriter Loop (Complementary to static sub-headline)
        const roles = [
            "Laravel Framework Integration",
            "Relational Database Tuning",
            "n8n Automation Architecture",
            "API Endpoint Optimization"
        ];
        let roleIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        const typingTextEl = document.getElementById('typing-text');
        
        function typeAnimation() {
            const currentRole = roles[roleIndex];
            if (isDeleting) {
                typingTextEl.textContent = currentRole.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typingTextEl.textContent = currentRole.substring(0, charIndex + 1);
                charIndex++;
            }

            let typingSpeed = 80;
            if (isDeleting) {
                typingSpeed /= 2; // speed up deleting
            }

            if (!isDeleting && charIndex === currentRole.length) {
                typingSpeed = 2200; // pause at full word
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                roleIndex = (roleIndex + 1) % roles.length;
                typingSpeed = 400; // brief pause before next word
            }

            setTimeout(typeAnimation, typingSpeed);
        }
        
        // Start typing after initial load
        setTimeout(typeAnimation, 1000);

        // 4. Projects Showcase Filter Logic
        const filterButtons = document.querySelectorAll('.project-filter-btn');
        const projectCards = document.querySelectorAll('.project-card');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Update active tab styles
                filterButtons.forEach(btn => {
                    btn.classList.remove('bg-brand-emerald', 'text-brand-dark');
                    btn.classList.add('text-slate-400');
                });
                button.classList.add('bg-brand-emerald', 'text-brand-dark');
                button.classList.remove('text-slate-400');

                // Filter cards
                const filter = button.getAttribute('data-filter');
                projectCards.forEach(card => {
                    const category = card.getAttribute('data-category');
                    if (filter === 'all' || category === filter) {
                        card.style.display = 'flex';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'scale(1)';
                        }, 50);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 200);
                    }
                });
            });
        });

        // 5. Contact Form Validation and redirection to mailto
        const contactForm = document.getElementById('contact-form');
        const formStatus = document.getElementById('form-status');
        const submitBtn = document.getElementById('submit-btn');
        const submitText = document.getElementById('submit-text');
        const submitIcon = document.getElementById('submit-icon');

        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();

            if (!name || !email || !message) {
                showStatus('Harap lengkapi semua isian formulir!', 'error');
                return;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showStatus('Format email tidak valid!', 'error');
                return;
            }

            // Loading state animation
            submitBtn.disabled = true;
            submitText.textContent = "Menghubungkan email...";
            submitIcon.setAttribute('data-lucide', 'loader-2');
            submitIcon.classList.add('animate-spin');
            lucide.createIcons();

            setTimeout(() => {
                // Success feedback
                showStatus('Membuka aplikasi surat elektronik (email) Anda...', 'success');
                
                // Form redirection to mailto
                const subject = encodeURIComponent(`Kontak Portfolio Sekar - dari ${name}`);
                const body = encodeURIComponent(`Nama Pengirim: ${name}\nEmail Pengirim: ${email}\n\nPesan:\n${message}`);
                window.location.href = `mailto:jeonskr9@gmail.com?subject=${subject}&body=${body}`;

                contactForm.reset();
                
                // Restore button state
                submitBtn.disabled = false;
                submitText.textContent = "Kirim Pesan";
                submitIcon.setAttribute('data-lucide', 'send');
                submitIcon.classList.remove('animate-spin');
                lucide.createIcons();
            }, 1000);
        });

        function showStatus(msg, type) {
            formStatus.textContent = msg;
            formStatus.classList.remove('hidden', 'bg-red-500/10', 'border-red-500/30', 'text-red-400', 'bg-emerald-500/10', 'border-emerald-500/30', 'text-brand-emerald');
            
            if (type === 'error') {
                formStatus.classList.add('bg-red-500/10', 'border', 'border-red-500/30', 'text-red-400');
            } else {
                formStatus.classList.add('bg-emerald-500/10', 'border', 'border-emerald-500/30', 'text-brand-emerald');
            }
            formStatus.classList.remove('hidden');

            formStatus.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // 6. CV Mock Download Trigger
        const downloadCvBtn = document.getElementById('download-cv-btn');
        downloadCvBtn.addEventListener('click', () => {
            const mockCvContent = `
                ==========================================================
                CURRICULUM VITAE - SEKAR TANJUNG MAULIDIA
                ==========================================================
                Pendidikan: Mahasiswa Sistem Informasi
                Domisili: Kota Cirebon, Jawa Barat, Indonesia
                Fokus Keahlian: Backend Architecture, Database Optimization, Automation
                Kontak: jeonskr9@gmail.com
                
                Keahlian Utama:
                - Framework: Laravel (PHP)
                - Database: MySQL, Oracle SQL
                - Tools: n8n, Git, Postman, Google Workspace APIs, Ngrok
                
                Proyek Unggulan:
                1. Project IWK-RW04 (Sistem Keuangan RT/RW)
                2. Project Jelantah Rangers (Dashboard Kelola Limbah & Database Relasional)
                3. Workflow Automasi n8n (Integrasi Google Form & Discord Webhooks)
                ==========================================================
                Dokumen ini merupakan simulasi unduhan CV Portofolio Sekar Tanjung Maulidia.
            `;

            const blob = new Blob([mockCvContent], { type: 'text/plain;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            
            const link = document.createElement("a");
            link.setAttribute("href", url);
            link.setAttribute("download", "CV_Sekar_Tanjung_Maulidia_Backend_Automation.txt");
            link.style.visibility = 'hidden';
            
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            alert('Mengunduh CV Sekar Tanjung Maulidia (Format simulasi TXT). Anda dapat mengganti tautan ini dengan file PDF asli di welcome.blade.php.');
        });
    </script>
</body>
</html>
