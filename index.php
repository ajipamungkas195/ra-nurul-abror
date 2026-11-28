<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RA Nurul Abror Cibinong - Terdepan, Prima, Juara</title>
    <meta name="description" content="Website Resmi RA Nurul Abror Cibinong, Kabupaten Bogor. Berdiri sejak 2001, membentuk peserta didik berkarakter, disiplin, dan berakhlak mulia.">
    
    <!-- Google Fonts: Plus Jakarta Sans & Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['"Nunito"', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f0f8ff',
                            100: '#e0f0fe',
                            200: '#bae2fd',
                            500: '#0b84d8',
                            600: '#006eb8',
                            700: '#005896',
                            800: '#054a7c',
                            900: '#0a3e67',
                        },
                        accent: {
                            300: '#fde047',
                            400: '#facc15',
                            500: '#eab308',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-700 antialiased">

    <!-- NAVBAR STICKY -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-100 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 sm:h-20 flex items-center justify-between">
            <!-- Brand / Logo Resmi -->
            <a href="#" class="flex items-center gap-3">
                <img src="assets/img/logo.jpeg" alt="Logo RA Nurul Abror Cibinong" class="w-11 h-11 sm:w-12 sm:h-12 object-contain rounded-lg">
                <div>
                    <span class="font-display font-extrabold text-slate-800 text-base sm:text-lg block leading-tight">RA Nurul Abror</span>
                    <span class="text-xs text-primary-600 font-bold block">Terdepan, Prima, Juara</span>
                </div>
            </a>

            <!-- Menu Desktop -->
            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="#profil" class="hover:text-primary-600 transition">Profil</a>
                <a href="#visimisi" class="hover:text-primary-600 transition">Visi & Misi</a>
                <a href="#program" class="hover:text-primary-600 transition">Program</a>
                <a href="#galeri" class="hover:text-primary-600 transition">Galeri</a>
                <a href="#ppdb" class="hover:text-primary-600 transition">Info PPDB</a>
                <a href="#kontak" class="hover:text-primary-600 transition">Lokasi</a>
            </nav>

            <!-- CTA Button -->
            <div class="flex items-center gap-2">
                <a href="#ppdb" class="bg-primary-600 hover:bg-primary-700 text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-full shadow-sm transition">
                    Info PPDB 2027
                </a>
                <!-- Mobile Menu Button -->
                <button id="menuBtn" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Buka Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Menu Mobile Dropdown -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-b border-slate-100 px-4 pt-2 pb-4 space-y-2 text-sm font-semibold text-slate-700">
            <a href="#profil" class="block py-2 hover:text-primary-600">Profil & Sambutan</a>
            <a href="#visimisi" class="block py-2 hover:text-primary-600">Visi & Misi</a>
            <a href="#program" class="block py-2 hover:text-primary-600">Program & Kelas</a>
            <a href="#galeri" class="block py-2 hover:text-primary-600">Galeri Kegiatan</a>
            <a href="#ppdb" class="block py-2 hover:text-primary-600">Info & Formulir PPDB</a>
            <a href="#kontak" class="block py-2 hover:text-primary-600">Lokasi & Kontak</a>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="relative overflow-hidden bg-gradient-to-br from-primary-50 via-white to-amber-50/50 pt-10 pb-16 sm:pt-16 sm:pb-24">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-10 items-center">
            <div class="space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 bg-white border border-primary-200 text-primary-700 text-xs font-bold px-3.5 py-1.5 rounded-full shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-primary-600 animate-pulse"></span>
                    Pendaftaran PPDB Dibuka Mulai Januari 2027
                </div>
                <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-slate-900 leading-tight">
                    Bersama Mewujudkan Generasi <span class="text-primary-600">Berkarakter, Disiplin,</span> dan <span class="text-amber-500">Berakhlak Mulia</span>
                </h1>
                <p class="text-slate-600 text-base sm:text-lg leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Lembaga pendidikan anak usia dini berbasis Islam di Cibinong sejak tahun 2001. Menghadirkan lingkungan belajar yang aman, religius, dan inspiratif.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start pt-2">
                    <a href="#ppdb" class="bg-primary-600 hover:bg-primary-700 text-white font-bold px-7 py-3.5 rounded-full shadow-md shadow-primary-600/25 transition text-center">
                        Daftar / Tanya PPDB
                    </a>
                    <a href="#visimisi" class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold px-7 py-3.5 rounded-full transition text-center">
                        Lihat Visi & Misi
                    </a>
                </div>
                <!-- Legalitas Singkat Resmi (Dari SK Kemenag 2001) -->
                <div class="pt-4 flex flex-wrap justify-center lg:justify-start gap-2.5 text-xs text-slate-600 font-medium">
                    <span class="bg-primary-600 text-white px-3 py-1.5 rounded-lg font-bold shadow-sm">Berdiri Sejak 2001</span>
                    <span class="bg-white/90 px-3 py-1.5 rounded-lg border border-slate-200/80">NPSN: <strong class="text-slate-800">69733244</strong></span>
                    <span class="bg-white/90 px-3 py-1.5 rounded-lg border border-slate-200/80">NSM: <strong class="text-slate-800">101232010036</strong></span>
                    <span class="bg-white/90 px-3 py-1.5 rounded-lg border border-slate-200/80">SK Izin: <strong class="text-slate-800">Mi-10/I/PP.00.4/657/2001</strong></span>
                </div>
            </div>

            <!-- Hero Visual / Logo & Foto Sekolah -->
            <div class="relative">
                <div class="aspect-[4/3] rounded-3xl overflow-hidden bg-gradient-to-br from-primary-600 to-primary-800 border-4 border-white shadow-xl flex flex-col items-center justify-center text-center p-6 text-white">
                    <!-- Jika sudah ada foto kegiatan terbaik, ganti blok ini dengan <img src="assets/img/hero.jpg" class="w-full h-full object-cover" alt="Kegiatan RA Nurul Abror"> -->
                    <img src="assets/img/logo.jpeg" alt="Logo RA Nurul Abror" class="w-28 h-28 sm:w-36 sm:h-36 object-contain bg-white p-3 rounded-2xl shadow-lg mb-4">
                    <p class="font-display font-extrabold text-xl sm:text-2xl tracking-wide">RA NURUL ABROR</p>
                    <span class="mt-1 inline-block bg-accent-400 text-slate-900 font-display font-extrabold text-xs sm:text-sm px-4 py-1 rounded-full">
                        Terdepan, Prima, Juara
                    </span>
                    <p class="text-xs text-primary-100 mt-3 max-w-xs">Cibinong - Kabupaten Bogor • Sejak 7 September 2001</p>
                </div>
                <!-- Floating Badge -->
                <div class="hidden sm:flex items-center gap-3 bg-white p-4 rounded-2xl shadow-lg border border-slate-100 absolute -bottom-5 -left-5">
                    <div class="w-11 h-11 rounded-xl bg-accent-400/20 text-amber-600 flex items-center justify-center font-extrabold text-xl">25+</div>
                    <div>
                        <p class="text-xs text-slate-500 font-medium">Tahun Mengabdi</p>
                        <p class="text-sm font-bold text-slate-800">Terdaftar Resmi Kemenag</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROFIL, LEGALITAS & SAMBUTAN KEPALA SEKOLAH -->
    <section id="profil" class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-10">
            <!-- Sambutan Kepala RA -->
            <div class="bg-primary-50/60 border border-primary-100 rounded-3xl p-6 sm:p-10 grid md:grid-cols-12 gap-8 items-center">
                <div class="md:col-span-4 flex flex-col items-center text-center">
                    <div class="w-36 h-36 sm:w-44 sm:h-44 rounded-2xl bg-white p-3 shadow-md border border-primary-100 flex items-center justify-center">
                        <!-- Ganti dengan foto Bapak Usup jika sudah ada: assets/img/kepala-ra.jpg -->
                        <img src="assets/img/logo.jpeg" alt="RA Nurul Abror Cibinong" class="w-full h-full object-contain">
                    </div>
                    <div class="mt-4">
                        <p class="font-display font-extrabold text-slate-900 text-base">USUP, S.Pd.I., M.Pd.</p>
                        <p class="text-xs font-semibold text-primary-600">Kepala RA Nurul Abror Cibinong</p>
                    </div>
                </div>
                <div class="md:col-span-8 space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-primary-600">Sambutan Kepala RA Nurul Abror</span>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">Selamat Datang di Website Resmi RA Nurul Abror</h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        <em>Assalamu'alaikum Warahmatullahi Wabarakatuh.</em>
                    </p>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Puji syukur ke hadirat Allah SWT atas segala rahmat dan karunia-Nya. Website ini hadir sebagai media informasi, komunikasi, dan publikasi berbagai kegiatan serta program pendidikan RA Nurul Abror.
                    </p>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Kami berkomitmen menyelenggarakan pendidikan anak usia dini yang berkualitas dengan mengedepankan pembentukan karakter, kedisiplinan, kemandirian, kreativitas, dan akhlak mulia melalui pembelajaran yang aktif, menyenangkan, dan bermakna.
                    </p>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Dengan semangat kolaborasi antara madrasah, orang tua, dan masyarakat, kami terus berupaya menciptakan lingkungan belajar yang aman, religius, inspiratif, serta berorientasi pada tumbuh kembang anak secara optimal.
                    </p>
                </div>
            </div>

            <!-- Identitas & Legalitas Resmi Lembaga -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 font-semibold">NPSN & NSM</p>
                    <p class="font-display font-extrabold text-base text-slate-900 mt-1">69733244 / 101232010036</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Terdaftar di Kemenag & Kemendikdasmen</p>
                </div>
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 font-semibold">SK Izin Operasional</p>
                    <p class="font-display font-extrabold text-sm text-slate-900 mt-1">Mi-10/I/PP.00.4/657/2001</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Ditetapkan 7 September 2001</p>
                </div>
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 font-semibold">Nomor Piagam Pendirian</p>
                    <p class="font-display font-extrabold text-sm text-slate-900 mt-1">D/Mi-10/RA/PP.004/19/2001</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Kantor Depag Kab. Bogor</p>
                </div>
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 font-semibold">Moto Lembaga</p>
                    <p class="font-display font-extrabold text-base text-primary-600 mt-1">Terdepan, Prima, Juara</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Kel. Tengah, Cibinong, Bogor</p>
                </div>
            </div>
        </div>
    </section>

    <!-- VISI & MISI RESMI -->
    <section id="visimisi" class="py-16 sm:py-20 bg-slate-50 border-y border-slate-200/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-12">
            <!-- Visi Banner -->
            <div class="bg-primary-600 text-white rounded-3xl p-8 sm:p-10 text-center shadow-lg relative overflow-hidden">
                <span class="inline-block bg-accent-400 text-slate-900 font-display font-extrabold text-xs uppercase tracking-widest px-4 py-1.5 rounded-full mb-4">
                    Visi RA Nurul Abror
                </span>
                <blockquote class="font-display font-extrabold text-xl sm:text-3xl leading-snug max-w-4xl mx-auto">
                    “MENJADI RA UNGGULAN YANG MEMBENTUK PESERTA DIDIK BERKARAKTER, DISIPLIN, DAN BERAKHLAK MULIA MELALUI KETELADANAN DAN BUDAYA KERJA PROFESIONAL.”
                </blockquote>
            </div>

            <!-- 6 Misi Sekolah -->
            <div>
                <div class="text-center max-w-2xl mx-auto mb-8 space-y-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-primary-600">Arah & Komitmen Pendidikan</span>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">Misi RA Nurul Abror</h2>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Misi 1 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200/70 shadow-sm hover:border-primary-300 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-9 h-9 rounded-xl bg-primary-600 text-white font-display font-extrabold flex items-center justify-center shrink-0">1</span>
                            <h3 class="font-display font-bold text-base text-slate-900 leading-snug">Menanamkan Nilai Akhlak Mulia & Kedisiplinan</h3>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Membiasakan salam, doa, kalimat thayyibah, sikap sopan santun, mematuhi aturan kelas, menjaga kebersihan, serta sikap jujur dan peduli sejak usia dini.
                        </p>
                    </div>

                    <!-- Misi 2 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200/70 shadow-sm hover:border-primary-300 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-9 h-9 rounded-xl bg-primary-600 text-white font-display font-extrabold flex items-center justify-center shrink-0">2</span>
                            <h3 class="font-display font-bold text-base text-slate-900 leading-snug">Pembelajaran Aktif, Menyenangkan & Bermakna</h3>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Menerapkan metode bermain, eksplorasi, proyek, dan kegiatan kreatif sesuai tahap perkembangan anak untuk menumbuhkan rasa ingin tahu.
                        </p>
                    </div>

                    <!-- Misi 3 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200/70 shadow-sm hover:border-primary-300 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-9 h-9 rounded-xl bg-primary-600 text-white font-display font-extrabold flex items-center justify-center shrink-0">3</span>
                            <h3 class="font-display font-bold text-base text-slate-900 leading-snug">Guru Sebagai Role Model Karakter & Etika</h3>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Menjadikan guru teladan dalam ibadah, sikap disiplin, ramah, bertanggung jawab, serta menjaga komunikasi positif dengan warga sekolah.
                        </p>
                    </div>

                    <!-- Misi 4 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200/70 shadow-sm hover:border-primary-300 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-9 h-9 rounded-xl bg-primary-600 text-white font-display font-extrabold flex items-center justify-center shrink-0">4</span>
                            <h3 class="font-display font-bold text-base text-slate-900 leading-snug">Lingkungan Belajar Aman, Religius & Inspiratif</h3>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Menghadirkan lingkungan bersih, aman, pembiasaan ibadah harian, serta ruang kelas yang menampilkan karya agar anak merasa bahagia dan percaya diri.
                        </p>
                    </div>

                    <!-- Misi 5 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200/70 shadow-sm hover:border-primary-300 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-9 h-9 rounded-xl bg-primary-600 text-white font-display font-extrabold flex items-center justify-center shrink-0">5</span>
                            <h3 class="font-display font-bold text-base text-slate-900 leading-snug">Budaya Kerja Tim Solid & Berorientasi Kualitas</h3>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Membangun kerja sama yang harmonis antara guru dan tenaga kependidikan melalui evaluasi berkala demi layanan pendidikan yang terencana dan berkelanjutan.
                        </p>
                    </div>

                    <!-- Misi 6 -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200/70 shadow-sm hover:border-primary-300 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-9 h-9 rounded-xl bg-primary-600 text-white font-display font-extrabold flex items-center justify-center shrink-0">6</span>
                            <h3 class="font-display font-bold text-base text-slate-900 leading-snug">Peningkatan Kapasitas Guru Berkelanjutan</h3>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Mengembangkan kompetensi pedagogik, profesional, sosial, dan kepribadian guru melalui pelatihan, workshop, serta inovasi perangkat ajar.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROGRAM & JENJANG KELAS -->
    <section id="program" class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-12 space-y-3">
                <span class="text-xs font-bold uppercase tracking-wider text-primary-600">Kegiatan & Pembiasaan</span>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">Program Unggulan & Kelas</h2>
                <p class="text-sm sm:text-base text-slate-600">Pembiasaan ibadah harian dipadukan dengan pembelajaran aktif sesuai tahap tumbuh kembang anak.</p>
            </div>

            <!-- 4 Kartu Program -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-primary-50/40 p-6 rounded-2xl border border-primary-100">
                    <div class="w-12 h-12 rounded-2xl bg-primary-600 text-white flex items-center justify-center font-extrabold text-xl mb-4">📖</div>
                    <h3 class="font-display font-bold text-lg text-slate-800 mb-2">Tahfidz & Iqro</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Pengenalan huruf hijaiyah, baca tulis Al-Qur'an, serta hafalan surat-surat pendek dan kalimat thayyibah.</p>
                </div>
                <div class="bg-amber-50/50 p-6 rounded-2xl border border-amber-100">
                    <div class="w-12 h-12 rounded-2xl bg-accent-400 text-slate-900 flex items-center justify-center font-extrabold text-xl mb-4">🕌</div>
                    <h3 class="font-display font-bold text-lg text-slate-800 mb-2">Pembiasaan Ibadah</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Praktik wudu, salat Dhuha berjamaah, doa sehari-hari, serta pembiasaan salam dan adab sopan santun.</p>
                </div>
                <div class="bg-primary-50/40 p-6 rounded-2xl border border-primary-100">
                    <div class="w-12 h-12 rounded-2xl bg-primary-600 text-white flex items-center justify-center font-extrabold text-xl mb-4">🎨</div>
                    <h3 class="font-display font-bold text-lg text-slate-800 mb-2">Eksplorasi & Proyek</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Metode bermain sambil belajar, kegiatan kreatif, mewarnai, dan proyek sederhana untuk melatih motorik.</p>
                </div>
                <div class="bg-amber-50/50 p-6 rounded-2xl border border-amber-100">
                    <div class="w-12 h-12 rounded-2xl bg-accent-400 text-slate-900 flex items-center justify-center font-extrabold text-xl mb-4">🌱</div>
                    <h3 class="font-display font-bold text-lg text-slate-800 mb-2">Kemandirian & Dasar</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Melatih kemandirian, kedisiplinan, serta pengenalan literasi dan numerasi dasar sebagai bekal ke jenjang SD/MI.</p>
                </div>
            </div>

            <!-- Info Kelas Kelompok A & B -->
            <div class="mt-10 grid md:grid-cols-2 gap-6">
                <div class="bg-slate-50 p-6 rounded-2xl border-l-4 border-primary-600 shadow-sm">
                    <span class="text-xs font-bold text-primary-600 uppercase">Usia 4 – 5 Tahun</span>
                    <h4 class="font-display font-extrabold text-xl text-slate-800 mt-0.5">Kelompok A</h4>
                    <p class="text-sm text-slate-600 mt-1">Fokus pada adaptasi sekolah, kemandirian dasar, motorik halus & kasar, serta pembiasaan doa dan adab harian.</p>
                </div>
                <div class="bg-slate-50 p-6 rounded-2xl border-l-4 border-accent-400 shadow-sm">
                    <span class="text-xs font-bold text-amber-600 uppercase">Usia 5 – 6 Tahun</span>
                    <h4 class="font-display font-extrabold text-xl text-slate-800 mt-0.5">Kelompok B</h4>
                    <p class="text-sm text-slate-600 mt-1">Pemantapan hafalan surat pendek, praktik ibadah, kepercayaan diri, serta kesiapan literasi dan berhitung menuju SD/MI.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- GALERI KEGIATAN & FASILITAS -->
    <section id="galeri" class="py-16 sm:py-20 bg-slate-50 border-t border-slate-200/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-primary-600">Dokumentasi</span>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">Fasilitas & Kegiatan Belajar</h2>
                <p class="text-sm text-slate-600">Suasana belajar dan bermain yang bersih, aman, dan menyenangkan di RA Nurul Abror Cibinong.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                <div class="aspect-[4/3] rounded-2xl bg-white border border-primary-100 shadow-sm flex flex-col items-center justify-center p-4 text-center">
                    <span class="text-xs font-bold text-primary-700">Foto 1: Tampak Depan Sekolah</span>
                </div>
                <div class="aspect-[4/3] rounded-2xl bg-white border border-primary-100 shadow-sm flex flex-col items-center justify-center p-4 text-center">
                    <span class="text-xs font-bold text-primary-700">Foto 2: Ruang Kelas Belajar</span>
                </div>
                <div class="aspect-[4/3] rounded-2xl bg-white border border-primary-100 shadow-sm flex flex-col items-center justify-center p-4 text-center">
                    <span class="text-xs font-bold text-primary-700">Foto 3: Area Bermain Anak</span>
                </div>
                <div class="aspect-[4/3] rounded-2xl bg-white border border-primary-100 shadow-sm flex flex-col items-center justify-center p-4 text-center">
                    <span class="text-xs font-bold text-primary-700">Foto 4: Praktik Salat Dhuha</span>
                </div>
                <div class="aspect-[4/3] rounded-2xl bg-white border border-primary-100 shadow-sm flex flex-col items-center justify-center p-4 text-center">
                    <span class="text-xs font-bold text-primary-700">Foto 5: Kegiatan Kreativitas</span>
                </div>
                <div class="aspect-[4/3] rounded-2xl bg-white border border-primary-100 shadow-sm flex flex-col items-center justify-center p-4 text-center">
                    <span class="text-xs font-bold text-primary-700">Foto 6: Manasik / Outing Class</span>
                </div>
            </div>
        </div>
    </section>

    <!-- INFO & FORMULIR PPDB LANGSUNG WHATSAPP -->
    <section id="ppdb" class="py-16 sm:py-20 bg-primary-800 text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-10 items-center">
            <!-- Syarat Pendaftaran -->
            <div class="lg:col-span-6 space-y-6">
                <span class="inline-block bg-accent-400 text-slate-900 text-xs font-extrabold px-3.5 py-1 rounded-full">Pendaftaran Dibuka Mulai Januari 2027</span>
                <h2 class="font-display font-extrabold text-2xl sm:text-4xl leading-tight">Daftarkan Putra-Putri Anda di RA Nurul Abror</h2>
                <p class="text-primary-100 text-sm sm:text-base leading-relaxed">
                    Penerimaan Peserta Didik Baru (PPDB) dimulai pada bulan <strong>Januari 2027</strong>. Ayah & Bunda dapat mengisi formulir singkat di samping untuk berkonsultasi langsung via WhatsApp dengan panitia PPDB.
                </p>

                <div class="bg-primary-900/60 border border-primary-700 rounded-2xl p-5 space-y-3">
                    <h3 class="font-bold text-base text-accent-300">Berkas Persyaratan Umum:</h3>
                    <ul class="space-y-2 text-sm text-primary-50">
                        <li>✓ Fotokopi Akta Kelahiran Anak (2 lembar)</li>
                        <li>✓ Fotokopi Kartu Keluarga / KK (2 lembar)</li>
                        <li>✓ Fotokopi KTP Orang Tua / Wali</li>
                        <li>✓ Pas foto anak ukuran 3x4 (2 lembar)</li>
                    </ul>
                </div>

                <!-- Kontak Langsung PPDB -->
                <div class="pt-1 text-sm text-primary-100">
                    <p class="font-semibold text-white mb-2">Kontak Panitia PPDB (WhatsApp):</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="https://wa.me/6287870804233" target="_blank" class="bg-primary-700 hover:bg-primary-600 border border-primary-500 px-4 py-2 rounded-xl font-bold text-white transition">
                            WA 1: 0878-7080-4233
                        </a>
                        <a href="https://wa.me/6281310804385" target="_blank" class="bg-primary-700 hover:bg-primary-600 border border-primary-500 px-4 py-2 rounded-xl font-bold text-white transition">
                            WA 2: 0813-1080-4385
                        </a>
                    </div>
                </div>
            </div>

            <!-- Form Pendaftaran Cepat ke WhatsApp -->
            <div class="lg:col-span-6 bg-white text-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl">
                <h3 class="font-display font-extrabold text-xl text-slate-900 mb-1">Formulir Minat Pendaftaran</h3>
                <p class="text-xs text-slate-500 mb-5">Data akan otomatis terkirim ke WhatsApp Panitia PPDB.</p>

                <form id="ppdbForm" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Calon Siswa</label>
                        <input type="text" id="namaAnak" required placeholder="Contoh: Muhammad Al-Fatih" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary-600">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pilihan Kelompok</label>
                            <select id="kelompok" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary-600">
                                <option value="Kelompok A (Usia 4-5 Tahun)">Kelompok A (4–5 Tahun)</option>
                                <option value="Kelompok B (Usia 5-6 Tahun)">Kelompok B (5–6 Tahun)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Orang Tua / Wali</label>
                            <input type="text" id="namaOrtu" required placeholder="Nama Ayah / Ibu" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary-600">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Singkat</label>
                        <input type="text" id="alamat" required placeholder="Contoh: Kp. Cipayung, Kel. Tengah, Cibinong" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary-600">
                    </div>
                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-3.5 rounded-xl shadow-md transition flex items-center justify-center gap-2">
                        <span>Kirim Pendaftaran via WhatsApp</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- LOKASI & KONTAK -->
    <section id="kontak" class="py-16 bg-slate-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 grid md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-primary-600">Kunjungi Kami</span>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">Lokasi RA Nurul Abror</h2>
                <div class="space-y-3 text-sm text-slate-600">
                    <p><strong>Alamat:</strong><br>Jl. Tegar Beriman No. 39, Kp. Cipayung RT. 02/04, Kel. Tengah, Kec. Cibinong, Kab. Bogor, Jawa Barat 16914</p>
                    <p><strong>WhatsApp PPDB & Informasi:</strong><br>
                        <a href="https://wa.me/6287870804233" target="_blank" class="text-primary-600 font-bold hover:underline">0878-7080-4233</a> / 
                        <a href="https://wa.me/6281310804385" target="_blank" class="text-primary-600 font-bold hover:underline">0813-1080-4385</a>
                    </p>
                    <p><strong>Telepon Kantor:</strong><br>(021) 87917364</p>
                    <p><strong>Jam Operasional:</strong><br>Senin – Jumat, Pukul 07.30 – 14.30 WIB</p>
                </div>
            </div>
            <!-- Embed Google Maps Cibinong -->
            <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-sm h-72 bg-slate-200">
                <iframe 
                    src="https://www.google.com/maps?q=RA+Nurul+Abror+Cibinong+Bogor&output=embed" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-400 py-8 text-center text-xs">
        <div class="max-w-6xl mx-auto px-4 space-y-2">
            <p class="text-white font-display font-bold text-sm">RA Nurul Abror Cibinong — Terdepan, Prima, Juara</p>
            <p>NPSN: 69733244 • NSM: 101232010036 • SK Izin Operasional: Mi-10/I/PP.00.4/657/2001</p>
            <p class="pt-2 text-slate-500">© 2026 RA Nurul Abror Cibinong. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <!-- JAVASCRIPT: MOBILE MENU & KIRIM WHATSAPP -->
    <script>
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        document.getElementById('ppdbForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Nomor WhatsApp Utama PPDB RA Nurul Abror
            const nomorWA = '6287870804233'; 
            
            const namaAnak = document.getElementById('namaAnak').value;
            const kelompok = document.getElementById('kelompok').value;
            const namaOrtu = document.getElementById('namaOrtu').value;
            const alamat = document.getElementById('alamat').value;

            const pesan = `Assalamu'alaikum Admin PPDB RA Nurul Abror Cibinong,%0A%0ASaya ingin menanyakan informasi pendaftaran (PPDB) untuk putra/putri kami:%0A• *Nama Anak:* ${encodeURIComponent(namaAnak)}%0A• *Pilihan Kelas:* ${encodeURIComponent(kelompok)}%0A• *Nama Orang Tua:* ${encodeURIComponent(namaOrtu)}%0A• *Alamat:* ${encodeURIComponent(alamat)}%0A%0AMohon informasi terkait syarat dan rincian biayanya. Terima kasih.`;

            window.open(`https://wa.me/${nomorWA}?text=${pesan}`, '_blank');
        });
    </script>
</body>
</html>