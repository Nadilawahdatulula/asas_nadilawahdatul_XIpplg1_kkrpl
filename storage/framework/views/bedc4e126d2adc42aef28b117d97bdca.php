<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG - Pengembangan Perangkat Lunak dan Gim</title>
    <!-- Mengimpor Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    <!-- Memuat Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        navBg: '#4E9A90',
                        navBtnActive: '#194A45',
                        navBtnInactive: '#77CFC3',
                        heroBg: '#9CE0D6',
                        cardBg: '#C2E8E2',
                        darkText: '#1E3835',
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans bg-white text-darkText antialiased min-h-screen flex flex-col">

    <!-- Navbar Bagian Atas -->
    <header class="bg-navBg w-full shadow-sm sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 sm:px-10 py-4 flex flex-wrap items-center justify-between gap-4">
            
            <!-- Logo dan Nama Jurusan di Kiri -->
            <a href="#" class="flex items-center gap-4 group focus:outline-none">
                <!-- Logo Bulat Modern Putih-Toska -->
                <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center overflow-hidden shadow-sm transition-transform duration-300 group-hover:scale-105">
                    <svg viewBox="0 0 100 100" class="w-full h-full">
                        <!-- Latar belakang lingkaran putih -->
                        <circle cx="50" cy="50" r="50" fill="#FFFFFF" />
                        <!-- Bentuk geometris abstrak toska menyerupai desain Figma -->
                        <path d="M 32 0 C 12 18, 12 82, 32 100 L 0 100 L 0 0 Z" fill="#194A45" />
                        <path d="M 32 0 C 48 25, 48 75, 32 100 C 18 75, 18 25, 32 0 Z" fill="#4E9A90" />
                        <path d="M 48 0 L 100 0 L 100 68 C 72 68, 52 45, 48 0 Z" fill="#1E6B63" />
                        <circle cx="62" cy="48" r="14" fill="#77CFC3" opacity="0.85" />
                    </svg>
                </div>
                <span class="text-white font-bold text-xl sm:text-2xl tracking-wide">PPLG</span>
            </a>

            <!-- Tombol Navigasi di Kanan -->
            <nav class="flex flex-wrap items-center gap-3 sm:gap-5">
                <button onclick="setActiveNav(this, 'Dashboard')" class="nav-btn bg-navBtnActive text-white px-5 py-2 rounded-full text-sm sm:text-base font-medium shadow-sm transition-all duration-200 cursor-pointer">
                    Dashboard
                </button>
                <button onclick="setActiveNav(this, 'Data guru')" class="nav-btn bg-navBtnInactive text-darkText hover:brightness-95 px-5 py-2 rounded-full text-sm sm:text-base font-medium shadow-sm transition-all duration-200 cursor-pointer">
                    Data guru
                </button>
                <button onclick="setActiveNav(this, 'About')" class="nav-btn bg-navBtnInactive text-darkText hover:brightness-95 px-5 py-2 rounded-full text-sm sm:text-base font-medium shadow-sm transition-all duration-200 cursor-pointer">
                    About
                </button>
            </nav>

        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow">
        
        <!-- Hero Section -->
        <section class="bg-heroBg w-full py-12 sm:py-16 px-6 sm:px-10">
            <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-8 lg:gap-14">
                
                <!-- Gambar Ilustrasi Aktivitas Tim di Kiri -->
                <div class="w-full md:w-5/12 flex justify-center">
                    <div class="w-full max-w-sm aspect-square rounded-lg overflow-hidden shadow-md bg-white/40">
                        <img 
                            src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" 
                            alt="Tim PPLG berdiskusi dengan laptop di meja kayu" 
                            class="w-full h-full object-cover"
                            onerror="this.onerror=null; this.src='https://placehold.co/600x600/4E9A90/FFFFFF?text=Tim+PPLG';"
                        >
                    </div>
                </div>

                <!-- Dua Paragraf Teks Deskripsi di Kanan -->
                <div class="w-full md:w-7/12 text-center space-y-6 px-2 sm:px-6">
                    <p class="italic text-darkText text-base sm:text-lg leading-relaxed font-normal">
                        PPLG (Pengembangan Perangkat Lunak dan Gim) adalah salah satu kompetensi keahlian di Sekolah Menengah Kejuruan (SMK) yang berfokus pada bidang teknologi informasi, khususnya pembuatan perangkat lunak, aplikasi, website, dan gim.
                    </p>
                    <p class="italic text-darkText text-base sm:text-lg leading-relaxed font-normal">
                        Jurusan PPLG bertujuan membekali peserta didik dengan keterampilan pemrograman, desain, pengelolaan database, serta kemampuan mengembangkan teknologi digital yang kreatif dan inovatif.
                    </p>
                </div>

            </div>
        </section>

        <!-- Bagian Fasilitas Jurusan -->
        <section class="bg-white w-full py-12 sm:py-16 px-6 sm:px-10">
            <div class="max-w-6xl mx-auto">
                
                <!-- Judul Rata Kiri -->
                <h2 class="text-darkText font-bold text-xl sm:text-2xl mb-8 text-left">
                    Fasilitas Jurusan
                </h2>

                <!-- Grid 4 Kartu Berjajar Horizontal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                    
                    <!-- Kartu 1: Lab Komputer -->
                    <div class="bg-cardBg rounded-lg p-5 flex flex-col items-center shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                        <div class="w-full aspect-[4/5] rounded-md overflow-hidden mb-4 bg-white">
                            <img 
                                src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=600&q=80" 
                                alt="Lab Komputer PPLG" 
                                class="w-full h-full object-cover"
                                onerror="this.onerror=null; this.src='https://placehold.co/400x500/77CFC3/1E3835?text=Lab+Komputer';"
                            >
                        </div>
                        <span class="text-darkText text-sm sm:text-base font-medium text-center">
                            lab komputer
                        </span>
                    </div>

                    <!-- Kartu 2: Lab Jaringan -->
                    <div class="bg-cardBg rounded-lg p-5 flex flex-col items-center shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                        <div class="w-full aspect-[4/5] rounded-md overflow-hidden mb-4 bg-white">
                            <img 
                                src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=600&q=80" 
                                alt="Lab Jaringan PPLG" 
                                class="w-full h-full object-cover"
                                onerror="this.onerror=null; this.src='https://placehold.co/400x500/77CFC3/1E3835?text=Lab+Jaringan';"
                            >
                        </div>
                        <span class="text-darkText text-sm sm:text-base font-medium text-center">
                            lab jaringan
                        </span>
                    </div>

                    <!-- Kartu 3: Lab Desain -->
                    <div class="bg-cardBg rounded-lg p-5 flex flex-col items-center shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                        <div class="w-full aspect-[4/5] rounded-md overflow-hidden mb-4 bg-white">
                            <img 
                                src="https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=600&q=80" 
                                alt="Lab Desain PPLG" 
                                class="w-full h-full object-cover"
                                onerror="this.onerror=null; this.src='https://placehold.co/400x500/77CFC3/1E3835?text=Lab+Desain';"
                            >
                        </div>
                        <span class="text-darkText text-sm sm:text-base font-medium text-center">
                            lab desain
                        </span>
                    </div>

                    <!-- Kartu 4: Ruang Pembelajaran -->
                    <div class="bg-cardBg rounded-lg p-5 flex flex-col items-center shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                        <div class="w-full aspect-[4/5] rounded-md overflow-hidden mb-4 bg-white">
                            <img 
                                src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=600&q=80" 
                                alt="Ruang Pembelajaran PPLG" 
                                class="w-full h-full object-cover"
                                onerror="this.onerror=null; this.src='https://placehold.co/400x500/77CFC3/1E3835?text=Ruang+Pembelajaran';"
                            >
                        </div>
                        <span class="text-darkText text-sm sm:text-base font-medium text-center leading-tight">
                            ruang<br>pembelajaran
                        </span>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <!-- Notifikasi Toast Sederhana saat Menu Diklik -->
    <div id="toast-box" class="fixed bottom-5 right-5 bg-navBtnActive text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium opacity-0 pointer-events-none transition-opacity duration-300">
        Halaman aktif: Dashboard
    </div>

    <script>
        // Fungsi interaktif untuk mengubah status tombol navigasi yang aktif
        function setActiveNav(clickedBtn, pageName) {
            const buttons = document.querySelectorAll('.nav-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-navBtnActive', 'text-white');
                btn.classList.add('bg-navBtnInactive', 'text-darkText', 'hover:brightness-95');
            });

            clickedBtn.classList.remove('bg-navBtnInactive', 'text-darkText', 'hover:brightness-95');
            clickedBtn.classList.add('bg-navBtnActive', 'text-white');

            // Menampilkan pesan notifikasi singkat tanpa menggunakan alert()
            const toast = document.getElementById('toast-box');
            toast.textContent = `Menu "${pageName}" dipilih`;
            toast.classList.remove('opacity-0');
            
            clearTimeout(window.toastTimeout);
            window.toastTimeout = setTimeout(() => {
                toast.classList.add('opacity-0');
            }, 2200);
        }
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\project-ASAS_nadila_kkrpl-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>