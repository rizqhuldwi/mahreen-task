<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Berkarya Untuk Indonesia - Mahreen Indonesia Internship Batch 1. Bergabung bersama kami untuk menciptakan dampak positif melalui kreativitas dan teknologi digital.')">
    <meta name="keywords" content="Mahreen Indonesia, Internship, Berkarya Untuk Indonesia, Digital, Kreativitas, Teknologi">
    <meta name="author" content="Rizqhul Dwi Rugani">
    <title>@yield('title', 'Berkarya Untuk Indonesia') | Mahreen Indonesia</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50:  '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
                        },
                        neutral: {
                            50:  '#fafafa',
                            100: '#f5f5f5',
                            200: '#e5e5e5',
                            300: '#d4d4d4',
                            400: '#a3a3a3',
                            500: '#737373',
                            600: '#525252',
                            700: '#404040',
                            800: '#262626',
                            900: '#171717',
                            950: '#0a0a0a',
                        },
                    },
                },
            },
        }
    </script>

    <style>
        /* =========================================
           SHARED STYLES & ANIMATIONS
           ========================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* --- Fade In Up Animation --- */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-60px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(60px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.85);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes shimmer {
            0%   { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50%      { transform: translateY(-12px); }
        }

        @keyframes pulse-ring {
            0%   { transform: scale(1);   opacity: 0.6; }
            100% { transform: scale(1.5); opacity: 0; }
        }

        @keyframes countUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .animate-fade-in {
            animation: fadeIn 1s ease forwards;
        }

        .animate-slide-in-left {
            animation: slideInLeft 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .animate-slide-in-right {
            animation: slideInRight 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .animate-scale-in {
            animation: scaleIn 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .animation-delay-200 { animation-delay: 0.2s; }
        .animation-delay-400 { animation-delay: 0.4s; }
        .animation-delay-600 { animation-delay: 0.6s; }
        .animation-delay-800 { animation-delay: 0.8s; }
        .animation-delay-1000 { animation-delay: 1.0s; }

        /* --- Scroll Reveal (Initially Hidden) --- */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- Hero Parallax Overlay --- */
        .hero-overlay {
            background: linear-gradient(
                180deg,
                rgba(10, 10, 10, 0.75) 0%,
                rgba(23, 37, 84, 0.80) 50%,
                rgba(10, 10, 10, 0.85) 100%
            );
        }

        /* --- Page Hero Overlay --- */
        .page-hero-overlay {
            background: linear-gradient(
                135deg,
                rgba(23, 37, 84, 0.92) 0%,
                rgba(30, 64, 175, 0.88) 50%,
                rgba(37, 99, 235, 0.85) 100%
            );
        }

        /* --- Decorative Elements --- */
        .hero-decoration::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -120px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-decoration::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        /* --- Card Hover Effects --- */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 60px -12px rgba(0, 0, 0, 0.12),
                        0 0 0 1px rgba(59, 130, 246, 0.08);
        }

        .card-hover:hover .card-icon-wrapper {
            transform: scale(1.1);
            box-shadow: 0 12px 30px -6px rgba(59, 130, 246, 0.3);
        }

        .card-icon-wrapper {
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* --- Button Styles --- */
        .btn-primary {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.15),
                transparent
            );
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px -8px rgba(37, 99, 235, 0.5);
        }

        .btn-secondary {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-secondary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent
            );
            transition: left 0.5s ease;
        }

        .btn-secondary:hover::before {
            left: 100%;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px -8px rgba(255, 255, 255, 0.2);
        }

        /* --- CTA Gradient Background --- */
        .cta-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 30%, #2563eb 70%, #3b82f6 100%);
            position: relative;
            overflow: hidden;
        }

        .cta-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .cta-gradient::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.06) 0%, transparent 60%);
            border-radius: 50%;
            pointer-events: none;
        }

        /* --- Divider Line --- */
        .section-divider {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #60a5fa);
            border-radius: 2px;
        }

        /* --- Navbar Scroll Effect --- */
        .navbar-scrolled {
            background-color: rgba(255, 255, 255, 0.97) !important;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.08),
                        0 1px 2px -1px rgba(0, 0, 0, 0.06);
            backdrop-filter: blur(20px);
        }

        .navbar-scrolled .nav-link {
            color: #404040 !important;
        }

        .navbar-scrolled .nav-link:hover {
            color: #2563eb !important;
        }

        .navbar-scrolled .nav-brand {
            color: #171717 !important;
        }

        /* Inner page navbar starts solid */
        .navbar-inner {
            background-color: rgba(255, 255, 255, 0.97) !important;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(20px);
        }

        .navbar-inner .nav-link {
            color: #404040 !important;
        }

        .navbar-inner .nav-link:hover,
        .navbar-inner .nav-link.active {
            color: #2563eb !important;
        }

        .navbar-inner .nav-brand {
            color: #171717 !important;
        }

        /* --- Floating particles --- */
        .particle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            animation: float 6s ease-in-out infinite;
        }

        /* --- Subtle text gradient --- */
        .text-gradient {
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 50%, #2563eb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .text-gradient-dark {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 50%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* --- Selection color --- */
        ::selection {
            background-color: rgba(59, 130, 246, 0.2);
            color: #1e3a8a;
        }

        /* --- Smooth scrollbar --- */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #fafafa;
        }

        ::-webkit-scrollbar-thumb {
            background: #d4d4d4;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a3a3a3;
        }

        /* --- Timeline --- */
        .timeline-line {
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, #2563eb, #60a5fa, #2563eb);
            transform: translateX(-50%);
        }

        @media (max-width: 768px) {
            .timeline-line {
                left: 24px;
            }
        }

        /* --- Accordion --- */
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .accordion-content.open {
            max-height: 500px;
        }

        .accordion-icon {
            transition: transform 0.3s ease;
        }

        .accordion-icon.rotated {
            transform: rotate(180deg);
        }

        /* --- Form focus --- */
        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        /* --- Team card image --- */
        .team-img-wrapper {
            overflow: hidden;
            border-radius: 1rem;
        }

        .team-img-wrapper img {
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .team-card:hover .team-img-wrapper img {
            transform: scale(1.08);
        }

        /* --- Stat counter --- */
        .stat-number {
            animation: countUp 0.6s ease forwards;
        }

        @yield('extra_styles')
    </style>
</head>

<body class="font-inter bg-white text-neutral-800 antialiased">

    <!-- =============================================
         NAVIGATION BAR
         ============================================= -->
    <header id="navbar"
            class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 ease-out @yield('navbar_class')">
        <nav class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="flex items-center justify-between h-20">
                <!-- Brand -->
                <a href="/" class="nav-brand flex items-center gap-3 @yield('brand_color', 'text-white') transition-colors duration-300">
                    <div class="w-9 h-9 rounded-lg bg-primary-600 flex items-center justify-center shadow-lg shadow-primary-600/30">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold tracking-tight">Mahreen Indonesia</span>
                </a>

                <!-- Desktop Nav Links -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="/" class="nav-link px-4 py-2 text-sm font-medium @yield('nav_text_color', 'text-white/80 hover:text-white') rounded-lg transition-colors duration-300 {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                    <a href="/program" class="nav-link px-4 py-2 text-sm font-medium @yield('nav_text_color', 'text-white/80 hover:text-white') rounded-lg transition-colors duration-300 {{ request()->is('program') ? 'active' : '' }}">Program</a>
                    <a href="/tim" class="nav-link px-4 py-2 text-sm font-medium @yield('nav_text_color', 'text-white/80 hover:text-white') rounded-lg transition-colors duration-300 {{ request()->is('tim') ? 'active' : '' }}">Tim & Mentor</a>
                    <a href="/kontak" class="nav-link px-4 py-2 text-sm font-medium @yield('nav_text_color', 'text-white/80 hover:text-white') rounded-lg transition-colors duration-300 {{ request()->is('kontak') ? 'active' : '' }}">Kontak</a>
                    <a href="/kontak"
                       class="ml-3 px-5 py-2.5 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-lg transition-all duration-300 shadow-lg shadow-primary-600/25 hover:shadow-primary-600/40 hover:-translate-y-0.5">
                        Mulai Sekarang
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn"
                        class="md:hidden p-2 rounded-lg @yield('mobile_btn_color', 'text-white/80 hover:text-white hover:bg-white/10') transition-all duration-300"
                        aria-label="Toggle menu">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden pb-6">
                <div class="flex flex-col gap-1 bg-white rounded-2xl p-4 border border-neutral-200 shadow-xl">
                    <a href="/" class="mobile-nav-link px-4 py-3 text-sm font-medium text-neutral-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all duration-300 {{ request()->is('/') ? 'bg-primary-50 text-primary-600' : '' }}">Beranda</a>
                    <a href="/program" class="mobile-nav-link px-4 py-3 text-sm font-medium text-neutral-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all duration-300 {{ request()->is('program') ? 'bg-primary-50 text-primary-600' : '' }}">Program</a>
                    <a href="/tim" class="mobile-nav-link px-4 py-3 text-sm font-medium text-neutral-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all duration-300 {{ request()->is('tim') ? 'bg-primary-50 text-primary-600' : '' }}">Tim & Mentor</a>
                    <a href="/kontak" class="mobile-nav-link px-4 py-3 text-sm font-medium text-neutral-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all duration-300 {{ request()->is('kontak') ? 'bg-primary-50 text-primary-600' : '' }}">Kontak</a>
                    <a href="/kontak"
                       class="mt-2 px-4 py-3 text-sm font-semibold text-white text-center bg-primary-600 hover:bg-primary-700 rounded-xl transition-all duration-300">
                        Mulai Sekarang
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- =============================================
         MAIN CONTENT
         ============================================= -->
    @yield('content')

    <!-- =============================================
         FOOTER
         ============================================= -->
    <footer class="bg-neutral-900 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

            <!-- Footer Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">

                <!-- Brand Column -->
                <div class="md:col-span-1">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" />
                            </svg>
                        </div>
                        <span class="text-white font-semibold tracking-tight">Mahreen Indonesia</span>
                    </div>
                    <p class="text-neutral-400 text-sm leading-relaxed">
                        Berkarya Untuk Indonesia melalui kreativitas dan teknologi digital.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold text-sm mb-4 tracking-wide uppercase">Navigasi</h4>
                    <ul class="space-y-3">
                        <li><a href="/" class="text-neutral-400 hover:text-white text-sm transition-colors duration-300">Beranda</a></li>
                        <li><a href="/program" class="text-neutral-400 hover:text-white text-sm transition-colors duration-300">Program</a></li>
                        <li><a href="/tim" class="text-neutral-400 hover:text-white text-sm transition-colors duration-300">Tim & Mentor</a></li>
                        <li><a href="/kontak" class="text-neutral-400 hover:text-white text-sm transition-colors duration-300">Kontak</a></li>
                    </ul>
                </div>

                <!-- Program -->
                <div>
                    <h4 class="text-white font-semibold text-sm mb-4 tracking-wide uppercase">Program</h4>
                    <ul class="space-y-3">
                        <li><a href="/program" class="text-neutral-400 hover:text-white text-sm transition-colors duration-300">Web Development</a></li>
                        <li><a href="/program" class="text-neutral-400 hover:text-white text-sm transition-colors duration-300">UI/UX Design</a></li>
                        <li><a href="/program" class="text-neutral-400 hover:text-white text-sm transition-colors duration-300">Digital Marketing</a></li>
                        <li><a href="/program" class="text-neutral-400 hover:text-white text-sm transition-colors duration-300">Data Analytics</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-white font-semibold text-sm mb-4 tracking-wide uppercase">Hubungi Kami</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-neutral-400 text-sm">
                            <svg class="w-4 h-4 text-primary-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            info@mahreen.id
                        </li>
                        <li class="flex items-center gap-2 text-neutral-400 text-sm">
                            <svg class="w-4 h-4 text-primary-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                            +62 812 3456 7890
                        </li>
                        <li class="flex items-start gap-2 text-neutral-400 text-sm">
                            <svg class="w-4 h-4 text-primary-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            Kota Cendekia, Indonesia
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-neutral-800 pt-8">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <!-- Credit -->
                    <p class="text-sm text-neutral-400">
                        Karya oleh <span class="font-semibold text-white">Rizqhul Dwi Rugani</span> — Mahreen Indonesia Internship Batch 1
                    </p>

                    <!-- Copyright -->
                    <p class="text-xs text-neutral-600">
                        &copy; {{ date('Y') }} Mahreen Indonesia. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- =============================================
         SHARED JAVASCRIPT
         ============================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- Navbar Scroll Effect ---
            const navbar = document.getElementById('navbar');
            const isInnerPage = navbar.classList.contains('navbar-inner');

            function handleNavbarScroll() {
                if (!isInnerPage) {
                    if (window.scrollY > 80) {
                        navbar.classList.add('navbar-scrolled');
                    } else {
                        navbar.classList.remove('navbar-scrolled');
                    }
                }
            }

            window.addEventListener('scroll', handleNavbarScroll, { passive: true });
            handleNavbarScroll();

            // --- Mobile Menu Toggle ---
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            mobileMenuBtn.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });

            document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    mobileMenu.classList.add('hidden');
                });
            });

            // --- Smooth Scroll for anchor links ---
            document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    const targetEl = document.querySelector(targetId);

                    if (targetEl) {
                        const navbarHeight = navbar.offsetHeight;
                        const targetPosition = targetEl.getBoundingClientRect().top + window.pageYOffset - navbarHeight;

                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // --- Scroll Reveal Animation ---
            const revealElements = document.querySelectorAll('.reveal');

            function revealOnScroll() {
                const windowHeight = window.innerHeight;

                revealElements.forEach(function (el) {
                    const elementTop = el.getBoundingClientRect().top;
                    const revealPoint = windowHeight - 100;

                    if (elementTop < revealPoint) {
                        el.classList.add('revealed');
                    }
                });
            }

            window.addEventListener('scroll', revealOnScroll, { passive: true });
            revealOnScroll();

            // --- Counter Animation ---
            const counters = document.querySelectorAll('.counter');
            const counterObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const target = parseInt(counter.getAttribute('data-target'));
                        const suffix = counter.getAttribute('data-suffix') || '';
                        const duration = 2000;
                        const startTime = performance.now();

                        function updateCounter(currentTime) {
                            const elapsed = currentTime - startTime;
                            const progress = Math.min(elapsed / duration, 1);
                            const eased = 1 - Math.pow(1 - progress, 3);
                            const current = Math.round(target * eased);
                            counter.textContent = current.toLocaleString('id-ID') + suffix;

                            if (progress < 1) {
                                requestAnimationFrame(updateCounter);
                            }
                        }

                        requestAnimationFrame(updateCounter);
                        counterObserver.unobserve(counter);
                    }
                });
            }, { threshold: 0.5 });

            counters.forEach(function (counter) {
                counterObserver.observe(counter);
            });

            // --- Accordion ---
            document.querySelectorAll('.accordion-toggle').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('.accordion-icon');

                    // Close all others
                    document.querySelectorAll('.accordion-content').forEach(function (c) {
                        if (c !== content) {
                            c.classList.remove('open');
                            c.previousElementSibling.querySelector('.accordion-icon').classList.remove('rotated');
                        }
                    });

                    content.classList.toggle('open');
                    icon.classList.toggle('rotated');
                });
            });
        });
    </script>

    @yield('extra_scripts')

</body>
</html>
