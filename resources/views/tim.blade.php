@extends('layouts.layout')

@section('title', 'Tim & Mentor')
@section('meta_description', 'Kenali tim dan mentor Mahreen Indonesia. Para profesional berpengalaman yang siap membimbing perjalanan karirmu di dunia digital.')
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
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-950 via-indigo-900 to-primary-900"></div>
        <div class="absolute inset-0 page-hero-overlay"></div>

        <!-- Decorative -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-indigo-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-primary-500/10 rounded-full blur-3xl"></div>

        <div class="particle w-2 h-2 bg-indigo-400/20 top-1/4 right-1/4" style="animation-delay: 0s;"></div>
        <div class="particle w-3 h-3 bg-primary-300/15 top-1/3 left-1/4" style="animation-delay: 2s;"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-6 sm:px-8 text-center">
            <div class="animate-fade-in-up inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 mb-8 shadow-lg">
                <svg class="w-4 h-4 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                </svg>
                <span class="text-sm font-medium text-white/90 tracking-wide">Tim Kami</span>
            </div>

            <h1 class="animate-fade-in-up animation-delay-200 text-4xl sm:text-5xl md:text-6xl font-extrabold text-white leading-[1.1] tracking-tight mb-6" style="opacity: 0;">
                Orang-Orang Hebat <span class="text-gradient">di Balik Layar</span>
            </h1>

            <p class="animate-fade-in-up animation-delay-400 max-w-2xl mx-auto text-lg text-white/60 leading-relaxed font-light" style="opacity: 0;">
                Tim profesional dan mentor berpengalaman yang berdedikasi untuk membimbing perjalananmu menuju kesuksesan di dunia digital.
            </p>
        </div>

        <!-- Bottom wave -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg class="w-full h-12 text-white" viewBox="0 0 1440 48" fill="currentColor" preserveAspectRatio="none">
                <path d="M0,24 C480,48 960,0 1440,24 L1440,48 L0,48 Z"></path>
            </svg>
        </div>
    </section>


    <!-- =============================================
         LEAD TEAM
         ============================================= -->
    <section class="relative py-24 sm:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

            <!-- Section Header -->
            <div class="reveal max-w-3xl mx-auto text-center mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 border border-primary-100 mb-6">
                    <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                    </svg>
                    <span class="text-sm font-semibold text-primary-700 tracking-wide">Tim Utama</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-neutral-900 leading-tight mb-6">
                    Pimpinan <span class="text-gradient-dark">Program</span>
                </h2>
                <div class="section-divider mx-auto mb-8"></div>
                <p class="text-lg text-neutral-500 leading-relaxed font-light">
                    Para pemimpin visioner yang merancang dan mengelola program internship ini.
                </p>
            </div>

            <!-- Team Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10">

                <!-- Person 1 -->
                <div class="reveal team-card card-hover group bg-white rounded-2xl overflow-hidden border border-neutral-100 shadow-sm">
                    <div class="team-img-wrapper h-64 bg-gradient-to-br from-primary-100 to-primary-200">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&h=400&q=80"
                             alt="Ahmad Fauzan"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-lg font-bold text-neutral-900 mb-1">Ahmad Fauzan</h3>
                        <p class="text-primary-600 font-semibold text-sm mb-3">Program Director</p>
                        <p class="text-neutral-500 text-sm leading-relaxed">
                            10+ tahun pengalaman di industri teknologi. Mantan CTO startup unicorn Indonesia.
                        </p>
                        <div class="flex items-center justify-center gap-3 mt-4">
                            <a href="#" class="w-9 h-9 rounded-full bg-neutral-100 hover:bg-primary-50 flex items-center justify-center text-neutral-400 hover:text-primary-600 transition-all duration-300">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <a href="#" class="w-9 h-9 rounded-full bg-neutral-100 hover:bg-primary-50 flex items-center justify-center text-neutral-400 hover:text-primary-600 transition-all duration-300">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Person 2 -->
                <div class="reveal team-card card-hover group bg-white rounded-2xl overflow-hidden border border-neutral-100 shadow-sm" style="transition-delay: 0.15s;">
                    <div class="team-img-wrapper h-64 bg-gradient-to-br from-indigo-100 to-indigo-200">
                        <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=400&h=400&q=80"
                             alt="Sari Dewi"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-lg font-bold text-neutral-900 mb-1">Sari Dewi</h3>
                        <p class="text-indigo-600 font-semibold text-sm mb-3">Head of Education</p>
                        <p class="text-neutral-500 text-sm leading-relaxed">
                            Ahli kurikulum pendidikan digital. Berpengalaman membangun program bootcamp di 5 kota besar.
                        </p>
                        <div class="flex items-center justify-center gap-3 mt-4">
                            <a href="#" class="w-9 h-9 rounded-full bg-neutral-100 hover:bg-indigo-50 flex items-center justify-center text-neutral-400 hover:text-indigo-600 transition-all duration-300">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <a href="#" class="w-9 h-9 rounded-full bg-neutral-100 hover:bg-indigo-50 flex items-center justify-center text-neutral-400 hover:text-indigo-600 transition-all duration-300">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Person 3 -->
                <div class="reveal team-card card-hover group bg-white rounded-2xl overflow-hidden border border-neutral-100 shadow-sm" style="transition-delay: 0.3s;">
                    <div class="team-img-wrapper h-64 bg-gradient-to-br from-emerald-100 to-emerald-200">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=400&h=400&q=80"
                             alt="Budi Santoso"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-lg font-bold text-neutral-900 mb-1">Budi Santoso</h3>
                        <p class="text-emerald-600 font-semibold text-sm mb-3">Head of Partnership</p>
                        <p class="text-neutral-500 text-sm leading-relaxed">
                            Jaringan luas di industri teknologi. Menghubungkan peserta dengan peluang karir di 50+ perusahaan.
                        </p>
                        <div class="flex items-center justify-center gap-3 mt-4">
                            <a href="#" class="w-9 h-9 rounded-full bg-neutral-100 hover:bg-emerald-50 flex items-center justify-center text-neutral-400 hover:text-emerald-600 transition-all duration-300">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <a href="#" class="w-9 h-9 rounded-full bg-neutral-100 hover:bg-emerald-50 flex items-center justify-center text-neutral-400 hover:text-emerald-600 transition-all duration-300">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- =============================================
         MENTOR SECTION
         ============================================= -->
    <section class="relative py-24 sm:py-32 bg-neutral-50">
        <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-neutral-200 to-transparent"></div>

        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

            <!-- Section Header -->
            <div class="reveal max-w-3xl mx-auto text-center mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 mb-6">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                    <span class="text-sm font-semibold text-indigo-700 tracking-wide">Mentor Ahli</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-neutral-900 leading-tight mb-6">
                    Belajar dari <span class="text-gradient-dark">yang Terbaik</span>
                </h2>
                <div class="section-divider mx-auto mb-8"></div>
                <p class="text-lg text-neutral-500 leading-relaxed font-light">
                    Mentor kami adalah praktisi profesional yang aktif berkarya di industri digital Indonesia.
                </p>
            </div>

            <!-- Mentors Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <!-- Mentor 1 -->
                <div class="reveal card-hover group bg-white rounded-2xl p-6 border border-neutral-100 shadow-sm text-center">
                    <div class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 ring-4 ring-blue-50 group-hover:ring-blue-100 transition-all duration-300">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&h=200&q=80"
                             alt="Reza Pratama" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-base font-bold text-neutral-900 mb-1">Reza Pratama</h3>
                    <p class="text-blue-600 font-semibold text-xs mb-2">Web Development</p>
                    <p class="text-neutral-400 text-xs">Senior Engineer @ Tokopedia</p>
                </div>

                <!-- Mentor 2 -->
                <div class="reveal card-hover group bg-white rounded-2xl p-6 border border-neutral-100 shadow-sm text-center" style="transition-delay: 0.1s;">
                    <div class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 ring-4 ring-purple-50 group-hover:ring-purple-100 transition-all duration-300">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=200&h=200&q=80"
                             alt="Dinda Safira" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-base font-bold text-neutral-900 mb-1">Dinda Safira</h3>
                    <p class="text-purple-600 font-semibold text-xs mb-2">UI/UX Design</p>
                    <p class="text-neutral-400 text-xs">Lead Designer @ Gojek</p>
                </div>

                <!-- Mentor 3 -->
                <div class="reveal card-hover group bg-white rounded-2xl p-6 border border-neutral-100 shadow-sm text-center" style="transition-delay: 0.2s;">
                    <div class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 ring-4 ring-emerald-50 group-hover:ring-emerald-100 transition-all duration-300">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=200&h=200&q=80"
                             alt="Hendra Wijaya" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-base font-bold text-neutral-900 mb-1">Hendra Wijaya</h3>
                    <p class="text-emerald-600 font-semibold text-xs mb-2">Digital Marketing</p>
                    <p class="text-neutral-400 text-xs">CMO @ Bukalapak</p>
                </div>

                <!-- Mentor 4 -->
                <div class="reveal card-hover group bg-white rounded-2xl p-6 border border-neutral-100 shadow-sm text-center" style="transition-delay: 0.3s;">
                    <div class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 ring-4 ring-amber-50 group-hover:ring-amber-100 transition-all duration-300">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=200&h=200&q=80"
                             alt="Putri Ayu" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-base font-bold text-neutral-900 mb-1">Putri Ayu</h3>
                    <p class="text-amber-600 font-semibold text-xs mb-2">Data Analytics</p>
                    <p class="text-neutral-400 text-xs">Data Lead @ Traveloka</p>
                </div>

            </div>
        </div>
    </section>


    <!-- =============================================
         TESTIMONIALS
         ============================================= -->
    <section class="relative py-24 sm:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

            <!-- Section Header -->
            <div class="reveal max-w-3xl mx-auto text-center mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-50 border border-amber-100 mb-6">
                    <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                    </svg>
                    <span class="text-sm font-semibold text-amber-700 tracking-wide">Testimonial</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-neutral-900 leading-tight mb-6">
                    Kata Mereka <span class="text-gradient-dark">Tentang Kami</span>
                </h2>
                <div class="section-divider mx-auto mb-8"></div>
            </div>

            <!-- Testimonial Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Testimonial 1 -->
                <div class="reveal card-hover bg-white rounded-2xl p-8 border border-neutral-100 shadow-sm">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-neutral-600 leading-relaxed mb-6 italic">
                        "Program ini benar-benar mengubah perspektif saya tentang dunia digital. Mentor yang luar biasa dan proyek yang menantang membuat saya berkembang pesat."
                    </p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&h=100&q=80"
                                 alt="Anisa Rahma" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="text-sm font-bold text-neutral-900">Anisa Rahma</p>
                            <p class="text-xs text-neutral-400">Alumni Batch 1 — Web Dev</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="reveal card-hover bg-white rounded-2xl p-8 border border-neutral-100 shadow-sm" style="transition-delay: 0.15s;">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-neutral-600 leading-relaxed mb-6 italic">
                        "Mentoring 1-on-1 adalah fitur terbaik. Saya bisa belajar langsung dari praktisi industri dan mendapat insight yang tidak ada di buku manapun."
                    </p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=100&h=100&q=80"
                                 alt="Rizky Maulana" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="text-sm font-bold text-neutral-900">Rizky Maulana</p>
                            <p class="text-xs text-neutral-400">Alumni Batch 1 — UI/UX</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="reveal card-hover bg-white rounded-2xl p-8 border border-neutral-100 shadow-sm" style="transition-delay: 0.3s;">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-neutral-600 leading-relaxed mb-6 italic">
                        "Setelah lulus dari program ini, saya langsung mendapat tawaran pekerjaan dari 3 perusahaan teknologi. Networking di sini luar biasa!"
                    </p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&h=100&q=80"
                                 alt="Maya Putri" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="text-sm font-bold text-neutral-900">Maya Putri</p>
                            <p class="text-xs text-neutral-400">Alumni Batch 1 — Data Analytics</p>
                        </div>
                    </div>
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
                    Ingin Bergabung dengan Tim Kami?
                </h2>
                <p class="max-w-2xl mx-auto text-lg text-white/70 leading-relaxed mb-10 font-light">
                    Kami selalu mencari talenta berbakat. Hubungi kami untuk peluang kolaborasi.
                </p>
                <a href="/kontak"
                   class="btn-secondary group inline-flex items-center gap-3 px-10 py-5 bg-white text-primary-700 font-bold rounded-xl text-lg shadow-2xl shadow-black/20 hover:bg-primary-50 hover:text-primary-800 transition-all duration-300">
                    Hubungi Kami
                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

@endsection
