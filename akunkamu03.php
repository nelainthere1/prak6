<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aku & Kamu - Menghubungkan Keluarga di Dunia Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-hydrangea-purple { background-color: #E6E6FA; }
        .bg-hydrangea-green { background-color: #F0FFF0; }
        .bg-hydrangea-white { background-color: #e6e6fa71;}
        .text-hydrangea-purple { color: #9370DB; }
        .text-brown { color: #9370DB;}
        .text-hydrangea-green { color: #32CD32; }
        .border-hydrangea-purple { border-color: #9370DB; }
        .border-hydrangea-green { border-color: #32CD32; }

        .video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }
        .hero-overlay {
            background: rgba(240, 255, 240, 0.131);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }
    </style>
</head>
<body class="bg-hydrangea-purple font-sans">

    <!-- Header/Navbar -->
    <header class="bg-hydrangea-purple shadow-lg sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-hydrangea-purple">
                Aku &amp; Kamu
            </div>
            <ul class="hidden md:flex space-x-6">
                <li><a href="#FiturUtamaKami" class="text-hydrangea-green hover:text-hydrangea-purple transition">Fitur Utama Kami</a></li>
                <li><a href="#MisiKami" class="text-hydrangea-green hover:text-hydrangea-purple transition">Misi Kami</a></li>
                <li><a href="#Testimoni" class="text-hydrangea-green hover:text-hydrangea-purple transition">Testimoni</a></li>
                <li><a href="#FAQ" class="text-hydrangea-green hover:text-hydrangea-purple transition">FAQ</a></li>
            </ul>
            <button class="md:hidden text-hydrangea-purple" id="menu-toggle">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </nav>
        <!-- Mobile Menu -->
        <div class="md:hidden hidden bg-white border-t" id="mobile-menu">
            <ul class="px-4 py-4 space-y-2">
                <li><p class="block text-hydrangea-purple text-center text-2xl">Fitur Utama Kita</p></li>
                <li><a href="#peta" class="block text-hydrangea-green hover:text-hydrangea-purple">Peta Interaksi Digital</a></li>
                <li><a href="#forum" class="block text-hydrangea-green hover:text-hydrangea-purple">Forum Orang Tua Digital</a></li>
                <a href="pendaftaran.php" target="_blank"
                class="mt-4 bg-hydrangea-green text-black px-4 py-2 rounded hover:bg-green-400 transition block text-center rounded-lg">Daftar Sekarang</a>
                <li><a href="#crowdfunding" class="block text-hydrangea-green hover:text-hydrangea-purple">Crowdfunding</a></li>
                <li><a href="#MisiKami" class="block text-hydrangea-green hover:text-hydrangea-purple">Misi Kami</a></li>
                <li><a href="#Testimoni" class="block text-hydrangea-green hover:text-hydrangea-purple">Testimoni</a></li>
                <li><a href="#FAQ" class="block text-hydrangea-green hover:text-hydrangea-purple">FAQ</a></li>
            </ul>
        </div>
    </header>

    <!-- Hero Section with Video Background -->
    <section class="relative py-20 overflow-hidden bg-hydrangea-white">
        <video class="video-background" autoplay muted loop playsinline>
            <source src="45380-443041108_small.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="hero-overlay"></div>
        <div class="container mx-auto mb-40 text-center relative z-10">
            <h1 class="text-4xl md:text-6xl font-bold text-brown text-shadow mb-4">
                Aku &amp; Kamu
            </h1>
            <p class="text-xl md:text-3xl text-green mb-8">
                Menghubungkan Keluarga di Dunia Digital
            </p>
            <p class="text-lg text-black max-w-4xl mx-auto">
                Platform interaksi, edukasi, dan kolaborasi untuk orang tua modern. Bersama kita ciptakan dunia yang lebih baik untuk anak-anak dan keluarga.
            </p>
        </div>
    </section>

    <!-- Features Section -->
    <section id="FiturUtamaKami" class="py-40 bg-white mt-20">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-hydrangea-purple mb-12">Fitur Utama Kami</h2>
            <?php
            // Data fitur utama
            $fitur = [
                [
                    'id'     => 'peta',
                    'bg'     => 'bg-hydrangea-purple',
                    'icon'   => '🗺',
                    'judul'  => 'Peta Interaksi Digital',
                    'warna'  => 'text-hydrangea-green',
                    'deskripsi' => 'Lihat daerah rawan perbudakan anak, lansia terlantar, dan anak-anak yang membutuhkan biaya pendidikan. Mari kita bantu bersama.',
                    'link'   => '#',
                    'tombol' => 'Lihat Peta',
                    'btn_bg' => 'bg-hydrangea-green hover:bg-green-400',
                ],
                [
                    'id'     => 'forum',
                    'bg'     => 'bg-hydrangea-green',
                    'icon'   => '💬',
                    'judul'  => 'Forum Orang Tua Digital',
                    'warna'  => 'text-hydrangea-purple',
                    'deskripsi' => 'Tempat orang tua berinteraksi, berbagi pengalaman, dan mendapatkan edukasi tentang parenting modern.',
                    'link'   => 'PemWeb1.php',
                    'tombol' => 'Masuk Forum',
                    'btn_bg' => 'bg-hydrangea-purple hover:bg-purple-300',
                ],
                [
                    'id'     => 'volunteer',
                    'bg'     => 'bg-hydrangea-purple',
                    'icon'   => '🤝',
                    'judul'  => 'Volunteer',
                    'warna'  => 'text-hydrangea-green',
                    'deskripsi' => 'Daftar sebagai relawan untuk membantu anak-anak, lansia, dan keluarga yang membutuhkan.',
                    'link'   => 'volunteer.php',
                    'tombol' => 'Daftar Sekarang',
                    'btn_bg' => 'bg-hydrangea-green hover:bg-green-400',
                ],
                [
                    'id'     => 'crowdfunding',
                    'bg'     => 'bg-hydrangea-green',
                    'icon'   => '💰',
                    'judul'  => 'Crowdfunding',
                    'warna'  => 'text-hydrangea-purple',
                    'deskripsi' => 'Berdonasi untuk pendidikan anak-anak, bantuan lansia, dan program pencegahan perbudakan anak.',
                    'link'   => 'crowdfunding.php',
                    'tombol' => 'Donasi Sekarang',
                    'btn_bg' => 'bg-hydrangea-purple hover:bg-purple-300',
                ],
            ];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8">
                <?php foreach ($fitur as $item): ?>
                <div id="<?php echo $item['id']; ?>" class="<?php echo $item['bg']; ?> p-6 rounded-lg shadow-xl text-center">
                    <div class="text-4xl mb-4"><?php echo $item['icon']; ?></div>
                    <h3 class="text-xl font-semibold <?php echo $item['warna']; ?> mb-2"><?php echo $item['judul']; ?></h3>
                    <p class="text-gray-700"><?php echo $item['deskripsi']; ?></p>
                    <a href="<?php echo $item['link']; ?>" class="mt-4 <?php echo $item['btn_bg']; ?> text-black px-4 py-2 rounded transition inline-block">
                        <?php echo $item['tombol']; ?>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Misi Kami Section -->
    <section id="MisiKami" class="py-20 bg-hydrangea-green">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-hydrangea-purple mb-8">Misi Kami</h2>
            <p class="text-lg text-gray-700 max-w-4xl mx-auto mb-8">
                Kami berkomitmen untuk menciptakan komunitas yang peduli dan mendukung keluarga di era digital. Melalui platform kami, kami ingin memfasilitasi interaksi positif, edukasi parenting, dan aksi nyata untuk membantu anak-anak dan lansia yang membutuhkan. Bersama, kita bisa membangun masa depan yang lebih cerah dan penuh kasih sayang.
            </p>
            <?php
            $misi = [
                ['judul' => 'Edukasi',     'isi' => 'Menyediakan sumber daya dan pengetahuan untuk orang tua agar dapat mendidik anak-anak dengan baik di dunia digital.'],
                ['judul' => 'Kolaborasi',  'isi' => 'Mendorong kerja sama antara orang tua, relawan, dan komunitas untuk mendukung keluarga yang rentan.'],
                ['judul' => 'Aksi Nyata',  'isi' => 'Menggalang dana dan tenaga sukarela untuk program-program pencegahan perbudakan anak dan bantuan lansia.'],
            ];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($misi as $m): ?>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-xl font-semibold text-hydrangea-purple mb-4"><?php echo $m['judul']; ?></h3>
                    <p class="text-gray-700"><?php echo $m['isi']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Testimoni Section -->
    <section id="Testimoni" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-hydrangea-purple mb-12">Testimoni Pengguna</h2>
            <?php
            $testimoni = [
                ['bg' => 'bg-hydrangea-purple', 'warna' => 'text-hydrangea-green', 'nama' => 'Glory, Papua',   'pesan' => '"Platform ini sangat membantu saya sebagai orang tua untuk belajar parenting di era digital. Forumnya sangat aktif dan penuh inspirasi!"'],
                ['bg' => 'bg-hydrangea-green',  'warna' => 'text-hydrangea-purple','nama' => 'Darnel, Surabaya','pesan' => '"Melalui fitur volunteer, saya bisa berkontribusi langsung membantu anak-anak di daerah terpencil. Rasanya sangat bermakna."'],
                ['bg' => 'bg-hydrangea-purple', 'warna' => 'text-hydrangea-green', 'nama' => 'Irfan, Bandung', 'pesan' => '"Crowdfunding di sini membuat donasi saya lebih transparan dan langsung membantu pendidikan anak-anak yang membutuhkan."'],
            ];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($testimoni as $t): ?>
                <div class="<?php echo $t['bg']; ?> p-6 rounded-lg shadow-xl">
                    <p class="text-gray-700 mb-4"><?php echo $t['pesan']; ?></p>
                    <p class="font-semibold <?php echo $t['warna']; ?>">- <?php echo $t['nama']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="FAQ" class="py-20 bg-hydrangea-green">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-hydrangea-purple mb-12">Pertanyaan yang Sering Diajukan (FAQ)</h2>
            <?php
            $faq = [
                ['q' => 'Bagaimana cara bergabung dengan forum?',                  'a' => 'Anda dapat mendaftar akun gratis di situs kami dan langsung mengakses forum untuk berinteraksi dengan orang tua lainnya.'],
                ['q' => 'Apakah aman untuk berdonasi melalui crowdfunding?',       'a' => 'Ya, kami menggunakan sistem keamanan tinggi dan transparan untuk memastikan dana Anda digunakan sesuai tujuan.'],
                ['q' => 'Siapa saja yang bisa menjadi volunteer?',                 'a' => 'Siapa saja yang memiliki niat baik dan waktu luang dapat mendaftar sebagai relawan. Kami akan memberikan pelatihan dasar.'],
                ['q' => 'Apakah platform ini gratis?',                             'a' => 'Ya, akses dasar ke fitur utama seperti forum dan peta adalah gratis. Beberapa fitur premium mungkin memerlukan kontribusi.'],
            ];
            ?>
            <div class="max-w-4xl mx-auto space-y-6">
                <?php foreach ($faq as $item): ?>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-xl font-semibold text-hydrangea-purple mb-2"><?php echo $item['q']; ?></h3>
                    <p class="text-gray-700"><?php echo $item['a']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-hydrangea-purple py-8">
        <div class="container mx-auto px-4 text-center">
            <p class="text-hydrangea-green">&copy; <?php echo date('Y'); ?> Aku dan Kamu. Semua hak dilindungi.</p>
            <p class="text-gray-600 mt-2">Menghubungkan Keluarga di Dunia Digital</p>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
