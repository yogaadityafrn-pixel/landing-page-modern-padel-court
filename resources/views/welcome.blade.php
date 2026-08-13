<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Padel Sport — Venue padel premium dengan lapangan standar internasional, pelatih bersertifikat, dan fasilitas eksklusif di Jakarta.">
    <title>Padel Sport — Venue Padel Premium Jakarta</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#1E88E5',
                            night: '#090D16',
                            surface: '#111726',
                            cream: '#F5F4F0',
                            hairline: 'rgba(255, 255, 255, 0.12)'
                        }
                    },
                    fontFamily: {
                        title: ['Syne', 'sans-serif'],
                        body: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&display=swap');

        .font-title { font-family: 'Syne', sans-serif; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #090D16;
            color: #F5F4F0;
            -webkit-font-smoothing: antialiased;
        }

        /* Fine Hairline Divider */
        .hairline-b { border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .hairline-t { border-top: 1px solid rgba(255, 255, 255, 0.1); }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #090D16; }
        ::-webkit-scrollbar-thumb { background: #1E88E5; }

        /* Reveal Animation */
        .reveal-up {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 1s cubic-bezier(0.16, 1, 0.3, 1), transform 1s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-up.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Image Hover Zoom */
        .img-exhibition {
            transition: transform 1.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .group:hover .img-exhibition {
            transform: scale(1.035);
        }

        /* FAQ Accordion */
        .faq-ans {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s ease;
            opacity: 0;
        }
        .faq-row.active .faq-ans {
            max-height: 200px;
            opacity: 1;
        }
        .faq-row.active .faq-icon {
            transform: rotate(45deg);
        }

        /* ===== RESPONSIVE TYPOGRAPHY via clamp() ===== */
        .text-display {
            font-size: clamp(2.5rem, 8vw, 10rem);
            line-height: 0.85;
            letter-spacing: -0.02em;
        }
        .text-section {
            font-size: clamp(1.75rem, 5vw, 4.5rem);
            line-height: 1.05;
            letter-spacing: -0.01em;
        }
        .text-sub {
            font-size: clamp(1.125rem, 2.5vw, 2rem);
            line-height: 1.15;
        }
        .text-card-title {
            font-size: clamp(1rem, 2vw, 1.5rem);
            line-height: 1.2;
        }
        .text-stat {
            font-size: clamp(2.5rem, 6vw, 5rem);
            line-height: 1;
        }
        .text-price {
            font-size: clamp(1.25rem, 3vw, 2.25rem);
            line-height: 1.1;
        }

        /* Navbar scroll state */
        .nav-scrolled {
            background: rgba(9, 13, 22, 0.85) !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        /* Mobile menu */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .mobile-menu.open {
            transform: translateX(0);
        }
    </style>
</head>
<body class="antialiased overflow-x-hidden selection:bg-brand-blue selection:text-white">

    <!-- ==================== NAVBAR ==================== -->
    <header id="siteHeader" class="fixed top-0 left-0 right-0 z-50 py-5 md:py-6 px-6 sm:px-10 lg:px-16 transition-all duration-500" style="background: transparent;">
        <div class="max-w-[1400px] mx-auto flex justify-between items-center">
            <!-- Brand Mark -->
            <a href="#" class="text-lg sm:text-xl font-extrabold uppercase tracking-[0.2em] font-title text-white shrink-0">
                PADEL SPORT<span class="text-brand-blue">.</span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-10 text-[11px] font-medium tracking-[0.18em] uppercase text-white/70">
                <a href="#tentang" class="hover:text-white transition-colors">Tentang</a>
                <a href="#lapangan" class="hover:text-white transition-colors">Lapangan</a>
                <a href="#fasilitas" class="hover:text-white transition-colors">Fasilitas</a>
                <a href="#pelatih" class="hover:text-white transition-colors">Pelatih</a>
                <a href="#keanggotaan" class="hover:text-white transition-colors">Keanggotaan</a>
            </nav>

            <!-- Desktop CTA -->
            <a href="#lapangan" class="hidden lg:inline-block text-[11px] font-semibold tracking-[0.18em] uppercase text-white hover:text-brand-blue transition-colors shrink-0">
                Booking Sekarang →
            </a>

            <!-- Mobile Hamburger -->
            <button id="menuToggle" class="lg:hidden flex flex-col gap-1.5 p-2" aria-label="Menu">
                <span class="block w-6 h-[2px] bg-white transition-all" id="bar1"></span>
                <span class="block w-6 h-[2px] bg-white transition-all" id="bar2"></span>
                <span class="block w-4 h-[2px] bg-white transition-all" id="bar3"></span>
            </button>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div id="mobileMenu" class="mobile-menu fixed inset-0 z-[60] bg-brand-night/98 flex flex-col items-center justify-center gap-8">
        <button id="menuClose" class="absolute top-6 right-6 text-white text-2xl font-light p-2" aria-label="Tutup menu">✕</button>
        <a href="#tentang" class="text-sm font-semibold tracking-[0.2em] uppercase text-white/80 hover:text-white" onclick="closeMobileMenu()">Tentang</a>
        <a href="#lapangan" class="text-sm font-semibold tracking-[0.2em] uppercase text-white/80 hover:text-white" onclick="closeMobileMenu()">Lapangan</a>
        <a href="#fasilitas" class="text-sm font-semibold tracking-[0.2em] uppercase text-white/80 hover:text-white" onclick="closeMobileMenu()">Fasilitas</a>
        <a href="#pelatih" class="text-sm font-semibold tracking-[0.2em] uppercase text-white/80 hover:text-white" onclick="closeMobileMenu()">Pelatih</a>
        <a href="#keanggotaan" class="text-sm font-semibold tracking-[0.2em] uppercase text-white/80 hover:text-white" onclick="closeMobileMenu()">Keanggotaan</a>
        <a href="#lapangan" class="mt-4 text-xs font-bold tracking-[0.2em] uppercase py-4 px-10 bg-brand-blue text-white rounded-full" onclick="closeMobileMenu()">Booking Sekarang</a>
    </div>


    <!-- ==================== SECTION 1: HERO ==================== -->
    <section id="hero" class="sticky top-0 z-10 min-h-screen flex flex-col justify-end px-6 sm:px-10 lg:px-16 pb-16 sm:pb-20 lg:pb-24 pt-28 sm:pt-32 bg-brand-night overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=2200&q=90" alt="Padel Sport Atmosphere" class="w-full h-full object-cover brightness-[0.38] contrast-[1.05]">
            <div class="absolute inset-0 bg-gradient-to-t from-brand-night via-brand-night/30 to-transparent"></div>
        </div>

        <div class="max-w-[1400px] mx-auto relative z-10 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-end">
                <!-- Title -->
                <div class="lg:col-span-8 xl:col-span-9">
                    <p class="text-[11px] font-semibold tracking-[0.3em] text-brand-blue uppercase mb-6">Venue Padel Premium</p>
                    <h1 class="font-title text-display font-extrabold uppercase text-brand-cream">
                        PREMIUM<br>PADEL<span class="text-brand-blue">.</span>
                    </h1>
                </div>

                <!-- Side Description & CTA -->
                <div class="lg:col-span-4 xl:col-span-3">
                    <p class="text-sm text-white/60 font-light leading-relaxed mb-8 max-w-sm">
                        Kaca panoramik 12mm, rumput WPT anti-slip, dan pencahayaan LED 1000 Lux — standar internasional untuk permainan terbaik Anda.
                    </p>
                    <a href="#lapangan" class="inline-block w-full text-center text-xs font-bold uppercase tracking-[0.18em] py-4 bg-brand-blue text-white hover:bg-white hover:text-brand-night transition-all duration-500 rounded-full">
                        Booking Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>


    <!-- ==================== SECTION 2: TENTANG KAMI ==================== -->
    <section id="tentang" class="sticky top-0 z-20 min-h-screen flex flex-col justify-center py-20 sm:py-28 px-6 sm:px-10 lg:px-16 bg-brand-cream text-brand-night rounded-t-[32px] sm:rounded-t-[48px] shadow-[0_-25px_60px_rgba(0,0,0,0.4)]">
        <div class="max-w-[1100px] mx-auto w-full">
            <div class="reveal-up">
                <span class="text-[11px] font-semibold tracking-[0.3em] text-brand-blue uppercase block mb-6">// TENTANG KAMI</span>
                <h2 class="font-title text-section font-extrabold uppercase text-brand-night mb-8 sm:mb-12">
                    KAMI PERCAYA VENUE OLAHRAGA HARUS MENJADI RUANG SENI DAN PRESISI.
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-16 text-slate-600 text-sm sm:text-base font-light leading-relaxed">
                    <p>
                        Padel Sport hadir sebagai jawaban atas kompleks olahraga yang biasa-biasa saja. Kami memadukan standar kompetisi internasional dengan keanggunan arsitektural — menciptakan atmosfer di mana fokus dan keindahan berjalan beriringan.
                    </p>
                    <p>
                        Setiap elemen lapangan — mulai dari kaca pengaman panoramik 12mm hingga pencahayaan LED 1000 Lux tanpa bayangan — dikurasi secara khusus untuk memastikan permainan Anda berada di level tertinggi.
                    </p>
                </div>
            </div>

            <!-- Angka Arsitektural -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-10 pt-12 sm:pt-16 mt-12 sm:mt-16 border-t border-slate-300 reveal-up">
                <div>
                    <div class="font-title text-stat font-extrabold text-brand-night mb-1">08</div>
                    <div class="text-[11px] font-semibold uppercase tracking-[0.15em] text-slate-500">Lapangan Panoramik</div>
                </div>
                <div>
                    <div class="font-title text-stat font-extrabold text-brand-night mb-1">12<span class="text-brand-blue text-lg sm:text-xl">mm</span></div>
                    <div class="text-[11px] font-semibold uppercase tracking-[0.15em] text-slate-500">Kaca Tempered</div>
                </div>
                <div>
                    <div class="font-title text-stat font-extrabold text-brand-night mb-1">99<span class="text-brand-blue text-lg sm:text-xl">%</span></div>
                    <div class="text-[11px] font-semibold uppercase tracking-[0.15em] text-slate-500">Tingkat Kepuasan</div>
                </div>
                <div>
                    <div class="font-title text-stat font-extrabold text-brand-night mb-1">24<span class="text-brand-blue text-lg sm:text-xl">/7</span></div>
                    <div class="text-[11px] font-semibold uppercase tracking-[0.15em] text-slate-500">Akses Setiap Hari</div>
                </div>
            </div>
        </div>
    </section>


    <!-- ==================== SECTION 3: LAPANGAN ==================== -->
    <section id="lapangan" class="sticky top-0 z-30 min-h-screen flex flex-col justify-center py-20 sm:py-28 px-6 sm:px-10 lg:px-16 bg-brand-night text-white rounded-t-[32px] sm:rounded-t-[48px] shadow-[0_-25px_60px_rgba(0,0,0,0.8)] hairline-t">
        <div class="max-w-[1400px] mx-auto w-full">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-12 sm:mb-16 reveal-up">
                <div>
                    <span class="text-[11px] font-semibold tracking-[0.3em] text-brand-blue uppercase block mb-3">// LAPANGAN</span>
                    <h2 class="font-title text-section font-extrabold uppercase tracking-tight">Lapangan Tersedia</h2>
                </div>
                <p class="text-xs text-white/50 font-light max-w-xs">
                    Reservasi digital terintegrasi langsung dengan sensor lapangan.
                </p>
            </div>

            <!-- Split Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                <!-- Left: Feature Photo -->
                <div class="lg:col-span-7 group relative overflow-hidden rounded-2xl bg-brand-surface aspect-[16/10] lg:aspect-auto lg:min-h-[460px]">
                    <img src="https://images.unsplash.com/photo-1554068865-24cecd4e34b8?auto=format&fit=crop&w=1400&q=90" alt="Center Glass Arena" class="img-exhibition absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-night via-brand-night/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 sm:p-8 lg:p-10">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-brand-blue uppercase block mb-2">Lapangan 01 / Unggulan</span>
                        <h3 class="font-title text-sub font-extrabold uppercase text-white mb-2">Center Glass Arena</h3>
                        <p class="text-xs text-white/60 font-light max-w-md leading-relaxed mb-4">
                            Dinding kaca panoramik 360°, pencahayaan LED anti-silau 1000 Lux, dan rumput kompetisi.
                        </p>
                        <div class="flex flex-wrap items-center gap-4">
                            <span class="text-sm font-bold text-white">Rp 180.000<span class="text-xs font-light text-white/50"> / jam</span></span>
                            <span class="text-white/20">|</span>
                            <a href="#" onclick="openReservationModal('Center Glass Arena', '180000'); return false;" class="text-[11px] font-semibold tracking-[0.15em] uppercase text-brand-blue hover:text-white transition-colors">
                                Booking Sekarang →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: Court List -->
                <div class="lg:col-span-5 flex flex-col divide-y divide-white/10">
                    @foreach($fields as $index => $field)
                    <div class="py-6 first:pt-0 last:pb-0 group cursor-pointer" onclick="openReservationModal('{{ $field->name }}', '{{ $field->price_per_hour }}')">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-baseline gap-1 mb-2">
                            <h4 class="text-card-title font-bold font-title uppercase text-white group-hover:text-brand-blue transition-colors">{{ $field->name }}</h4>
                            <span class="text-xs font-medium tracking-wider text-white/50 shrink-0">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }} / jam</span>
                        </div>
                        <p class="text-xs text-white/40 font-light leading-relaxed mb-3">{{ $field->description }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-[11px] font-medium text-white/40">{{ $field->field_type }} • 4 Pemain</span>
                            <span class="text-[11px] font-semibold tracking-[0.12em] uppercase text-brand-blue group-hover:translate-x-2 transition-transform duration-500">Booking →</span>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>


    <!-- ==================== SECTION 4: FASILITAS ==================== -->
    <section id="fasilitas" class="sticky top-0 z-40 min-h-screen flex flex-col justify-start pt-24 sm:pt-28 pb-12 px-6 sm:px-10 lg:px-16 bg-brand-surface text-white rounded-t-[32px] sm:rounded-t-[48px] shadow-[0_-25px_60px_rgba(0,0,0,0.8)]">
        <div class="max-w-[1400px] mx-auto w-full">
            <div class="max-w-3xl mb-6 sm:mb-8 reveal-up">
                <span class="text-[11px] font-semibold tracking-[0.3em] text-brand-blue uppercase block mb-2">// FASILITAS</span>
                <h2 class="font-title text-section font-extrabold uppercase tracking-tight">Fasilitas Premium</h2>
            </div>

            <!-- Asymmetrical Bento Layout -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 sm:gap-6 lg:gap-8 items-stretch">
                <!-- Large Lead Photo -->
                <div class="md:col-span-7 group relative rounded-2xl overflow-hidden bg-brand-night min-h-[220px] sm:min-h-[300px] lg:min-h-[380px]">
                    <img src="https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=1200&q=90" alt="Rumput Anti-Slip" class="img-exhibition absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-night/90 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-6">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-brand-blue uppercase">01 / Lapangan</span>
                        <h3 class="text-card-title font-bold font-title uppercase text-white mt-1.5">Rumput Monofilamen WPT Anti-Slip</h3>
                    </div>
                </div>

                <!-- Staggered Right Pair -->
                <div class="md:col-span-5 grid grid-cols-1 gap-5 sm:gap-6 lg:gap-8">
                    <div class="group relative rounded-2xl overflow-hidden bg-brand-night min-h-[150px] sm:min-h-[175px]">
                        <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=90" alt="Kafe Lounge" class="img-exhibition absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-night/90 via-transparent to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5">
                            <span class="text-[10px] font-bold tracking-[0.2em] text-brand-blue uppercase">02 / Lounge</span>
                            <h3 class="text-base font-bold font-title uppercase text-white mt-1">Kafe & Refresh Bar</h3>
                        </div>
                    </div>

                    <div class="group relative rounded-2xl overflow-hidden bg-brand-night min-h-[150px] sm:min-h-[175px]">
                        <img src="https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=900&q=90" alt="Loker Digital" class="img-exhibition absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-night/90 via-transparent to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5">
                            <span class="text-[10px] font-bold tracking-[0.2em] text-brand-blue uppercase">03 / Kebersihan</span>
                            <h3 class="text-base font-bold font-title uppercase text-white mt-1">Shower & Loker Digital</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ==================== SECTION 5: PELATIH ==================== -->
    <section id="pelatih" class="sticky top-0 z-50 min-h-screen flex flex-col justify-center py-20 sm:py-28 px-6 sm:px-10 lg:px-16 bg-brand-night text-white rounded-t-[32px] sm:rounded-t-[48px] shadow-[0_-25px_60px_rgba(0,0,0,0.8)] hairline-t">
        <div class="max-w-[1400px] mx-auto w-full">
            <div class="max-w-3xl mb-12 sm:mb-16 reveal-up">
                <span class="text-[11px] font-semibold tracking-[0.3em] text-brand-blue uppercase block mb-3">// PELATIH</span>
                <h2 class="font-title text-section font-extrabold uppercase tracking-tight">Pelatih Bersertifikat</h2>
            </div>

            <!-- Coach Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-10">
                <!-- Pelatih 1 -->
                <div class="group">
                    <div class="aspect-[16/11] sm:aspect-[3/4] max-h-[360px] rounded-2xl overflow-hidden mb-5 relative bg-brand-surface">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=700&q=90" alt="Carlos Mendoza" class="img-exhibition w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-night via-transparent to-transparent opacity-60"></div>
                    </div>
                    <span class="text-[10px] font-bold tracking-[0.2em] text-brand-blue uppercase block mb-1">Kepala Pelatih</span>
                    <h3 class="font-title text-card-title font-extrabold uppercase text-white group-hover:text-brand-blue transition-colors">Carlos Mendoza</h3>
                    <p class="text-xs text-white/40 font-light mt-1.5 leading-relaxed">10+ Tahun Sertifikat WPT • Spesialis Rebound Dinding & Smash</p>
                </div>

                <!-- Pelatih 2 -->
                <div class="group">
                    <div class="aspect-[16/11] sm:aspect-[3/4] max-h-[360px] rounded-2xl overflow-hidden mb-5 relative bg-brand-surface">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=90" alt="Elena Rostova" class="img-exhibition w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-night via-transparent to-transparent opacity-60"></div>
                    </div>
                    <span class="text-[10px] font-bold tracking-[0.2em] text-brand-blue uppercase block mb-1">Instruktur Pro</span>
                    <h3 class="font-title text-card-title font-extrabold uppercase text-white group-hover:text-brand-blue transition-colors">Elena Rostova</h3>
                    <p class="text-xs text-white/40 font-light mt-1.5 leading-relaxed">Mantan Juara Nasional • Presisi Footwork & Kontrol Slice</p>
                </div>

                <!-- Pelatih 3 -->
                <div class="group">
                    <div class="aspect-[16/11] sm:aspect-[3/4] max-h-[360px] rounded-2xl overflow-hidden mb-5 relative bg-brand-surface">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=700&q=90" alt="Lucas Silva" class="img-exhibition w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-night via-transparent to-transparent opacity-60"></div>
                    </div>
                    <span class="text-[10px] font-bold tracking-[0.2em] text-brand-blue uppercase block mb-1">Pelatih Kondisi Fisik</span>
                    <h3 class="font-title text-card-title font-extrabold uppercase text-white group-hover:text-brand-blue transition-colors">Lucas Silva</h3>
                    <p class="text-xs text-white/40 font-light mt-1.5 leading-relaxed">Kecepatan Reaksi • Daya Tahan & Pencegahan Cedera</p>
                </div>
            </div>
        </div>
    </section>


    <!-- ==================== SECTION 6: KEANGGOTAAN ==================== -->
    <section id="keanggotaan" class="sticky top-0 z-[60] min-h-screen flex flex-col justify-center py-20 sm:py-28 px-6 sm:px-10 lg:px-16 bg-brand-cream text-brand-night rounded-t-[32px] sm:rounded-t-[48px] shadow-[0_-25px_60px_rgba(0,0,0,0.4)]">
        <div class="max-w-[1100px] mx-auto w-full">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-12 sm:mb-16 reveal-up">
                <div>
                    <span class="text-[11px] font-semibold tracking-[0.3em] text-brand-blue uppercase block mb-3">// KEANGGOTAAN</span>
                    <h2 class="font-title text-section font-extrabold uppercase tracking-tight">Paket Member</h2>
                </div>
                <p class="text-xs text-slate-500 max-w-xs font-light">
                    Nikmati prioritas booking, akses tamu, dan lounge VIP eksklusif.
                </p>
            </div>

            <!-- Membership Rows -->
            <div class="divide-y divide-slate-300">
                <!-- Tier 1 -->
                <div class="py-8 sm:py-10 lg:py-12">
                    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-6">
                        <div class="flex-1 min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Tier 01</span>
                            <h3 class="font-title text-sub font-extrabold uppercase text-brand-night mt-1">Silver Club</h3>
                            <p class="text-xs text-slate-500 font-light mt-2 leading-relaxed">Prioritas booking 3 hari • Diskon 10% harga lapangan • Akses loker</p>
                        </div>
                        <div class="flex items-center gap-6 lg:gap-8 shrink-0">
                            <div class="font-title text-price font-extrabold text-brand-night whitespace-nowrap">Rp 450.000 <span class="text-xs font-light text-slate-400">/ bln</span></div>
                            <button onclick="openReservationModal('Silver Club', '450000')" class="text-[11px] font-semibold tracking-[0.15em] uppercase py-3 px-6 rounded-full border border-brand-night hover:bg-brand-night hover:text-white transition-all duration-300 whitespace-nowrap">
                                Pilih
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tier 2 (Featured) -->
                <div class="py-8 sm:py-10 lg:py-12">
                    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-6">
                        <div class="flex-1 min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand-blue">Tier 02 • Rekomendasi</span>
                            <h3 class="font-title text-sub font-extrabold uppercase text-brand-night mt-1">Gold Elite</h3>
                            <p class="text-xs text-slate-500 font-light mt-2 leading-relaxed">Prioritas 7 hari • Diskon 25% • 2 tiket tamu / bln • Gratis sewa raket karbon</p>
                        </div>
                        <div class="flex items-center gap-6 lg:gap-8 shrink-0">
                            <div class="font-title text-price font-extrabold text-brand-night whitespace-nowrap">Rp 890.000 <span class="text-xs font-light text-slate-400">/ bln</span></div>
                            <button onclick="openReservationModal('Gold Elite', '890000')" class="text-[11px] font-semibold tracking-[0.15em] uppercase py-3 px-6 rounded-full bg-brand-blue text-white hover:bg-blue-600 transition-all duration-300 whitespace-nowrap shadow-lg">
                                Gabung
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tier 3 -->
                <div class="py-8 sm:py-10 lg:py-12">
                    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-6">
                        <div class="flex-1 min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Tier 03</span>
                            <h3 class="font-title text-sub font-extrabold uppercase text-brand-night mt-1">Platinum VIP</h3>
                            <p class="text-xs text-slate-500 font-light mt-2 leading-relaxed">Prioritas 14 hari • Diskon 40% • Tamu tanpa batas • Sesi coaching bulanan gratis</p>
                        </div>
                        <div class="flex items-center gap-6 lg:gap-8 shrink-0">
                            <div class="font-title text-price font-extrabold text-brand-night whitespace-nowrap">Rp 1.450.000 <span class="text-xs font-light text-slate-400">/ bln</span></div>
                            <button onclick="openReservationModal('Platinum VIP', '1450000')" class="text-[11px] font-semibold tracking-[0.15em] uppercase py-3 px-6 rounded-full border border-brand-night hover:bg-brand-night hover:text-white transition-all duration-300 whitespace-nowrap">
                                Pilih
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ==================== SECTION 7: KONTAK ==================== -->
    <section id="kontak" class="sticky top-0 z-[70] min-h-screen flex flex-col justify-center py-20 sm:py-28 px-6 sm:px-10 lg:px-16 bg-brand-night text-white rounded-t-[32px] sm:rounded-t-[48px] shadow-[0_-25px_60px_rgba(0,0,0,0.8)] hairline-t">
        <div class="max-w-[1400px] mx-auto w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
                <!-- Left: Info -->
                <div class="reveal-up">
                    <span class="text-[11px] font-semibold tracking-[0.3em] text-brand-blue uppercase block mb-6">// KONTAK</span>
                    <h2 class="font-title text-section font-extrabold uppercase tracking-tight text-white mb-6">Kunjungi Padel Sport</h2>
                    <p class="text-sm text-white/50 font-light leading-relaxed mb-10 max-w-md">
                        Terletak di boulevard olahraga premium Jakarta Selatan, dengan parkir VIP dan pengisian daya EV.
                    </p>

                    <div class="space-y-6 text-sm font-light text-white/70">
                        <div class="border-b border-white/10 pb-4">
                            <span class="text-[10px] font-bold tracking-[0.15em] text-slate-500 uppercase block mb-1">Alamat</span>
                            <span>Jl. Padel Arena No. 88, Grand Boulevard, Jakarta Selatan</span>
                        </div>
                        <div class="border-b border-white/10 pb-4">
                            <span class="text-[10px] font-bold tracking-[0.15em] text-slate-500 uppercase block mb-1">Jam Operasional</span>
                            <span>Senin – Minggu: 06.00 – 24.00 WIB</span>
                        </div>
                        <div class="border-b border-white/10 pb-4">
                            <span class="text-[10px] font-bold tracking-[0.15em] text-slate-500 uppercase block mb-1">WhatsApp</span>
                            <a href="https://wa.me/6281234567890" target="_blank" class="text-brand-blue font-semibold hover:underline">+62 812-3456-7890</a>
                        </div>
                    </div>
                </div>

                <!-- Right: Form -->
                <div class="reveal-up">
                    <div class="bg-brand-surface p-8 sm:p-10 rounded-2xl border border-white/10">
                        <h3 class="font-title text-card-title font-extrabold uppercase text-white mb-6">Kirim Pesan</h3>
                        <form onsubmit="handleContactInquiry(event)" class="space-y-4">
                            <input type="text" placeholder="Nama Lengkap" required class="w-full bg-brand-night border border-white/10 rounded-xl px-5 py-4 text-sm text-white placeholder-white/30 focus:outline-none focus:border-brand-blue font-light">
                            <input type="email" placeholder="Alamat Email" required class="w-full bg-brand-night border border-white/10 rounded-xl px-5 py-4 text-sm text-white placeholder-white/30 focus:outline-none focus:border-brand-blue font-light">
                            <textarea placeholder="Pesan Anda..." rows="3" required class="w-full bg-brand-night border border-white/10 rounded-xl px-5 py-4 text-sm text-white placeholder-white/30 focus:outline-none focus:border-brand-blue font-light resize-none"></textarea>
                            <button type="submit" class="w-full text-xs font-bold tracking-[0.18em] uppercase py-4 bg-brand-blue text-white hover:bg-white hover:text-brand-night transition-all duration-500 rounded-full">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ==================== FOOTER ==================== -->
    <footer class="relative z-[80] bg-brand-night text-white/50 text-xs py-16 sm:py-20 px-6 sm:px-10 lg:px-16 hairline-t">
        <div class="max-w-[1400px] mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-10 pb-12 sm:pb-16 hairline-b">
                <div>
                    <a href="#" class="text-xl sm:text-2xl font-extrabold uppercase tracking-[0.2em] font-title text-white block mb-3">
                        PADEL SPORT<span class="text-brand-blue">.</span>
                    </a>
                    <p class="text-xs text-white/40 font-light max-w-sm leading-relaxed">
                        Arsitektur kemewahan atletik. Lapangan kaca panoramik, rumput WPT, dan budaya olahraga berkelas.
                    </p>
                </div>

                <div class="flex flex-wrap gap-6 sm:gap-10 text-xs uppercase tracking-[0.15em] font-medium text-white/60">
                    <a href="#tentang" class="hover:text-brand-blue transition-colors">Tentang</a>
                    <a href="#lapangan" class="hover:text-brand-blue transition-colors">Lapangan</a>
                    <a href="#fasilitas" class="hover:text-brand-blue transition-colors">Fasilitas</a>
                    <a href="#pelatih" class="hover:text-brand-blue transition-colors">Pelatih</a>
                    <a href="#keanggotaan" class="hover:text-brand-blue transition-colors">Keanggotaan</a>
                </div>
            </div>

            <div class="pt-8 sm:pt-10 flex flex-col sm:flex-row justify-between items-center gap-4 text-[11px] text-white/30 font-light">
                <div>© 2026 Padel Sport. Seluruh hak dilindungi.</div>
                <div class="flex gap-6 sm:gap-8">
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>


    <!-- ==================== MODAL RESERVASI ==================== -->
    <div id="reservationModal" class="fixed inset-0 bg-brand-night/95 backdrop-blur-md z-[200] opacity-0 pointer-events-none transition-all duration-500 flex items-center justify-center p-4 sm:p-6">
        <div class="bg-white text-brand-night rounded-2xl w-full max-w-lg p-6 sm:p-8 lg:p-10 shadow-2xl relative transform scale-95 transition-all duration-500" id="reservationCard">
            <button onclick="closeReservationModal()" class="absolute top-5 right-5 text-xl text-slate-400 hover:text-slate-900 font-light" aria-label="Tutup">✕</button>

            <div class="mb-6">
                <span class="text-[10px] font-bold tracking-[0.2em] text-brand-blue uppercase block mb-1">Reservasi Instan</span>
                <h3 class="text-sub font-extrabold uppercase font-title text-brand-night" id="modalCourtTitle">Booking Lapangan</h3>
            </div>

            <form onsubmit="event.preventDefault(); handleReservationSubmit();" class="space-y-4">
                <div>
                    <label class="block text-[10px] font-bold tracking-[0.15em] uppercase text-slate-500 mb-2">Pilih Lapangan</label>
                    <select id="bookingCourt" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-sm font-medium text-slate-800 focus:outline-none focus:border-brand-blue">
                        <option value="Center Glass Arena">Center Glass Arena — Rp 180.000 / jam</option>
                        @foreach($fields as $field)
                        <option value="{{ $field->name }}">{{ $field->name }} — Rp {{ number_format($field->price_per_hour, 0, ',', '.') }} / jam</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold tracking-[0.15em] uppercase text-slate-500 mb-2">Tanggal</label>
                        <input type="date" id="bookingDate" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-sm font-medium text-slate-800 focus:outline-none focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold tracking-[0.15em] uppercase text-slate-500 mb-2">Jam</label>
                        <select id="bookingTime" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-sm font-medium text-slate-800 focus:outline-none focus:border-brand-blue">
                            <option>07:00 - 08:00 WIB</option>
                            <option>08:00 - 09:00 WIB</option>
                            <option>09:00 - 10:00 WIB</option>
                            <option>16:00 - 17:00 WIB</option>
                            <option>17:00 - 18:00 WIB</option>
                            <option>19:00 - 20:00 WIB</option>
                            <option>20:00 - 21:00 WIB</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold tracking-[0.15em] uppercase text-slate-500 mb-2">Nama Lengkap</label>
                    <input type="text" id="bookingName" placeholder="Nama Anda" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-sm font-medium text-slate-800 focus:outline-none focus:border-brand-blue">
                </div>

                <div>
                    <label class="block text-[10px] font-bold tracking-[0.15em] uppercase text-slate-500 mb-2">Nomor WhatsApp</label>
                    <input type="tel" id="bookingPhone" placeholder="+62 812 3456 7890" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-sm font-medium text-slate-800 focus:outline-none focus:border-brand-blue">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full text-xs font-bold tracking-[0.18em] uppercase py-4 bg-brand-blue text-white hover:bg-brand-night transition-all duration-500 rounded-full">
                        Konfirmasi Booking
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- ==================== JAVASCRIPT ==================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set default date to today
            const today = new Date().toISOString().split('T')[0];
            const dateInput = document.getElementById('bookingDate');
            if (dateInput) dateInput.value = today;

            // ===== Scroll Reveal =====
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.reveal-up').forEach(el => observer.observe(el));

            // ===== Navbar Scroll Behavior =====
            const header = document.getElementById('siteHeader');
            let lastScroll = 0;

            window.addEventListener('scroll', function() {
                const currentScroll = window.pageYOffset;
                if (currentScroll > 60) {
                    header.classList.add('nav-scrolled');
                } else {
                    header.classList.remove('nav-scrolled');
                }
                lastScroll = currentScroll;
            }, { passive: true });

            // ===== Mobile Menu =====
            const menuToggle = document.getElementById('menuToggle');
            const menuClose = document.getElementById('menuClose');
            const mobileMenu = document.getElementById('mobileMenu');

            menuToggle.addEventListener('click', function() {
                mobileMenu.classList.add('open');
                document.body.style.overflow = 'hidden';
            });

            menuClose.addEventListener('click', closeMobileMenu);
        });

        function closeMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.remove('open');
            document.body.style.overflow = '';
        }

        // ===== Reservation Modal =====
        function openReservationModal(courtName, price) {
            const modal = document.getElementById('reservationModal');
            const card = document.getElementById('reservationCard');
            const title = document.getElementById('modalCourtTitle');
            const courtSelect = document.getElementById('bookingCourt');

            title.innerText = courtName ? 'Booking ' + courtName : 'Booking Lapangan';

            if (courtName && courtSelect) {
                for (let i = 0; i < courtSelect.options.length; i++) {
                    if (courtSelect.options[i].value.includes(courtName)) {
                        courtSelect.selectedIndex = i;
                        break;
                    }
                }
            }

            modal.classList.remove('opacity-0', 'pointer-events-none');
            card.classList.remove('scale-95');
            document.body.style.overflow = 'hidden';
        }

        function closeReservationModal() {
            const modal = document.getElementById('reservationModal');
            const card = document.getElementById('reservationCard');

            modal.classList.add('opacity-0', 'pointer-events-none');
            card.classList.add('scale-95');
            document.body.style.overflow = '';
        }

        function handleReservationSubmit() {
            const courtName = document.getElementById('bookingCourt').value || 'Center Glass Arena';
            const customerName = document.getElementById('bookingName').value || 'Pelanggan';
            const customerPhone = document.getElementById('bookingPhone').value || '-';
            const bookingDate = document.getElementById('bookingDate').value || 'Hari Ini';
            const bookingTime = document.getElementById('bookingTime').value || '19:00 - 20:00 WIB';

            closeReservationModal();

            const bookingCode = 'PS-' + Math.floor(100000 + Math.random() * 900000);

            Swal.fire({
                title: 'RESERVASI BERHASIL!',
                html: `
                    <div class="text-left text-xs font-light text-slate-300 space-y-3 mt-4">
                        <div class="p-4 bg-brand-surface rounded-xl border border-white/10 space-y-2">
                            <div class="flex justify-between border-b border-white/10 pb-2">
                                <span class="text-slate-400">Kode Booking:</span>
                                <span class="font-bold text-brand-blue tracking-wider">${bookingCode}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Lapangan:</span>
                                <span class="font-semibold text-white">${courtName}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Jadwal:</span>
                                <span class="text-white">${bookingDate} (${bookingTime})</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Pemesan:</span>
                                <span class="text-white">${customerName}</span>
                            </div>
                        </div>
                        <p class="text-center text-[11px] text-slate-400 pt-2">
                            📱 Detail konfirmasi & e-tiket telah dikirimkan ke WhatsApp <strong class="text-white">${customerPhone}</strong>.
                        </p>
                    </div>
                `,
                icon: 'success',
                background: '#090D16',
                color: '#F5F4F0',
                confirmButtonText: 'SELESAI & SIMPAN TIKET',
                confirmButtonColor: '#1E88E5',
                customClass: {
                    popup: 'rounded-2xl border border-white/10 font-body',
                    title: 'font-title tracking-wider text-xl uppercase text-white',
                    confirmButton: 'rounded-full text-xs font-bold uppercase tracking-widest px-8 py-3.5'
                }
            });
        }

        function handleContactInquiry(e) {
            e.preventDefault();
            Swal.fire({
                title: 'PESAN TERKIRIM!',
                text: 'Terima kasih telah menghubungi Padel Sport. Tim Concierge kami akan segera membalas pesan Anda.',
                icon: 'success',
                background: '#090D16',
                color: '#F5F4F0',
                confirmButtonText: 'SIAP',
                confirmButtonColor: '#1E88E5',
                customClass: {
                    popup: 'rounded-2xl border border-white/10 font-body',
                    title: 'font-title tracking-wider text-xl uppercase text-white',
                    confirmButton: 'rounded-full text-xs font-bold uppercase tracking-widest px-8 py-3.5'
                }
            });
        }

        // Close modal on backdrop click
        document.getElementById('reservationModal').addEventListener('click', function(e) {
            if (e.target === this) closeReservationModal();
        });
    </script>

</body>
</html>