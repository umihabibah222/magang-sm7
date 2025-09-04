<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= esc($title) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
        }
        
        .service-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1),
                0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .project-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(
                to top,
                rgba(0, 0, 0, 0.8) 0%,
                rgba(0, 0, 0, 0.1) 100%
            );
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: flex-end;
            padding: 20px;
        }
        
        .project-item:hover .project-overlay {
            opacity: 1;
        }
        
        .counter-number {
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header & Navigation -->
    <header class="fixed w-full bg-white shadow-md z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <div
                        class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xl"
                    >
                        ABT
                    </div>
                    <span class="ml-3 text-xl font-bold text-gray-800">ABTIMA</span>
                </div>

                <nav class="hidden md:flex space-x-8">
                    <a href="#home" class="text-gray-600 hover:text-blue-600 transition-colors"
                        >Beranda</a
                    >
                    <a href="#about" class="text-gray-600 hover:text-blue-600 transition-colors"
                        >Tentang</a
                    >
                    <a href="#services" class="text-gray-600 hover:text-blue-600 transition-colors"
                        >Layanan</a
                    >
                    <a href="#projects" class="text-gray-600 hover:text-blue-600 transition-colors"
                        >Proyek</a
                    >
                    <a href="#contact" class="text-gray-600 hover:text-blue-600 transition-colors"
                        >Kontak</a
                    >
                </nav>

                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-600">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden bg-white shadow-lg">
            <div class="container mx-auto px-4 py-4">
                <a href="#home" class="block py-2 text-gray-600 hover:text-blue-600"
                    >Beranda</a
                >
                <a href="#about" class="block py-2 text-gray-600 hover:text-blue-600"
                    >Tentang</a
                >
                <a href="#services" class="block py-2 text-gray-600 hover:text-blue-600"
                    >Layanan</a
                >
                <a href="#projects" class="block py-2 text-gray-600 hover:text-blue-600"
                    >Proyek</a
                >
                <a href="#contact" class="block py-2 text-gray-600 hover:text-blue-600"
                    >Kontak</a
                >
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="pt-24 hero-gradient text-white">
        <div class="container mx-auto px-4 py-20">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-10 md:mb-0">
                    <h1
                        class="text-4xl md:text-6xl font-bold mb-6 leading-tight"
                    >
                        Membangun Masa Depan
                        <span class="text-blue-300">Bersama ABTIMA</span>
                    </h1>
                    <p class="text-xl mb-8 text-gray-200">
                        Perusahaan konstruksi terpercaya dengan pengalaman lebih dari
                        15 tahun dalam membangun infrastruktur yang berkualitas dan
                        berkelanjutan.
                    </p>
                    <div class="flex flex-wrap gapover-4">
                        <a
                            href="#contact"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors mr-4 mb-4"
                            >Konsultasi Gratis</a
                        >
                        <a
                            href="#projects"
                            class="border border-white hover:bg-white hover:text-blue-900 text-white px-8 py-3 rounded-lg font-semibold transition-colors mb-4"
                            >Lihat Proyek</a
                        >
                    </div>
                </div>
                <div class="md:w-1/2">
                    <img
                        src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/20cc912f-4870-40da-937e-a744e7afd3d7.png"
                        alt="Modern construction site with cranes and workers building a high-rise building in urban setting"
                        class="rounded-xl shadow-2xl"
                        onerror="this.style.display='none'"
                    />
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="p-6">
                    <div class="counter-number" data-target="150">0</div>
                    <p class="text-gray-600 mt-2">Proyek Selesai</p>
                </div>
                <div class="p-6">
                    <div class="counter-number" data-target="15">0</div>
                    <p class="text-gray-600 mt-2">Tahun Pengalaman</p>
                </div>
                <div class="p-6">
                    <div class="counter-number" data-target="50">0</div>
                    <p class="text-gray-600 mt-2">Profesional</p>
                </div>
                <div class="p-6">
                    <div class="counter-number" data-target="98">0</div>
                    <p class="text-gray-600 mt-2">Kepuasan Klien</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2
                    class="text-3xl md:text-4xl font-bold text-gray-800 mb-4"
                >
                    Tentang ABTIMA
                </h2>
                <div class="w-20 h-1 bg-blue-600 mx-auto"></div>
            </div>

            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2">
                    <img
                        src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/fff04d97-40bf-4bf7-b806-9abe6b126d72.png"
                        alt="Team of construction professionals reviewing blueprints at a modern construction office"
                        class="rounded-xl shadow-lg"
                        onerror="this.style.display='none'"
                    />
                </div>
                <div class="md:w-1/2">
                    <h3 class="text-2xl font-semibold text-gray-800 mb-6">
                        Komitmen Kami terhadap Kualitas
                    </h3>
                    <p class="text-gray-600 mb-6">
                        Sejak tahun 2008, ABTIMA telah berkomitmen untuk menyediakan layanan konstruksi terbaik dengan standar kualitas tertinggi.
                        Kami mengkhususkan diri dalam proyek-proyek komersial, residensial, dan infrastruktur yang inovatif dan berkelanjutan.
                    </p>
                    <p class="text-gray-600 mb-8">
                        Dengan tim profesional yang berpengalaman dan teknologi terkini, kami memastikan setiap proyek
                        diselesaikan tepat waktu, sesuai anggaran, dan memenuhi ekspektasi klien kami.
                    </p>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="flex items-center">
                            <div
                                class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4"
                            >
                                <i class="fas fa-shield-alt text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Berkualitas</h4>
                                <p class="text-sm text-gray-600">Material premium</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div
                                class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4"
                            >
                                <i class="fas fa-clock text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Tepat Waktu</h4>
                                <p class="text-sm text-gray-600">Sesuai jadwal</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div
                                class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4"
                            >
                                <i class="fas fa-users text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Profesional</h4>
                                <p class="text-sm text-gray-600">Tim ahli</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div
                                class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4"
                            >
                                <i class="fas fa-leaf text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Ramah Lingkungan</h4>
                                <p class="text-sm text-gray-600">Material hijau</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2
                    class="text-3xl md:text-4xl font-bold text-gray-800 mb-4"
                >
                    Layanan Kami
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Menyediakan solusi konstruksi lengkap untuk berbagai kebutuhan pembangunan
                </p>
                <div class="w-20 h-1 bg-blue-600 mx-auto mt-4"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="service-card bg-white p-8 rounded-xl shadow-md border border-gray-100"
                >
                    <div
                        class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6"
                    >
                        <i class="fas fa-building text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">
                        Konstruksi Bangunan
                    </h3>
                    <p class="text-gray-600 mb-6">
                        Pembangunan gedung perkantoran, pusat perbelanjaan, dan fasilitas komersial lainnya dengan desain modern dan fungsional.
                    </p>
                    <a
                        href="#contact"
                        class="text-blue-600 hover:text-blue-800 font-semibold flex items-center"
                    >
                        Pelajari lebih lanjut
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div
                    class="service-card bg-white p-8 rounded-xl shadow-md border border-gray-100"
                >
                    <div
                        class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6"
                    >
                        <i class="fas fa-home text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">
                        Konstruksi Perumahan
                    </h3>
                    <p class="text-gray-600 mb-6">
                        Pembangunan rumah tinggal, apartemen, dan komplek perumahan dengan kualitas terbaik dan desain yang nyaman.
                    </p>
                    <a
                        href="#contact"
                        class="text-blue-600 hover:text-blue-800 font-semibold flex items-center"
                    >
                        Pelajari lebih lanjut
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div
                    class="service-card bg-white p-8 rounded-xl shadow-md border border-gray-100"
                >
                    <div
                        class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6"
                    >
                        <i class="fas fa-road text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">
                        Infrastruktur
                    </h3>
                    <p class="text-gray-600 mb-6">
                        Pembangunan jalan, jembatan, dan infrastruktur publik lainnya yang mendukung perkembangan daerah.
                    </p>
                    <a
                        href="#contact"
                        class="text-blue-600 hover:text-blue-800 font-semibold flex items-center"
                    >
                        Pelajari lebih lanjut
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div
                    class="service-card bg-white p-8 rounded-xl shadow-md border border-gray-100"
                >
                    <div
                        class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6"
                    >
                        <i class="fas fa-tools text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">
                        Renovasi
                    </h3>
                    <p class="text-gray-600 mb-6">
                        Layanan renovasi dan perbaikan bangunan untuk meningkatkan fungsi dan nilai properti Anda.
                    </p>
                    <a
                        href="#contact"
                        class="text-blue-600 hover:text-blue-800 font-semibold flex items-center"
                    >
                        Pelajari lebih lanjut
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div
                    class="service-card bg-white p-8 rounded-xl shadow-md border border-gray-100"
                >
                    <div
                        class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6"
                    >
                        <i class="fas fa-drafting-compass text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">
                        Desain & Perencanaan
                    </h3>
                    <p class="text-gray-600 mb-6">
                        Jasa desain arsitektur dan perencanaan konstruksi yang inovatif dan sesuai dengan kebutuhan klien.
                    </p>
                    <a
                        href="#contact"
                        class="text-blue-600 hover:text-blue-800 font-semibold flex items-center"
                    >
                        Pelajari lebih lanjut
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div
                    class="service-card bg-white p-8 rounded-xl shadow-md border border-gray-100"
                >
                    <div
                        class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6"
                    >
                        <i class="fas fa-hard-hat text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">
                        Manajemen Proyek
                    </h3>
                    <p class="text-gray-600 mb-6">
                        Pengelolaan proyek secara menyeluruh dari awal hingga akhir dengan pengawasan ketat dan profesional.
                    </p>
                                        <a
                        href="#contact"
                        class="text-blue-600 hover:text-blue-800 font-semibold flex items-center"
                    >
                        Pelajari lebih lanjut
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Proyek Kami</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Beberapa proyek yang telah kami selesaikan dengan sukses
                </p>
                <div class="w-20 h-1 bg-blue-600 mx-auto mt-4"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="project-item relative group rounded-xl overflow-hidden">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/b7b2fb52-f78c-4d15-a960-e922545d9335.png" alt="Modern office building with glass facade and green architectural elements in Jakarta business district" class="w-full h-64 object-cover" onerror="this.style.display='none'">
                    <div class="project-overlay">
                        <div class="text-white">
                            <h3 class="text-xl font-semibold">Gedung Perkantoran Central</h3>
                            <p class="text-blue-200">Jakarta Pusat</p>
                        </div>
                    </div>
                </div>

                <div class="project-item relative group rounded-xl overflow-hidden">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/c7be3ff0-fdd8-4600-aabb-ed12bac6bebf.png" alt="Luxury residential apartment complex with swimming pool and modern amenities in suburban area" class="w-full h-64 object-cover" onerror="this.style.display='none'">
                    <div class="project-overlay">
                        <div class="text-white">
                            <h3 class="text-xl font-semibold">Apartemen Harmoni Residence</h3>
                            <p class="text-blue-200">Tangerang</p>
                        </div>
                    </div>
                </div>

                <div class="project-item relative group rounded-xl overflow-hidden">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/78ab0d8f-cd6f-4581-9c00-82c94e0f6d38.png" alt="Modern highway interchange with multiple lanes and efficient traffic flow system in urban environment" class="w-full h-64 object-cover" onerror="this.style.display='none'">
                    <div class="project-overlay">
                        <div class="text-white">
                            <h3 class="text-xl font-semibold">Jalan Tol Cipularang</h3>
                            <p class="text-blue-200">Bandung</p>
                        </div>
                    </div>
                </div>

                <div class="project-item relative group rounded-xl overflow-hidden">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/3e16eaa7-c7b6-4943-b88c-aaeae5473e4a.png" alt="Shopping mall interior with modern design, natural lighting, and vibrant retail spaces" class="w-full h-64 object-cover" onerror="this.style.display='none'">
                    <div class="project-overlay">
                        <div class="text-white">
                            <h3 class="text-xl font-semibold">Mal Plaza Indonesia</h3>
                            <p class="text-blue-200">Jakarta Selatan</p>
                        </div>
                    </div>
                </div>

                <div class="project-item relative group rounded-xl overflow-hidden">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/e399a9ac-b4fc-4968-bc81-5e2adf9f04ad.png" alt="Modern hospital building with clean architectural lines and green surroundings for healthcare excellence" class="w-full h-64 object-cover" onerror="this.style.display='none'">
                    <div class="project-overlay">
                        <div class="text-white">
                            <h3 class="text-xl font-semibold">Rumah Sakit Umum</h3>
                            <p class="text-blue-200">Surabaya</p>
                        </div>
                    </div>
                </div>

                <div class="project-item relative group rounded-xl overflow-hidden">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/a6ea74f0-a708-40c1-8bbe-9c8f06f67493.png" alt="Sustainable mixed-use development combining residential, commercial and green spaces in urban planning" class="w-full h-64 object-cover" onerror="this.style.display='none'">
                    <div class="project-overlay">
                        <div class="text-white">
                            <h3 class="text-xl font-semibold">Kawasan Terpadu Sudirman</h3>
                            <p class="text-blue-200">Jakarta</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="#contact" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                    Lihat Semua Proyek
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Testimoni Klien</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Apa kata mereka yang telah bekerja sama dengan kami
                </p>
                <div class="w-20 h-1 bg-blue-600 mx-auto mt-4"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-gray-50 p-8 rounded-xl">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            AD
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold">Ahmad Darmawan</h4>
                            <p class="text-blue-600 text-sm">PT. Surya Makmur</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">
                        "ABTIMA menyelesaikan proyek gedung perkantoran kami tepat waktu dengan kualitas yang luar biasa. Tim mereka sangat profesional dan komunikatif."
                    </p>
                    <div class="flex mt-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            SM
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold">Sari Mutia</h4>
                            <p class="text-blue-600 text-sm">Harmoni Residence</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">
                        "Pelayanan yang excellent! Dari desain hingga konstruksi, semuanya sesuai dengan ekspektasi kami. Sangat recommended untuk proyek properti."
                    </p>
                    <div class="flex mt-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            RW
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold">Rudi Widodo</h4>
                            <p class="text-blue-600 text-sm">Dinas Pekerjaan Umum</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">
                        "ABTIMA adalah mitra yang dapat diandalkan untuk proyek infrastruktur. Teknis pengerjaan rapi dan sesuai spesifikasi yang ditetapkan."
                    </p>
                    <div class="flex mt-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Hubungi Kami</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Siap membantu mewujudkan proyek konstruksi Anda
                </p>
                <div class="w-20 h-1 bg-blue-600 mx-auto mt-4"></div>
            </div>

            <div class="flex flex-col md:flex-row gap-12">
                <div class="md:w-1/2">
                    <form class="bg-white p-8 rounded-xl shadow-md" id="contact-form">
                        <div class="mb-6">
                            <label class="block text-gray-700 mb-2" for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 mb-2" for="email">Email</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 mb-2" for="phone">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 mb-2" for="message">Pesan</label>
                            <textarea id="message" name="message" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors">
                            Kirim Pesan
                        </button>
                    </form>
                </div>

                <div class="md:w-1/2">
                    <div class="bg-blue-600 text-white p-8 rounded-xl h-full">
                        <h3 class="text-2xl font-semibold mb-6">Informasi Kontak</h3>

                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Alamat</h4>
                                    <p class="text-blue-100">Jl. Resinda Raya No.2<br>Karawang Barat, 41361</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Telepon</h4>
                                    <p class="text-blue-100">+62 21 7654 3210</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Email</h4>
                                    <p class="text-blue-100">info@abtima.co.id</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Jam Kerja</h4>
                                    <p class="text-blue-100">Senin - Jumat: 08:00 - 17:00<br>Sabtu: 08:00 - 12:00</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h4 class="font-semibold mb-4">Ikuti Kami</h4>
                            <div class="flex space-x-4">
                                <a href="#" class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center hover:bg-blue-400 transition-colors">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center hover:bg-blue-400 transition-colors">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center hover:bg-blue-400 transition-colors">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center hover:bg-blue-400 transition-colors">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">
                            ABT
                        </div>
                        <span class="ml-3 text-xl font-bold">ABTIMA</span>
                    </div>
                    <p class="text-gray-400 mb-6">
                        Perusahaan konstruksi terpercaya dengan komitmen terhadap kualitas, ketepatan waktu, dan kepuasan klien.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-6">Layanan</h4>
                    <ul class="space-y-3">
                        <li><a href="#services" class="text-gray-400 hover:text-white transition-colors">Konstruksi Bangunan</a></li>
                                                <li><a href="#services" class="text-gray-400 hover:text-white transition-colors">Konstruksi Perumahan</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white transition-colors">Infrastruktur</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white transition-colors">Renovasi</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white transition-colors">Desain & Perencanaan</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white transition-colors">Manajemen Proyek</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-6">Tautan Cepat</h4>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-white transition-colors">Tentang</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white transition-colors">Layanan</a></li>
                        <li><a href="#projects" class="text-gray-400 hover:text-white transition-colors">Proyek</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-white transition-colors">Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-6">Kantor Pusat</h4>
                    <address class="text-gray-400 not-italic">
                        <p class="mb-3">Jl. Resinda Raya No.2</p>
                        <p class="mb-3">Karawang Barat, 41361</p>
                        <p class="mb-3">Indonesia</p>
                        <p class="mb-3">Tel: +62 21 7654 3210</p>
                        <p>Email: info@abtima.co.id</p>
                    </address>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-400">
                <p>© <?= date('Y') ?> ABTIMA. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    // Close mobile menu if open
                    document.getElementById('mobile-menu').classList.add('hidden');
                }
            });
        });

        // Counter animation
        function animateCounter() {
            const counters = document.querySelectorAll('.counter-number');
            const speed = 200;
            
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const increment = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(() => animateCounter(), 1);
                } else {
                    counter.innerText = target;
                }
            });
        }

        // Initialize counter when in viewport
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        const statsSection = document.querySelector('.bg-white.py-16');
        if (statsSection) {
            observer.observe(statsSection);
        }

        // Form validation and submission simulation
        const contactForm = document.getElementById('contact-form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Terima kasih! Pesan Anda telah dikirim. Kami akan menghubungi Anda segera.');
                this.reset();
            });
        }
    </script>
</body>
</html>
