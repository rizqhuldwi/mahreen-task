@extends('layouts.layout')

@section('title', 'Kontak')
@section('meta_description', 'Hubungi Mahreen Indonesia. Kirim pesan, tanyakan tentang program, atau datang langsung ke kantor kami.')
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
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-950 via-primary-900 to-indigo-900"></div>
        <div class="absolute inset-0 page-hero-overlay"></div>

        <!-- Decorative -->
        <div class="absolute top-20 right-20 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-primary-500/10 rounded-full blur-3xl"></div>

        <div class="particle w-2 h-2 bg-emerald-400/20 top-1/4 left-1/3" style="animation-delay: 0s;"></div>
        <div class="particle w-3 h-3 bg-primary-300/15 bottom-1/3 right-1/4" style="animation-delay: 2s;"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-6 sm:px-8 text-center">
            <div class="animate-fade-in-up inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 mb-8 shadow-lg">
                <svg class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
                <span class="text-sm font-medium text-white/90 tracking-wide">Hubungi Kami</span>
            </div>

            <h1 class="animate-fade-in-up animation-delay-200 text-4xl sm:text-5xl md:text-6xl font-extrabold text-white leading-[1.1] tracking-tight mb-6" style="opacity: 0;">
                Mari <span class="text-gradient">Terhubung</span>
            </h1>

            <p class="animate-fade-in-up animation-delay-400 max-w-2xl mx-auto text-lg text-white/60 leading-relaxed font-light" style="opacity: 0;">
                Punya pertanyaan atau ingin bergabung? Kami siap membantu. Kirim pesan dan tim kami akan merespon dalam 24 jam.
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
         CONTACT SECTION
         ============================================= -->
    <section class="relative py-24 sm:py-32 bg-neutral-50">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 lg:gap-16">

                <!-- Contact Info -->
                <div class="lg:col-span-2">
                    <div class="reveal">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 border border-primary-100 mb-6">
                            <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                            <span class="text-sm font-semibold text-primary-700 tracking-wide">Informasi Kontak</span>
                        </div>

                        <h2 class="text-3xl sm:text-4xl font-extrabold text-neutral-900 leading-tight mb-4">
                            Kami Siap <span class="text-gradient-dark">Membantu</span>
                        </h2>
                        <div class="section-divider mb-8"></div>
                        <p class="text-neutral-500 leading-relaxed mb-10">
                            Jangan ragu untuk menghubungi kami. Tim kami dengan senang hati akan menjawab semua pertanyaanmu tentang program internship.
                        </p>

                        <!-- Contact Cards -->
                        <div class="space-y-4">

                            <!-- Email -->
                            <div class="card-hover bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-neutral-900">Email</p>
                                    <p class="text-neutral-500 text-sm">info@mahreen.id</p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="card-hover bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-100 to-emerald-200 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-neutral-900">Telepon</p>
                                    <p class="text-neutral-500 text-sm">+62 812 3456 7890</p>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="card-hover bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-neutral-900">Alamat</p>
                                    <p class="text-neutral-500 text-sm">Jl. Nusantara Kreatif No. 10, Kota Cendekia</p>
                                </div>
                            </div>

                            <!-- Working Hours -->
                            <div class="card-hover bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-neutral-900">Jam Kerja</p>
                                    <p class="text-neutral-500 text-sm">Senin - Jumat, 09:00 - 17:00 WIB</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-3">
                    <div class="reveal bg-white rounded-2xl p-8 lg:p-10 border border-neutral-100 shadow-sm">
                        <h3 class="text-xl font-bold text-neutral-900 mb-2">Kirim Pesan</h3>
                        <p class="text-neutral-500 text-sm mb-8">Isi formulir di bawah ini dan kami akan menghubungimu secepatnya.</p>

                        <form id="contact-form" class="space-y-6">
                            @csrf

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <!-- Name -->
                                <div>
                                    <label for="contact-name" class="block text-sm font-semibold text-neutral-700 mb-2">Nama Lengkap</label>
                                    <input type="text" id="contact-name" name="name" required
                                           class="form-input w-full px-4 py-3 rounded-xl border border-neutral-200 bg-neutral-50 text-neutral-800 placeholder-neutral-400 text-sm transition-all duration-300"
                                           placeholder="Masukkan nama lengkap">
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="contact-email" class="block text-sm font-semibold text-neutral-700 mb-2">Email</label>
                                    <input type="email" id="contact-email" name="email" required
                                           class="form-input w-full px-4 py-3 rounded-xl border border-neutral-200 bg-neutral-50 text-neutral-800 placeholder-neutral-400 text-sm transition-all duration-300"
                                           placeholder="nama@email.com">
                                </div>
                            </div>

                            <!-- Subject -->
                            <div>
                                <label for="contact-subject" class="block text-sm font-semibold text-neutral-700 mb-2">Subjek</label>
                                <select id="contact-subject" name="subject"
                                        class="form-input w-full px-4 py-3 rounded-xl border border-neutral-200 bg-neutral-50 text-neutral-800 text-sm transition-all duration-300">
                                    <option value="" disabled selected>Pilih subjek</option>
                                    <option value="program">Informasi Program</option>
                                    <option value="pendaftaran">Pendaftaran</option>
                                    <option value="partnership">Partnership</option>
                                    <option value="mentoring">Mentoring</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                            <!-- Message -->
                            <div>
                                <label for="contact-message" class="block text-sm font-semibold text-neutral-700 mb-2">Pesan</label>
                                <textarea id="contact-message" name="message" rows="5" required
                                          class="form-input w-full px-4 py-3 rounded-xl border border-neutral-200 bg-neutral-50 text-neutral-800 placeholder-neutral-400 text-sm transition-all duration-300 resize-none"
                                          placeholder="Tulis pesanmu di sini..."></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" id="btn-submit-contact"
                                    class="btn-primary group w-full inline-flex items-center justify-center gap-3 px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl text-base shadow-lg shadow-primary-600/25">
                                Kirim Pesan
                                <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                </svg>
                            </button>
                        </form>

                        <!-- Success Message (Hidden) -->
                        <div id="form-success" class="hidden mt-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-emerald-800">Pesan Terkirim!</p>
                                    <p class="text-xs text-emerald-600">Terima kasih, kami akan menghubungimu dalam 24 jam.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- =============================================
         FAQ SECTION
         ============================================= -->
    <section class="relative py-24 sm:py-32 bg-white">
        <div class="max-w-4xl mx-auto px-6 sm:px-8 lg:px-12">

            <!-- Section Header -->
            <div class="reveal max-w-3xl mx-auto text-center mb-16">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-50 border border-amber-100 mb-6">
                    <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                    </svg>
                    <span class="text-sm font-semibold text-amber-700 tracking-wide">FAQ</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-neutral-900 leading-tight mb-6">
                    Pertanyaan <span class="text-gradient-dark">Umum</span>
                </h2>
                <div class="section-divider mx-auto mb-8"></div>
            </div>

            <!-- Accordion -->
            <div class="reveal space-y-4">

                <!-- FAQ 1 -->
                <div class="bg-white rounded-2xl border border-neutral-100 shadow-sm overflow-hidden">
                    <button class="accordion-toggle w-full flex items-center justify-between px-6 py-5 text-left hover:bg-neutral-50 transition-colors duration-300">
                        <span class="text-base font-semibold text-neutral-900 pr-4">Apa saja persyaratan untuk mengikuti program?</span>
                        <svg class="accordion-icon w-5 h-5 text-neutral-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div class="accordion-content">
                        <div class="px-6 pb-5 text-neutral-500 text-sm leading-relaxed">
                            Program ini terbuka untuk mahasiswa aktif atau fresh graduate (maksimal 2 tahun setelah lulus) dari semua jurusan. Kamu hanya perlu memiliki passion di bidang digital, laptop/komputer pribadi, dan koneksi internet yang stabil. Tidak perlu pengalaman sebelumnya — kami akan membimbingmu dari dasar!
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="bg-white rounded-2xl border border-neutral-100 shadow-sm overflow-hidden">
                    <button class="accordion-toggle w-full flex items-center justify-between px-6 py-5 text-left hover:bg-neutral-50 transition-colors duration-300">
                        <span class="text-base font-semibold text-neutral-900 pr-4">Berapa biaya program internship ini?</span>
                        <svg class="accordion-icon w-5 h-5 text-neutral-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div class="accordion-content">
                        <div class="px-6 pb-5 text-neutral-500 text-sm leading-relaxed">
                            Program ini sepenuhnya <strong class="text-neutral-700">GRATIS</strong>! Kami berkomitmen untuk memberikan akses pendidikan digital yang merata. Semua materi, mentoring, sertifikat, dan akses ke jaringan alumni tidak dipungut biaya apapun.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="bg-white rounded-2xl border border-neutral-100 shadow-sm overflow-hidden">
                    <button class="accordion-toggle w-full flex items-center justify-between px-6 py-5 text-left hover:bg-neutral-50 transition-colors duration-300">
                        <span class="text-base font-semibold text-neutral-900 pr-4">Apakah program ini dilakukan secara online atau offline?</span>
                        <svg class="accordion-icon w-5 h-5 text-neutral-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div class="accordion-content">
                        <div class="px-6 pb-5 text-neutral-500 text-sm leading-relaxed">
                            Program ini menggunakan format <strong class="text-neutral-700">hybrid</strong> — mayoritas kelas dan mentoring dilakukan secara online melalui Zoom dan Discord, namun ada beberapa kegiatan seperti Workshop dan Demo Day yang akan dilakukan secara offline di kota penyelenggara. Peserta dari luar kota tetap bisa mengikuti secara virtual.
                        </div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="bg-white rounded-2xl border border-neutral-100 shadow-sm overflow-hidden">
                    <button class="accordion-toggle w-full flex items-center justify-between px-6 py-5 text-left hover:bg-neutral-50 transition-colors duration-300">
                        <span class="text-base font-semibold text-neutral-900 pr-4">Berapa lama durasi program dan komitmen waktu yang diperlukan?</span>
                        <svg class="accordion-icon w-5 h-5 text-neutral-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div class="accordion-content">
                        <div class="px-6 pb-5 text-neutral-500 text-sm leading-relaxed">
                            Program berlangsung selama <strong class="text-neutral-700">12 minggu (3 bulan)</strong>. Kamu diharapkan dapat meluangkan waktu sekitar 15-20 jam per minggu untuk mengikuti kelas, mengerjakan tugas, dan berpartisipasi dalam proyek tim. Jadwal dirancang fleksibel untuk mahasiswa.
                        </div>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="bg-white rounded-2xl border border-neutral-100 shadow-sm overflow-hidden">
                    <button class="accordion-toggle w-full flex items-center justify-between px-6 py-5 text-left hover:bg-neutral-50 transition-colors duration-300">
                        <span class="text-base font-semibold text-neutral-900 pr-4">Apakah ada jaminan pekerjaan setelah program selesai?</span>
                        <svg class="accordion-icon w-5 h-5 text-neutral-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div class="accordion-content">
                        <div class="px-6 pb-5 text-neutral-500 text-sm leading-relaxed">
                            Meskipun kami tidak menjamin penempatan kerja, kami memiliki kerjasama dengan 50+ perusahaan partner yang secara aktif merekrut alumni kami. Kami juga menyediakan sesi career coaching, resume review, dan mock interview untuk mempersiapkanmu memasuki dunia kerja.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>



@endsection

@section('extra_scripts')
<script>
    // --- Contact Form Handler ---
    document.getElementById('contact-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const submitBtn = document.getElementById('btn-submit-contact');
        const successMsg = document.getElementById('form-success');

        // Simple validation
        const name = document.getElementById('contact-name').value.trim();
        const email = document.getElementById('contact-email').value.trim();
        const message = document.getElementById('contact-message').value.trim();

        if (!name || !email || !message) {
            return;
        }

        // Simulate submission
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="animate-spin w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Mengirim...
        `;

        setTimeout(function() {
            form.reset();
            submitBtn.disabled = false;
            submitBtn.innerHTML = `
                Kirim Pesan
                <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                </svg>
            `;
            successMsg.classList.remove('hidden');

            setTimeout(function() {
                successMsg.classList.add('hidden');
            }, 5000);
        }, 1500);
    });
</script>
@endsection
