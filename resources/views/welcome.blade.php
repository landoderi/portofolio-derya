<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Derya — Full-Stack Web Developer</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        chartreuse: {
                            DEFAULT: '#80FF00',
                            hover: '#99FF33',
                            dark: '#59B300',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#050505] text-neutral-200 antialiased selection:bg-[#80FF00] selection:text-black">

    <!-- Background Ambient Glow (Chartreuse) -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-[#80FF00]/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute top-1/3 -right-40 w-96 h-96 bg-[#80FF00]/5 rounded-full blur-3xl"></div>
    </div>

    <!-- Navbar Wrapper (Fixed for Floating Effect) -->
    <header class="fixed top-0 left-0 right-0 z-50 flex justify-center pt-4 px-4 transition-all duration-300" id="navbar-wrapper">
        <nav id="navbar" class="w-full max-w-5xl px-6 h-16 flex items-center justify-between bg-[#050505]/85 backdrop-blur-md border border-neutral-800/80 rounded-2xl transition-all duration-300 shadow-xl shadow-black/40">
            <!-- Brand / Logo -->
            <a href="#" class="text-lg font-extrabold tracking-tight text-white flex items-center gap-2.5 group">
                <span class="w-7 h-7 rounded-lg bg-[#80FF00] flex items-center justify-center text-xs font-extrabold text-black shadow-md shadow-[#80FF00]/20 group-hover:scale-105 transition duration-300">D</span>
                <span>Derya<span class="text-[#80FF00]">.dev</span></span>
            </a>

            <!-- Navigation Links -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-neutral-400">
                <a href="#home" class="text-white hover:text-[#80FF00] transition">Home</a>
                <a href="#about" class="hover:text-[#80FF00] transition">Tentang Saya</a>
                <a href="#certificates" class="hover:text-[#80FF00] transition">Sertifikat</a>
                <a href="#contact" class="hover:text-[#80FF00] transition">Kontak</a>
            </div>

            <!-- CTA Button -->
            <a href="#contact" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#80FF00] text-black hover:bg-[#99FF33] transition duration-300 shadow-lg shadow-[#80FF00]/20 hover:scale-105">
                Hubungi Saya
            </a>
        </nav>
    </header>

    <!-- JavaScript untuk Efek Scroll Navbar -->
    <script>
        const navbar = document.getElementById('navbar');
        const navbarWrapper = document.getElementById('navbar-wrapper');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 30) {
                navbar.classList.remove('max-w-5xl', 'rounded-2xl', 'bg-[#050505]/85');
                navbar.classList.add('max-w-4xl', 'rounded-full', 'bg-[#050505]/60', 'border-neutral-700/50', 'backdrop-blur-xl');
                navbarWrapper.classList.add('pt-3');
            } else {
                navbar.classList.add('max-w-5xl', 'rounded-2xl', 'bg-[#050505]/85');
                navbar.classList.remove('max-w-4xl', 'rounded-full', 'bg-[#050505]/60', 'border-neutral-700/50', 'backdrop-blur-xl');
                navbarWrapper.classList.remove('pt-3');
            }
        });
    </script>

    <!-- Hero Section (Home) -->
    <main id="home" class="max-w-6xl mx-auto px-6 pt-32 pb-20 md:pt-40 md:pb-28">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-8">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-neutral-900 border border-neutral-800 text-xs font-semibold text-[#80FF00] transition hover:border-[#80FF00]/50">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#80FF00] opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-[#80FF00]"></span>
                    </span>
                    Tersedia untuk proyek freelance & kolaborasi
                </div>

                <div class="space-y-4">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.15]">
                        Membangun Aplikasi Web yang 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#80FF00] via-lime-300 to-emerald-400">
                            Cepat, Modern, & Skalabel.
                        </span>
                    </h1>
                    <p class="text-base sm:text-lg text-neutral-400 max-w-2xl leading-relaxed">
                        Halo, saya <strong class="text-white font-semibold">Derya</strong>. Seorang Full-Stack Web Developer yang berfokus pada pengembangan sistem web menggunakan <strong class="text-[#80FF00] font-semibold">Laravel</strong> dan antarmuka modern yang responsif.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#certificates" class="px-7 py-3.5 rounded-xl bg-[#80FF00] hover:bg-[#99FF33] text-black font-bold text-sm transition duration-300 shadow-lg shadow-[#80FF00]/25 flex items-center gap-2 hover:-translate-y-0.5">
                        <span>Lihat Sertifikat</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                    <a href="#" class="px-7 py-3.5 rounded-xl bg-neutral-900 hover:bg-neutral-800 border border-neutral-800 hover:border-[#80FF00]/50 text-white font-semibold text-sm transition duration-300 hover:-translate-y-0.5">
                        Unduh CV
                    </a>
                </div>

                <div class="pt-8 border-t border-neutral-800/80">
                    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-500 mb-4">Teknologi Utama</p>
                    <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-neutral-300">
                        <span class="px-3.5 py-1.5 rounded-lg bg-neutral-900 border border-neutral-800 hover:border-[#80FF00]/40 transition hover:text-[#80FF00]">Laravel 13</span>
                        <span class="px-3.5 py-1.5 rounded-lg bg-neutral-900 border border-neutral-800 hover:border-[#80FF00]/40 transition hover:text-[#80FF00]">PHP 8.3</span>
                        <span class="px-3.5 py-1.5 rounded-lg bg-neutral-900 border border-neutral-800 hover:border-[#80FF00]/40 transition hover:text-[#80FF00]">Tailwind CSS</span>
                        <span class="px-3.5 py-1.5 rounded-lg bg-neutral-900 border border-neutral-800 hover:border-[#80FF00]/40 transition hover:text-[#80FF00]">MySQL</span>
                        <span class="px-3.5 py-1.5 rounded-lg bg-neutral-900 border border-neutral-800 hover:border-[#80FF00]/40 transition hover:text-[#80FF00]">JavaScript</span>
                    </div>
                </div>
            </div>

            <!-- Right Visual Card (5 Columns) -->
            <div class="lg:col-span-5">
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-[#80FF00] to-emerald-400 rounded-3xl blur opacity-20 group-hover:opacity-40 transition duration-500"></div>
                    
                    <div class="relative bg-neutral-950 border border-neutral-800 rounded-3xl p-6 sm:p-8 shadow-2xl transition duration-500 group-hover:-translate-y-1">
                        <div class="flex items-center justify-between pb-6 mb-6 border-b border-neutral-800">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-neutral-700"></span>
                                <span class="w-3 h-3 rounded-full bg-neutral-700"></span>
                                <span class="w-3 h-3 rounded-full bg-[#80FF00] animate-pulse"></span>
                            </div>
                            <span class="text-xs font-mono text-neutral-500">ProfileController.php</span>
                        </div>

                        <pre class="text-xs sm:text-sm font-mono leading-relaxed overflow-x-auto text-neutral-300"><code><span class="text-[#80FF00]">class</span> <span class="text-white font-bold">Developer</span> <span class="text-[#80FF00]">extends</span> <span class="text-lime-300">Person</span>
{
    <span class="text-[#80FF00]">public string</span> <span class="text-neutral-200">$name</span> = <span class="text-lime-200">'Derya'</span>;
    <span class="text-[#80FF00]">public string</span> <span class="text-neutral-200">$role</span> = <span class="text-lime-200">'Full-Stack Dev'</span>;
    
    <span class="text-[#80FF00]">public function</span> <span class="text-white font-semibold">skills</span>(): <span class="text-lime-300">array</span>
    {
        <span class="text-[#80FF00]">return</span> [
            <span class="text-lime-200">'Clean Architecture'</span>,
            <span class="text-lime-200">'RESTful APIs'</span>,
            <span class="text-lime-200">'Modern UI/UX'</span>,
        ];
    }
}</code></pre>

                        <div class="grid grid-cols-3 gap-4 mt-8 pt-6 border-t border-neutral-800 text-center">
                            <div>
                                <div class="text-xl font-bold text-white">10+</div>
                                <div class="text-xs text-neutral-400 mt-0.5">Proyek Selesai</div>
                            </div>
                            <div class="border-x border-neutral-800">
                                <div class="text-xl font-bold text-white">2+ Thn</div>
                                <div class="text-xs text-neutral-400 mt-0.5">Pengalaman</div>
                            </div>
                            <div>
                                <div class="text-xl font-bold text-[#80FF00]">100%</div>
                                <div class="text-xs text-neutral-400 mt-0.5">Komitmen</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- About Section (Tentang Saya) -->
    <section id="about" class="max-w-6xl mx-auto px-6 py-20 md:py-28 border-t border-neutral-800/80">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- Left Info (Judul & Deskripsi) -->
            <div class="lg:col-span-5 space-y-4">
                <div class="text-xs font-bold tracking-widest text-[#80FF00] uppercase">
                    01 / KENAL LEBIH DEKAT
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    About Me
                </h2>
                <p class="text-neutral-400 text-sm sm:text-base leading-relaxed pt-2">
                    Saya Derya Aly Lazuardi, siswa kelas XII jurusan Rekayasa Perangkat Lunak di SMK Assalaam Bandung. Saya lahir di Bandung pada tanggal 8 bulan mei tahun 2009.
                </p>
            </div>

            <!-- Right Cards Grid (4 Kotak Informasi) -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                
                <!-- Card 1: Pendidikan -->
                <div class="bg-neutral-900/60 border border-neutral-800 rounded-2xl p-6 hover:border-[#80FF00]/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl group">
                    <div class="w-10 h-10 rounded-xl bg-[#80FF00]/10 border border-[#80FF00]/20 flex items-center justify-center text-[#80FF00] mb-4 group-hover:scale-110 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665-6.16 3.422A12.083 12.083 0 0112 14z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 19v-4.5A2.5 2.5 0 017.5 12h9a2.5 2.5 0 012.5 2.5V19" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white mb-2">Pendidikan</h3>
                    <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed space-y-1">
                        SDIT Darul Qolam — 2015–2021<br>
                        MTs Al Marwah — 2021–2024<br>
                        SMK Assalaam — 2024–2027<br>
                        <span class="text-neutral-300 font-medium">Kelas XII · Rekayasa Perangkat Lunak (RPL).</span>
                    </p>
                </div>

                <!-- Card 2: Minat -->
                <div class="bg-neutral-900/60 border border-neutral-800 rounded-2xl p-6 hover:border-[#80FF00]/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl group">
                    <div class="w-10 h-10 rounded-xl bg-[#80FF00]/10 border border-[#80FF00]/20 flex items-center justify-center text-[#80FF00] mb-4 group-hover:scale-110 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white mb-2">Minat</h3>
                    <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed">
                        Pengembangan web, desain antarmuka, serta cara teknologi mempermudah aktivitas sehari-hari.
                    </p>
                </div>

                <!-- Card 3: Bakat yang diasah -->
                <div class="bg-neutral-900/60 border border-neutral-800 rounded-2xl p-6 hover:border-[#80FF00]/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl group">
                    <div class="w-10 h-10 rounded-xl bg-[#80FF00]/10 border border-[#80FF00]/20 flex items-center justify-center text-[#80FF00] mb-4 group-hover:scale-110 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white mb-2">Bakat yang diasah</h3>
                    <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed">
                        Berpikir sistematis, mengeksplorasi ide visual, dan bekerja sama dalam proses pembuatan karya.
                    </p>
                </div>

                <!-- Card 4: Cita-cita -->
                <div class="bg-neutral-900/60 border border-neutral-800 rounded-2xl p-6 hover:border-[#80FF00]/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl group">
                    <div class="w-10 h-10 rounded-xl bg-[#80FF00]/10 border border-[#80FF00]/20 flex items-center justify-center text-[#80FF00] mb-4 group-hover:scale-110 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white mb-2">Cita-cita</h3>
                    <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed">
                        Terus belajar dan berkembang menjadi profesional teknologi yang menciptakan solusi bermanfaat.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- Certificates & Achievements Section -->
    <section id="certificates" class="max-w-6xl mx-auto px-6 py-20 md:py-28 border-t border-neutral-800/80">
        <div class="space-y-4 mb-12">
            <div class="text-xs font-bold tracking-widest text-[#80FF00] uppercase">
                02 / PRESTASI & DOKUMEN
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                Certificates & Achievements
            </h2>
            <p class="text-neutral-400 text-sm sm:text-base max-w-2xl leading-relaxed">
                Tempat untuk menampilkan sertifikat, prestasi, dan penghargaan yang telah diterima. Kartu di bawah ini adalah portofolio pencapaian resmi saya.
            </p>
        </div>

        <!-- Grid Container untuk Sertifikat -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center bg-neutral-950 border border-neutral-800 rounded-3xl p-6 sm:p-8 shadow-2xl transition-all duration-500 hover:border-neutral-700">
            
            <!-- Kolom Kiri: Preview Gambar Sertifikat (Border Hijau Menempel Rapat) -->
            <div class="lg:col-span-7 relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-[#80FF00] to-emerald-400 rounded-2xl blur opacity-30 group-hover:opacity-60 transition duration-500"></div>
                
                <!-- p-0 agar border hijau menempel rapat tanpa celah kosong -->
                <div class="relative bg-[#050505] border border-neutral-800 rounded-2xl overflow-hidden shadow-xl p-0">
                    <img src="{{ asset('sertivikat.png') }}" alt="Sertifikat PKL CyberLabs" class="w-full h-auto block rounded-2xl object-contain hover:scale-[1.01] transition duration-500" loading="eager" onerror="this.onerror=null;this.src='{{ asset('storage/sertivikat.png') }}'">
                </div>
            </div>

            <!-- Kolom Kanan: Detail Informasi Sertifikat -->
            <div class="lg:col-span-5 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-neutral-900 border border-neutral-800 text-xs font-semibold text-[#80FF00]">
                    <span class="w-2 h-2 rounded-full bg-[#80FF00] animate-pulse"></span>
                    SERTIFIKAT PKL · CYBERLABS
                </div>

                <div class="space-y-3">
                    <h3 class="text-xl sm:text-2xl font-bold text-white tracking-tight">
                        Sertifikat PKL Derya Aly Lazuardi
                    </h3>
                    <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed">
                        Diterbitkan oleh CyberLabs untuk penyelesaian internship di PT. Laskar Teknologi Mulia (CyberLabs), yang dilaksanakan pada tanggal 2 April 2026 sampai 30 Juni 2026.
                    </p>
                </div>

                <div class="pt-4 border-t border-neutral-800/80 flex items-center gap-4">
                    <a href="{{ asset('sertivikat.png') }}" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 rounded-xl bg-[#80FF00] hover:bg-[#99FF33] text-black font-bold text-xs transition duration-300 shadow-lg shadow-[#80FF00]/20 flex items-center gap-2 hover:-translate-y-0.5">
                        <span>Lihat Sertifikat Penuh</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="max-w-6xl mx-auto px-6 py-20 md:py-28 border-t border-neutral-800/80">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- Left Info -->
            <div class="lg:col-span-5 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-neutral-900 border border-neutral-800 text-xs font-semibold text-[#80FF00]">
                    <span class="w-2 h-2 rounded-full bg-[#80FF00] animate-pulse"></span>
                    Mari Terhubung
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Punya Proyek atau Ide Menarik? <span class="text-[#80FF00]">Mari Diskusikan.</span>
                </h2>
                
                <p class="text-neutral-400 text-sm sm:text-base leading-relaxed">
                    Saya selalu terbuka untuk peluang kolaborasi, proyek *freelance*, atau sekadar bertukar pikiran seputar pengembangan web. Silakan isi formulir di samping.
                </p>

                <div class="space-y-4 pt-4">
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-neutral-900/70 border border-neutral-800 transition hover:border-[#80FF00]/40">
                        <div class="w-10 h-10 rounded-xl bg-[#80FF00]/10 border border-[#80FF00]/25 flex items-center justify-center text-[#80FF00] shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs text-neutral-500 font-medium">Email Saya</div>
                            <div class="text-sm font-semibold text-white">derya@example.com</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-neutral-900/70 border border-neutral-800 transition hover:border-[#80FF00]/40">
                        <div class="w-10 h-10 rounded-xl bg-[#80FF00]/10 border border-[#80FF00]/25 flex items-center justify-center text-[#80FF00] shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs text-neutral-500 font-medium">Lokasi</div>
                            <div class="text-sm font-semibold text-white">Jawa Barat, Indonesia</div>
                        </div>
                    </div>
                </div>
            </div>
                
            <!-- Right Form -->
            <div class="lg:col-span-7">
                <div class="bg-neutral-950 border border-neutral-800 rounded-3xl p-6 sm:p-8 shadow-2xl relative">
                    
                    <!-- NOTIFIKASI BERHASIL (SUCCESS) -->
                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-2xl bg-[#80FF00]/10 border border-[#80FF00]/30 text-[#80FF00] text-sm font-medium flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- NOTIFIKASI GAGAL / VALIDASI (ERROR) -->
                    @if($errors->any())
                        <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-sm font-medium space-y-1">
                            <div class="flex items-center gap-2 font-semibold">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>Gagal mengirim pesan. Periksa kembali input Anda:</span>
                            </div>
                            <ul class="list-disc list-inside text-xs pl-7 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label for="name" class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Nama Lengkap</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Cth: Budi Santoso" 
                                    class="w-full bg-[#050505] border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white placeholder:text-neutral-600 focus:outline-none focus:border-[#80FF00] transition">
                            </div>

                            <div class="space-y-2">
                                <label for="email" class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Alamat Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="budi@example.com" 
                                    class="w-full bg-[#050505] border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white placeholder:text-neutral-600 focus:outline-none focus:border-[#80FF00] transition">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="subject" class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Subjek Pesan</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required placeholder="Cth: Kolaborasi Pembuatan Website" 
                                class="w-full bg-[#050505] border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white placeholder:text-neutral-600 focus:outline-none focus:border-[#80FF00] transition">
                        </div>

                        <div class="space-y-2">
                            <label for="message" class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Pesan</label>
                            <textarea id="message" name="message" rows="4" required placeholder="Tuliskan detail proyek atau pesan kamu di sini..." 
                                class="w-full bg-[#050505] border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white placeholder:text-neutral-600 focus:outline-none focus:border-[#80FF00] transition resize-none">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-4 rounded-xl bg-[#80FF00] hover:bg-[#99FF33] text-black font-bold text-sm transition duration-300 shadow-lg shadow-[#80FF00]/20 flex items-center justify-center gap-2 hover:-translate-y-0.5">
                            <span>Kirim Pesan Sekarang</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </section>

</body>
</html>