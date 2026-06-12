@extends('layouts.layout')

@section('title', 'Program Kami')
@section('meta_description', 'Program Mahreen Indonesia Internship - Web Development, UI/UX Design, Digital Marketing, dan Data Analytics. Tingkatkan skill digitalmu bersama mentor berpengalaman.')
@section('navbar_class', 'navbar-inner')
@section('brand_color', 'text-neutral-900')
@section('nav_text_color', 'text-neutral-600 hover:text-primary-600')
@section('mobile_btn_color', 'text-neutral-600 hover:text-neutral-900 hover:bg-neutral-100')

@section('content')

    <!-- =============================================
         PAGE HERO
         ============================================= -->
    <section class="relative pt-32 pb-20 sm:pt-40 sm:pb-28 overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-primary-950 via-primary-900 to-indigo-900"></div>
        <div class="absolute inset-0 page-hero-overlay"></div>

        <!-- Decorative circles -->
        <div class="absolute top-20 right-10 w-72 h-72 bg-primary-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>

        <!-- Floating particles -->
        <div class="particle w-2 h-2 bg-primary-400/20 top-1/4 left-1/4" style="animation-delay: 0s;"></div>
        <div class="particle w-3 h-3 bg-primary-300/15 top-1/3 right-1/4" style="animation-delay: 2s;"></div>
        <div class="particle w-1.5 h-1.5 bg-blue-400/20 bottom-1/4 left-1/3" style="animation-delay: 4s;"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-6 sm:px-8 text-center">
            <div class="animate-fade-in-up inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 mb-8 shadow-lg">
                <svg class="w-4 h-4 text-primary-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                </svg>
                <span class="text-sm font-medium text-white/90 tracking-wide">Program Unggulan</span>
            </div>

            <h1 class="animate-fade-in-up animation-delay-200 text-4xl sm:text-5xl md:text-6xl font-extrabold text-white leading-[1.1] tracking-tight mb-6" style="opacity: 0;">
                Jelajahi <span class="text-gradient">Program Kami</span>
            </h1>

            <p class="animate-fade-in-up animation-delay-400 max-w-2xl mx-auto text-lg text-white/60 leading-relaxed font-light" style="opacity: 0;">
                Pilih jalur yang sesuai dengan passionmu. Kami menyediakan program intensif yang dirancang untuk membekali kamu dengan skill nyata di dunia digital.
            </p>
        </div>

        <!-- Bottom wave -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg class="w-full h-12 text-neutral-50" viewBox="0 0 1440 48" fill="currentColor" preserveAspectRatio="none">
                <path d="M0,24 C480,48 960,0 1440,24 L1440,48 L0,48 Z"></path>
            </svg>
        </div>
    </section>


    <!-- =============================================
         BIDANG KEAHLIAN
         ============================================= -->
    <section class="relative py-24 sm:py-32 bg-neutral-50">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

            <!-- Section Header -->
            <div class="reveal max-w-3xl mx-auto text-center mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 border border-primary-100 mb-6">
                    <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6.75 7.5 3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0 0 21 18V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v12a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    <span class="text-sm font-semibold text-primary-700 tracking-wide">Bidang Keahlian</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-neutral-900 leading-tight mb-6">
                    Empat Jalur <span class="text-gradient-dark">Spesialisasi</span>
                </h2>
                <div class="section-divider mx-auto mb-8"></div>
                <p class="text-lg text-neutral-500 leading-relaxed font-light">
                    Setiap jalur dirancang dengan kurikulum intensif dan proyek nyata untuk memastikan kamu siap menghadapi industri digital.
                </p>
            </div>

            <!-- Program Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-10">

                <!-- Card 1: Web Development -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 lg:p-10 border border-neutral-100 shadow-sm">
                    <div class="flex items-start gap-6">
                        <div class="card-icon-wrapper w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center flex-shrink-0 shadow-lg shadow-blue-500/20">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <h3 class="text-xl font-bold text-neutral-900 group-hover:text-blue-700 transition-colors duration-300">Web Development</h3>
                                <span class="px-2.5 py-1 text-xs font-bold bg-blue-50 text-blue-600 rounded-full">Populer</span>
                            </div>
                            <p class="text-neutral-500 leading-relaxed mb-4">
                                Pelajari HTML, CSS, JavaScript, dan framework modern seperti Laravel, React, dan Vue.js. Bangun aplikasi web yang responsif dan scalable.
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">HTML/CSS</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">JavaScript</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">Laravel</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">React</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: UI/UX Design -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 lg:p-10 border border-neutral-100 shadow-sm" style="transition-delay: 0.15s;">
                    <div class="flex items-start gap-6">
                        <div class="card-icon-wrapper w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center flex-shrink-0 shadow-lg shadow-purple-500/20">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 0 0-5.78 1.128 2.25 2.25 0 0 1-2.4 2.245 4.5 4.5 0 0 0 8.4-2.245c0-.399-.078-.78-.22-1.128Zm0 0a15.998 15.998 0 0 0 3.388-1.62m-5.043-.025a15.994 15.994 0 0 1 1.622-3.395m3.42 3.42a15.995 15.995 0 0 0 4.764-4.648l3.876-5.814a1.151 1.151 0 0 0-1.597-1.597L14.146 6.32a15.996 15.996 0 0 0-4.649 4.763m3.42 3.42a6.776 6.776 0 0 0-3.42-3.42" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <h3 class="text-xl font-bold text-neutral-900 group-hover:text-purple-700 transition-colors duration-300">UI/UX Design</h3>
                                <span class="px-2.5 py-1 text-xs font-bold bg-purple-50 text-purple-600 rounded-full">Kreatif</span>
                            </div>
                            <p class="text-neutral-500 leading-relaxed mb-4">
                                Kuasai prinsip desain, user research, wireframing, prototyping dengan Figma, dan bangun portofolio design yang memukau.
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">Figma</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">User Research</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">Prototyping</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">Design System</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Digital Marketing -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 lg:p-10 border border-neutral-100 shadow-sm" style="transition-delay: 0.3s;">
                    <div class="flex items-start gap-6">
                        <div class="card-icon-wrapper w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center flex-shrink-0 shadow-lg shadow-emerald-500/20">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <h3 class="text-xl font-bold text-neutral-900 group-hover:text-emerald-700 transition-colors duration-300">Digital Marketing</h3>
                                <span class="px-2.5 py-1 text-xs font-bold bg-emerald-50 text-emerald-600 rounded-full">Strategis</span>
                            </div>
                            <p class="text-neutral-500 leading-relaxed mb-4">
                                Pelajari strategi SEO, SEM, Social Media Marketing, Content Marketing, dan Email Marketing untuk menguasai dunia digital.
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">SEO/SEM</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">Social Media</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">Content</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">Analytics</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Data Analytics -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 lg:p-10 border border-neutral-100 shadow-sm" style="transition-delay: 0.45s;">
                    <div class="flex items-start gap-6">
                        <div class="card-icon-wrapper w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500 to-amber-700 flex items-center justify-center flex-shrink-0 shadow-lg shadow-amber-500/20">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <h3 class="text-xl font-bold text-neutral-900 group-hover:text-amber-700 transition-colors duration-300">Data Analytics</h3>
                                <span class="px-2.5 py-1 text-xs font-bold bg-amber-50 text-amber-600 rounded-full">Analitik</span>
                            </div>
                            <p class="text-neutral-500 leading-relaxed mb-4">
                                Kuasai Python, SQL, Tableau, dan teknik analisis data untuk mengubah raw data menjadi insight bisnis yang berharga.
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">Python</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">SQL</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">Tableau</span>
                                <span class="px-3 py-1 text-xs font-medium bg-neutral-100 text-neutral-600 rounded-full">Machine Learning</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- =============================================
         ALUR PROGRAM (TIMELINE)
         ============================================= -->
    <section class="relative py-24 sm:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

            <!-- Section Header -->
            <div class="reveal max-w-3xl mx-auto text-center mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 border border-primary-100 mb-6">
                    <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="text-sm font-semibold text-primary-700 tracking-wide">Alur Program</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-neutral-900 leading-tight mb-6">
                    Perjalananmu <span class="text-gradient-dark">Dimulai Di Sini</span>
                </h2>
                <div class="section-divider mx-auto mb-8"></div>
                <p class="text-lg text-neutral-500 leading-relaxed font-light">
                    Dari pendaftaran hingga wisuda, setiap langkah dirancang untuk memaksimalkan potensimu.
                </p>
            </div>

            <!-- Timeline -->
            <div class="relative max-w-4xl mx-auto">
                <!-- Timeline Line -->
                <div class="timeline-line hidden md:block"></div>

                <!-- Step 1 -->
                <div class="reveal relative flex flex-col md:flex-row items-center gap-8 mb-16">
                    <div class="md:w-1/2 md:text-right md:pr-12">
                        <div class="bg-white rounded-2xl p-6 border border-neutral-100 shadow-sm">
                            <span class="inline-block px-3 py-1 text-xs font-bold bg-blue-50 text-blue-600 rounded-full mb-3">Minggu 1-2</span>
                            <h3 class="text-lg font-bold text-neutral-900 mb-2">Pendaftaran & Seleksi</h3>
                            <p class="text-neutral-500 text-sm leading-relaxed">Daftar online, ikuti tes kompetensi dasar, dan interview singkat untuk menentukan jalur yang tepat untukmu.</p>
                        </div>
                    </div>
                    <div class="relative z-10 w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center shadow-lg shadow-blue-500/30 flex-shrink-0">
                        <span class="text-white font-bold text-sm">1</span>
                    </div>
                    <div class="md:w-1/2 md:pl-12"></div>
                </div>

                <!-- Step 2 -->
                <div class="reveal relative flex flex-col md:flex-row items-center gap-8 mb-16" style="transition-delay: 0.15s;">
                    <div class="md:w-1/2 md:pr-12 md:order-1"></div>
                    <div class="relative z-10 w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center shadow-lg shadow-indigo-500/30 flex-shrink-0 md:order-2">
                        <span class="text-white font-bold text-sm">2</span>
                    </div>
                    <div class="md:w-1/2 md:pl-12 md:order-3">
                        <div class="bg-white rounded-2xl p-6 border border-neutral-100 shadow-sm">
                            <span class="inline-block px-3 py-1 text-xs font-bold bg-indigo-50 text-indigo-600 rounded-full mb-3">Minggu 3-6</span>
                            <h3 class="text-lg font-bold text-neutral-900 mb-2">Bootcamp Intensif</h3>
                            <p class="text-neutral-500 text-sm leading-relaxed">Ikuti kelas interaktif, workshop praktis, dan sesi mentoring 1-on-1 dengan pakar industri di bidangmu.</p>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="reveal relative flex flex-col md:flex-row items-center gap-8 mb-16" style="transition-delay: 0.3s;">
                    <div class="md:w-1/2 md:text-right md:pr-12">
                        <div class="bg-white rounded-2xl p-6 border border-neutral-100 shadow-sm">
                            <span class="inline-block px-3 py-1 text-xs font-bold bg-emerald-50 text-emerald-600 rounded-full mb-3">Minggu 7-10</span>
                            <h3 class="text-lg font-bold text-neutral-900 mb-2">Proyek Kolaborasi</h3>
                            <p class="text-neutral-500 text-sm leading-relaxed">Bekerja dalam tim lintas disiplin untuk menyelesaikan proyek nyata yang berdampak bagi masyarakat Indonesia.</p>
                        </div>
                    </div>
                    <div class="relative z-10 w-12 h-12 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center shadow-lg shadow-emerald-500/30 flex-shrink-0">
                        <span class="text-white font-bold text-sm">3</span>
                    </div>
                    <div class="md:w-1/2 md:pl-12"></div>
                </div>

                <!-- Step 4 -->
                <div class="reveal relative flex flex-col md:flex-row items-center gap-8" style="transition-delay: 0.45s;">
                    <div class="md:w-1/2 md:pr-12 md:order-1"></div>
                    <div class="relative z-10 w-12 h-12 rounded-full bg-gradient-to-br from-amber-500 to-amber-700 flex items-center justify-center shadow-lg shadow-amber-500/30 flex-shrink-0 md:order-2">
                        <span class="text-white font-bold text-sm">4</span>
                    </div>
                    <div class="md:w-1/2 md:pl-12 md:order-3">
                        <div class="bg-white rounded-2xl p-6 border border-neutral-100 shadow-sm">
                            <span class="inline-block px-3 py-1 text-xs font-bold bg-amber-50 text-amber-600 rounded-full mb-3">Minggu 11-12</span>
                            <h3 class="text-lg font-bold text-neutral-900 mb-2">Presentasi & Wisuda</h3>
                            <p class="text-neutral-500 text-sm leading-relaxed">Presentasikan proyekmu di Demo Day, dapatkan sertifikat, dan bergabung dalam jaringan alumni Mahreen Indonesia.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- =============================================
         BENEFIT PROGRAM
         ============================================= -->
    <section class="relative py-24 sm:py-32 bg-neutral-50">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

            <!-- Section Header -->
            <div class="reveal max-w-3xl mx-auto text-center mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 border border-primary-100 mb-6">
                    <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                    </svg>
                    <span class="text-sm font-semibold text-primary-700 tracking-wide">Benefit</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-neutral-900 leading-tight mb-6">
                    Apa yang Kamu <span class="text-gradient-dark">Dapatkan?</span>
                </h2>
                <div class="section-divider mx-auto mb-8"></div>
            </div>

            <!-- Benefit Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <!-- Benefit 1 -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 border border-neutral-100 shadow-sm text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 mb-2">Sertifikat</h3>
                    <p class="text-neutral-500 text-sm leading-relaxed">Sertifikat kompetensi yang diakui industri untuk portofoliomu.</p>
                </div>

                <!-- Benefit 2 -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 border border-neutral-100 shadow-sm text-center" style="transition-delay: 0.1s;">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 mb-2">Mentoring 1-on-1</h3>
                    <p class="text-neutral-500 text-sm leading-relaxed">Bimbingan langsung dari mentor profesional berpengalaman.</p>
                </div>

                <!-- Benefit 3 -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 border border-neutral-100 shadow-sm text-center" style="transition-delay: 0.2s;">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-100 to-emerald-200 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 mb-2">Portfolio Nyata</h3>
                    <p class="text-neutral-500 text-sm leading-relaxed">Bangun portofolio dari proyek nyata yang berdampak.</p>
                </div>

                <!-- Benefit 4 -->
                <div class="reveal card-hover group bg-white rounded-2xl p-8 border border-neutral-100 shadow-sm text-center" style="transition-delay: 0.3s;">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 mb-2">Networking</h3>
                    <p class="text-neutral-500 text-sm leading-relaxed">Terhubung dengan komunitas profesional dan alumni.</p>
                </div>

            </div>
        </div>
    </section>


    <!-- =============================================
         CTA
         ============================================= -->
    <section class="relative cta-gradient py-20 sm:py-24 overflow-hidden">
        <div class="relative z-10 max-w-4xl mx-auto px-6 sm:px-8 text-center">
            <div class="reveal">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight mb-6">
                    Siap Memulai Perjalananmu?
                </h2>
                <p class="max-w-2xl mx-auto text-lg text-white/70 leading-relaxed mb-10 font-light">
                    Daftar sekarang dan jadilah bagian dari generasi digital Indonesia yang berdampak.
                </p>
                <a href="/kontak"
                   class="btn-secondary group inline-flex items-center gap-3 px-10 py-5 bg-white text-primary-700 font-bold rounded-xl text-lg shadow-2xl shadow-black/20 hover:bg-primary-50 hover:text-primary-800 transition-all duration-300">
                    Daftar Sekarang
                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

@endsection
