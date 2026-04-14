<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Orang Tua Digital - Aku &amp; Kamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-hydrangea-purple { background-color: #E6E6FA; }
        .bg-hydrangea-green  { background-color: #F0FFF0; }
        .bg-hydrangea-white  { background-color: #e6e6fa71; }
        .text-hydrangea-purple { color: #9370DB; }
        .text-brown            { color: #bfbfef; }
        .text-hydrangea-green  { color: #32CD32; }
        .border-hydrangea-purple { border-color: #9370DB; }
        .border-hydrangea-green  { border-color: #32CD32; }
        .video-background {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            z-index: -1;
        }
    </style>
</head>
<body class="bg-hydrangea-purple font-sans">

    <!-- Header/Navbar -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-hydrangea-purple">
                <a href="akunkamu03.php">Aku &amp; Kamu</a>
            </div>
            <ul class="hidden md:flex space-x-6">
                <li><a href="akunkamu03.php#FiturUtamaKami" class="text-hydrangea-green hover:text-hydrangea-purple transition">Fitur Utama Kami</a></li>
                <li><a href="akunkamu03.php#MisiKami"       class="text-hydrangea-green hover:text-hydrangea-purple transition">Misi Kami</a></li>
                <li><a href="akunkamu03.php#Testimoni"      class="text-hydrangea-green hover:text-hydrangea-purple transition">Testimoni</a></li>
                <li><a href="akunkamu03.php#FAQ"            class="text-hydrangea-green hover:text-hydrangea-purple transition">FAQ</a></li>
            </ul>
        </nav>
        <!-- Mobile Menu -->
        <div class="md:hidden hidden bg-white border-t" id="mobile-menu">
            <ul class="px-4 py-4 space-y-2">
                <li><a href="akunkamu03.php#FiturUtamaKami" class="block text-hydrangea-green hover:text-hydrangea-purple">Fitur Utama Kami</a></li>
                <li><a href="akunkamu03.php#peta"           class="block text-hydrangea-green hover:text-hydrangea-purple">Peta Interaksi Digital</a></li>
                <li><a href="#forum-content"                class="block text-hydrangea-green hover:text-hydrangea-purple">Forum Orang Tua Digital</a></li>
                <li><a href="halaman-pendaftaran.php" target="_blank" class="block text-hydrangea-green hover:text-hydrangea-purple">Daftar Volunteer</a></li>
                <li><a href="akunkamu03.php#crowdfunding"   class="block text-hydrangea-green hover:text-hydrangea-purple">Crowdfunding</a></li>
                <li><a href="akunkamu03.php#MisiKami"       class="block text-hydrangea-green hover:text-hydrangea-purple">Misi Kami</a></li>
                <li><a href="akunkamu03.php#Testimoni"      class="block text-hydrangea-green hover:text-hydrangea-purple">Testimoni</a></li>
                <li><a href="akunkamu03.php#FAQ"            class="block text-hydrangea-green hover:text-hydrangea-purple">FAQ</a></li>
            </ul>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="py-20 bg-hydrangea-white relative overflow-hidden">
        <video class="video-background" autoplay muted loop playsinline>
            <source src="45380-443041108_small.mp4" type="video/mp4">
        </video>
        <div class="container mx-auto px-4 text-center relative z-10">
            <h1 class="text-4xl md:text-6xl font-bold text-hydrangea-purple mb-4">
                Forum Orang Tua Digital
            </h1>
            <p class="text-xl md:text-3xl text-hydrangea-green mb-8">
                Tempat Berbagi Pengalaman dan Edukasi Parenting Modern
            </p>
            <p class="text-lg text-gray-700 max-w-4xl mx-auto">
                Bergabunglah dengan komunitas orang tua untuk berbagi tips, pengalaman, dan mendapatkan dukungan dalam mendidik anak di era digital.
            </p>
        </div>
    </section>

    <!-- Konten Forum -->
    <section id="forum-content" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-hydrangea-purple">Topik Diskusi</h2>
                <button id="create-topic-btn" class="bg-hydrangea-green text-black px-6 py-3 rounded hover:bg-green-400 transition">
                    Buat Topik Baru
                </button>
            </div>

            <?php
            // Data topik forum
            $topik_forum = [
                [
                    'bg'       => 'bg-hydrangea-purple',
                    'warna'    => 'text-hydrangea-green',
                    'btn'      => 'text-hydrangea-green hover:text-hydrangea-purple',
                    'judul'    => 'Tips Mengelola Waktu Layar Anak di Era Digital',
                    'deskripsi'=> 'Bagaimana cara membatasi waktu anak menggunakan gadget tanpa konflik?',
                    'penulis'  => 'Seli, Jakarta',
                    'waktu'    => '2 hari yang lalu',
                    'balasan'  => 12,
                    'views'    => 45,
                ],
                [
                    'bg'       => 'bg-hydrangea-green',
                    'warna'    => 'text-hydrangea-purple',
                    'btn'      => 'text-hydrangea-purple hover:text-hydrangea-green',
                    'judul'    => 'Pengalaman Parenting di Tengah Pandemi',
                    'deskripsi'=> 'Mari berbagi cerita dan tips menghadapi homeschooling dan work from home dengan anak.',
                    'penulis'  => 'Irfan, Bandung',
                    'waktu'    => '5 hari yang lalu',
                    'balasan'  => 8,
                    'views'    => 32,
                ],
                [
                    'bg'       => 'bg-hydrangea-purple',
                    'warna'    => 'text-hydrangea-green',
                    'btn'      => 'text-hydrangea-green hover:text-hydrangea-purple',
                    'judul'    => 'Edukasi Seksual untuk Anak Remaja',
                    'deskripsi'=> 'Bagaimana cara membicarakan topik ini dengan anak tanpa rasa malu?',
                    'penulis'  => 'Glory, Yogyakarta',
                    'waktu'    => '1 minggu yang lalu',
                    'balasan'  => 15,
                    'views'    => 60,
                ],
                [
                    'bg'       => 'bg-hydrangea-green',
                    'warna'    => 'text-hydrangea-purple',
                    'btn'      => 'text-hydrangea-purple hover:text-hydrangea-green',
                    'judul'    => 'Mendorong Kreativitas Anak Melalui Aktivitas Online',
                    'deskripsi'=> 'Rekomendasi aplikasi dan website edukasi yang menyenangkan untuk anak.',
                    'penulis'  => 'Darnel, Surabaya',
                    'waktu'    => '3 hari yang lalu',
                    'balasan'  => 6,
                    'views'    => 28,
                ],
            ];
            ?>

            <div class="space-y-6" id="forum-container">
                <?php foreach ($topik_forum as $topik): ?>
                <div class="<?php echo $topik['bg']; ?> p-6 rounded-lg shadow-lg">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-semibold <?php echo $topik['warna']; ?> mb-2">
                                <a href="#" class="hover:underline"><?php echo htmlspecialchars($topik['judul']); ?></a>
                            </h3>
                            <p class="text-gray-700 mb-2"><?php echo htmlspecialchars($topik['deskripsi']); ?></p>
                            <p class="text-sm text-gray-600">
                                Oleh: <span class="font-semibold"><?php echo htmlspecialchars($topik['penulis']); ?></span>
                                - <?php echo $topik['waktu']; ?>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600"><?php echo $topik['balasan']; ?> Balasan</p>
                            <p class="text-sm text-gray-600"><?php echo $topik['views']; ?> Views</p>
                        </div>
                    </div>
                    <div class="flex space-x-4">
                        <button class="<?php echo $topik['btn']; ?> transition">Baca Lebih Lanjut</button>
                        <button class="<?php echo $topik['btn']; ?> transition">Balas</button>
                        <button class="delete-topic-btn text-red-500 hover:text-red-700 transition">Hapus</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php
            $halaman_sekarang = 1;
            $total_halaman    = 5;
            ?>
            <div class="mt-12 text-center">
                <button class="bg-hydrangea-purple text-white px-4 py-2 rounded hover:bg-purple-300 transition mr-2"
                    <?php echo ($halaman_sekarang <= 1) ? 'disabled' : ''; ?>>
                    Sebelumnya
                </button>
                <span class="px-4 py-2">
                    Halaman <?php echo $halaman_sekarang; ?> dari <?php echo $total_halaman; ?>
                </span>
                <button class="bg-hydrangea-purple text-white px-4 py-2 rounded hover:bg-purple-300 transition ml-2"
                    <?php echo ($halaman_sekarang >= $total_halaman) ? 'disabled' : ''; ?>>
                    Selanjutnya
                </button>
            </div>
        </div>
    </section>

    <!-- Modal Buat Topik Baru -->
    <div id="create-topic-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
            <h3 class="text-2xl font-bold text-hydrangea-purple mb-4">Buat Topik Baru</h3>
            <div id="create-topic-form">
                <div class="mb-4">
                    <label for="topic-title" class="block text-gray-700 mb-2">Judul Topik</label>
                    <input type="text" id="topic-title" class="w-full px-3 py-2 border border-gray-300 rounded" required>
                </div>
                <div class="mb-4">
                    <label for="topic-description" class="block text-gray-700 mb-2">Deskripsi</label>
                    <textarea id="topic-description" class="w-full px-3 py-2 border border-gray-300 rounded" rows="4" required></textarea>
                </div>
                <div class="mb-4">
                    <label for="topic-author" class="block text-gray-700 mb-2">Nama Anda</label>
                    <input type="text" id="topic-author" class="w-full px-3 py-2 border border-gray-300 rounded" required>
                </div>
                <div class="mb-4">
                    <label for="topic-location" class="block text-gray-700 mb-2">Lokasi</label>
                    <input type="text" id="topic-location" class="w-full px-3 py-2 border border-gray-300 rounded" required>
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-btn" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Batal</button>
                    <button type="button" id="submit-topic-btn" class="px-4 py-2 bg-hydrangea-green text-black rounded hover:bg-green-400">Buat Topik</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-hydrangea-purple py-8">
        <div class="container mx-auto px-4 text-center">
            <p class="text-hydrangea-green">&copy; <?php echo date('Y'); ?> Aku dan Kamu. Semua hak dilindungi.</p>
            <p class="text-gray-600 mt-2">Menghubungkan Keluarga di Dunia Digital</p>
        </div>
    </footer>

    <script>
        // Toggle mobile menu
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Elemen modal
        const createTopicBtn  = document.getElementById('create-topic-btn');
        const modal           = document.getElementById('create-topic-modal');
        const cancelBtn       = document.getElementById('cancel-btn');
        const submitTopicBtn  = document.getElementById('submit-topic-btn');
        const forumContainer  = document.getElementById('forum-container');

        // Tampilkan modal
        createTopicBtn.addEventListener('click', () => {
            modal.classList.remove('hidden');
        });

        // Sembunyikan modal
        cancelBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
            document.getElementById('topic-title').value       = '';
            document.getElementById('topic-description').value = '';
            document.getElementById('topic-author').value      = '';
            document.getElementById('topic-location').value    = '';
        });

        // Tambah topik baru
        submitTopicBtn.addEventListener('click', () => {
            const title       = document.getElementById('topic-title').value.trim();
            const description = document.getElementById('topic-description').value.trim();
            const author      = document.getElementById('topic-author').value.trim();
            const location    = document.getElementById('topic-location').value.trim();

            if (!title || !description || !author || !location) {
                alert('Harap isi semua kolom!');
                return;
            }

            const existingTopics = forumContainer.querySelectorAll('[class*="bg-hydrangea"]');
            const isEven  = existingTopics.length % 2 === 0;
            const bgClass   = isEven ? 'bg-hydrangea-purple' : 'bg-hydrangea-green';
            const textClass = isEven ? 'text-hydrangea-green' : 'text-hydrangea-purple';
            const btnClass  = isEven
                ? 'text-hydrangea-green hover:text-hydrangea-purple'
                : 'text-hydrangea-purple hover:text-hydrangea-green';

            const newTopic = document.createElement('div');
            newTopic.className = `${bgClass} p-6 rounded-lg shadow-lg`;
            newTopic.innerHTML = `
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-semibold ${textClass} mb-2">
                            <a href="#" class="hover:underline">${title}</a>
                        </h3>
                        <p class="text-gray-700 mb-2">${description}</p>
                        <p class="text-sm text-gray-600">Oleh: <span class="font-semibold">${author}, ${location}</span> - Baru saja</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">0 Balasan</p>
                        <p class="text-sm text-gray-600">0 Views</p>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <button class="${btnClass} transition">Baca Lebih Lanjut</button>
                    <button class="${btnClass} transition">Balas</button>
                    <button class="delete-topic-btn text-red-500 hover:text-red-700 transition">Hapus</button>
                </div>
            `;

            forumContainer.appendChild(newTopic);
            modal.classList.add('hidden');
            document.getElementById('topic-title').value       = '';
            document.getElementById('topic-description').value = '';
            document.getElementById('topic-author').value      = '';
            document.getElementById('topic-location').value    = '';
        });

        // Hapus topik
        forumContainer.addEventListener('click', (e) => {
            if (e.target.classList.contains('delete-topic-btn')) {
                const card = e.target.closest('[class*="bg-hydrangea"]');
                if (card) card.remove();
            }
        });
    </script>
</body>
</html>
