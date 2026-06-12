@extends('layouts.layout')

@section('title', 'Berkarya Untuk Indonesia')
@section('meta_description', 'Berkarya Untuk Indonesia - Mahreen Indonesia Internship Batch 1. Bergabung bersama kami untuk menciptakan dampak positif melalui kreativitas dan teknologi digital.')

@section('content')

    <!-- =============================================
         HERO SECTION
         ============================================= -->
    <section id="hero"
             class="relative min-h-screen flex items-center justify-center overflow-hidden hero-decoration">

        <!-- Background Image -->
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1920&q=80"
                 alt="Tim profesional muda berkolaborasi"
                 class="w-full h-full object-cover"
                 loading="eager">
            <!-- Overlay -->
            <div class="hero-overlay absolute inset-0"></div>
        </div>

        <!-- Floating Particles -->
        <div class="particle w-2 h-2 bg-primary-400/20 top-1/4 left-1/4" style="animation-delay: 0s;"></div>
        <div class="particle w-3 h-3 bg-primary-300/15 top-1/3 right-1/4" style="animation-delay: 2s;"></div>
        <div class="particle w-1.5 h-1.5 bg-blue-400/20 bottom-1/4 left-1/3" style="animation-delay: 4s;"></div>
        <div class="particle w-2 h-2 bg-indigo-400/15 top-2/3 right-1/3" style="animation-delay: 1s;"></div>

        <!-- Content -->
        <div class="relative z-10 max-w-5xl mx-auto px-6 sm:px-8 text-center">

            <!-- Badge -->
            <div class="animate-fade-in-up inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 mb-8 shadow-lg">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-sm font-medium text-white/90 tracking-wide">Mahreen Indonesia Internship Batch 1</span>
            </div>

            <!-- Headline -->
            <h1 class="animate-fade-in-up animation-delay-200 text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-white leading-[1.1] tracking-tight mb-8"
                style="opacity: 0;">
                Wujudkan Potensimu,
                <br>
                <span class="text-gradient">Berkarya Untuk Indonesia</span>
            </h1>

            <!-- Sub-headline -->
            <p class="animate-fade-in-up animation-delay-400 max-w-2xl mx-auto text-lg sm:text-xl text-white/70 leading-relaxed mb-12 font-light"
               style="opacity: 0;">
                Saatnya generasi muda <strong class="text-white font-medium">Berkarya Untuk Indonesia</strong>.
                Gunakan kreativitas dan teknologi untuk menciptakan dampak positif bagi bangsa melalui inovasi digital yang bermakna.
            </p>

            <!-- CTA Buttons -->
            <div class="animate-fade-in-up animation-delay-600 flex flex-col sm:flex-row items-center justify-center gap-4"
                 style="opacity: 0;">
                <a href="/program"
                   id="btn-hero-primary"
                   class="btn-primary group inline-flex items-center gap-3 px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl text-base shadow-2xl shadow-primary-600/30">
                    Lihat Program Kami
                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
                <a href="/kontak"
                   id="btn-hero-secondary"
                   class="btn-secondary group inline-flex items-center gap-3 px-8 py-4 bg-white/10 hover:bg-white/15 backdrop-blur-md text-white font-semibold rounded-xl text-base border border-white/20 hover:border-white/30">
                    Hubungi Kami
                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <!-- Scroll Indicator -->
            <div class="animate-fade-in animation-delay-800 absolute bottom-10 left-1/2 -translate-x-1/2" style="opacity: 0;">
                <a href="#tentang" class="flex flex-col items-center gap-2 text-white/40 hover:text-white/60 transition-colors duration-300">
                    <span class="text-xs font-medium tracking-widest uppercase">Scroll</span>
                    <svg class="w-5 h-5 animate-bounce" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </a>
            </div>
        </div>
    </section>


    <!-- =============================================
         TENTANG PROGRAM SECTION
         ============================================= -->
    <section id="tentang" class="relative py-24 sm:py-32 bg-neutral-50">

        <!-- Subtle Top Border -->
        <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-neutral-200 to-transparent"></div>

        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

            <!-- Section Header -->
            <div class="reveal max-w-3xl mx-auto text-center mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 border border-primary-100 mb-6">
                    <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                    <span class="text-sm font-semibold text-primary-700 tracking-wide">Tentang Program</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-neutral-900 leading-tight mb-6">
                    Membangun Masa Depan
                    <span class="text-gradient">Digital Indonesia</span>
                </h2>
                <div class="section-divider mx-auto mb-8"></div>
                <p class="text-lg text-neutral-500 leading-relaxed font-light">
                    Di era transformasi digital, inovasi teknologi menjadi kunci untuk memajukan masyarakat Indonesia.
                    Melalui program ini, kami percaya bahwa kolaborasi antara kreativitas anak muda dan kekuatan
                    teknologi digital mampu menghasilkan solusi nyata yang berdampak positif bagi kehidupan jutaan orang di seluruh nusantara.
                </p>
            </div>

            <!-- Value Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10">

                <!-- Card 1: Inovasi -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 lg:p-10 border border-neutral-100 shadow-sm">
                    <div class="card-icon-wrapper w-14 h-14 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center mb-7 shadow-lg shadow-primary-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-3 group-hover:text-primary-700 transition-colors duration-300">Inovasi</h3>
                    <p class="text-neutral-500 leading-relaxed">
                        Mendorong ide-ide segar dan solusi kreatif berbasis teknologi yang menjawab tantangan nyata di masyarakat Indonesia.
                    </p>
                    <div class="mt-8 h-1 w-12 rounded-full bg-gradient-to-r from-primary-400 to-primary-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <!-- Card 2: Kolaborasi -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 lg:p-10 border border-neutral-100 shadow-sm" style="transition-delay: 0.15s;">
                    <div class="card-icon-wrapper w-14 h-14 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center mb-7 shadow-lg shadow-indigo-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-3 group-hover:text-indigo-700 transition-colors duration-300">Kolaborasi</h3>
                    <p class="text-neutral-500 leading-relaxed">
                        Menghubungkan talenta muda dari berbagai latar belakang untuk bersinergi menciptakan karya digital yang bermakna.
                    </p>
                    <div class="mt-8 h-1 w-12 rounded-full bg-gradient-to-r from-indigo-400 to-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <!-- Card 3: Dampak Sosial -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 lg:p-10 border border-neutral-100 shadow-sm" style="transition-delay: 0.3s;">
                    <div class="card-icon-wrapper w-14 h-14 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center mb-7 shadow-lg shadow-emerald-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 0 1-1.161.886l-.143.048a1.107 1.107 0 0 0-.57 1.664c.369.555.169 1.307-.427 1.605L9 13.125l.423 1.059a.956.956 0 0 1-1.652.928l-.679-.906a1.125 1.125 0 0 0-1.906.172L4.5 15.75l-.612.153M12.75 3.031a9 9 0 0 1 6.69 14.036m0 0-.177-.529A2.25 2.25 0 0 0 17.128 15H16.5l-.324-.324a1.453 1.453 0 0 0-2.328.377l-.036.073a1.586 1.586 0 0 1-.982.816l-.99.282c-.55.157-.894.702-.8 1.267l.073.438c.08.474.49.821.97.821.846 0 1.598.542 1.865 1.345l.215.643m-3.414 1.336L12 21.75a9.002 9.002 0 0 1-8.112-5.097m0 0 .262-.634a2.25 2.25 0 0 1 1.127-1.215l.344-.178a.59.59 0 0 0 .165-.865 1.298 1.298 0 0 1 .517-1.904l.2-.1" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-3 group-hover:text-emerald-700 transition-colors duration-300">Dampak Sosial</h3>
                    <p class="text-neutral-500 leading-relaxed">
                        Memastikan setiap karya dan inovasi digital memberikan manfaat langsung bagi kemajuan sosial dan ekonomi Indonesia.
                    </p>
                    <div class="mt-8 h-1 w-12 rounded-full bg-gradient-to-r from-emerald-400 to-emerald-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

            </div>
        </div>
    </section>


    <!-- =============================================
         STATS SECTION
         ============================================= -->
    <section class="relative py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="reveal grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl sm:text-5xl font-extrabold text-primary-600 mb-2">
                        <span class="counter" data-target="500" data-suffix="+">0</span>
                    </div>
                    <p class="text-neutral-500 font-medium text-sm">Peserta Aktif</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl sm:text-5xl font-extrabold text-indigo-600 mb-2">
                        <span class="counter" data-target="50" data-suffix="+">0</span>
                    </div>
                    <p class="text-neutral-500 font-medium text-sm">Mentor Ahli</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl sm:text-5xl font-extrabold text-emerald-600 mb-2">
                        <span class="counter" data-target="120" data-suffix="+">0</span>
                    </div>
                    <p class="text-neutral-500 font-medium text-sm">Proyek Selesai</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl sm:text-5xl font-extrabold text-amber-500 mb-2">
                        <span class="counter" data-target="34" data-suffix="">0</span>
                    </div>
                    <p class="text-neutral-500 font-medium text-sm">Provinsi Terjangkau</p>
                </div>
            </div>
        </div>
    </section>


    <!-- =============================================
         CALL TO ACTION SECTION
         ============================================= -->
    <section id="cta" class="relative cta-gradient py-24 sm:py-32 overflow-hidden">

        <div class="relative z-10 max-w-4xl mx-auto px-6 sm:px-8 text-center">

            <div class="reveal">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/15 mb-8">
                    <svg class="w-4 h-4 text-amber-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z" />
                    </svg>
                    <span class="text-sm font-semibold text-white/90 tracking-wide">Jadilah Bagian dari Perubahan</span>
                </div>

                <!-- Headline -->
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-6">
                    Indonesia Menunggu
                    <br>
                    <span class="text-primary-200">Langkah Nyatamu</span>
                </h2>

                <!-- Description -->
                <p class="max-w-2xl mx-auto text-lg text-white/70 leading-relaxed mb-12 font-light">
                    Jangan hanya bermimpi tentang perubahan — jadilah pelopor yang memulainya.
                    Ambil peranmu sekarang, bergabung bersama ribuan pemuda kreatif lainnya,
                    dan ciptakan masa depan digital Indonesia yang lebih baik.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="/program"
                       id="btn-cta"
                       class="btn-secondary group inline-flex items-center gap-3 px-10 py-5 bg-white text-primary-700 font-bold rounded-xl text-lg shadow-2xl shadow-black/20 hover:bg-primary-50 hover:text-primary-800 transition-all duration-300">
                        Mulai Karyamu Sekarang
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="/kontak"
                       class="group inline-flex items-center gap-3 px-10 py-5 bg-white/10 hover:bg-white/15 backdrop-blur-md text-white font-semibold rounded-xl text-lg border border-white/20 hover:border-white/30 transition-all duration-300">
                        Hubungi Kami
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>

                <!-- Trust indicator -->
                <p class="mt-8 text-sm text-white/40 font-light">
                    Bergabung dengan komunitas digital terdepan di Indonesia
                </p>
            </div>
        </div>

        <!-- Decorative bottom wave -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg class="w-full h-16 text-neutral-900" viewBox="0 0 1440 64" fill="currentColor" preserveAspectRatio="none">
                <path d="M0,32 C360,64 720,0 1080,32 C1260,48 1380,48 1440,40 L1440,64 L0,64 Z"></path>
            </svg>
        </div>
    </section>

@endsection
