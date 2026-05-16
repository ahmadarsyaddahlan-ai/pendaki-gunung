<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #121414;
            color: #e2e2e2;
        }
        h1, h2, h3 {
            font-family: 'Montserrat', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .hero-gradient {
            background: linear-gradient(to bottom, rgba(18, 20, 20, 0.2), #121414);
        }
        .btn-primary {
            background: linear-gradient(135deg, #ffb68b 0%, #ff7f1c 100%);
            color: #28332c;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 127, 28, 0.3);
        }
    </style>
</head>
<body class="overflow-x-hidden">
    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass mt-2 mx-auto max-w-6xl left-0 right-0 rounded-xl px-5 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <div class="w-10 h-10 bg-[#bdcac0] rounded-lg flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#28332c]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <span class="text-xl font-bold tracking-tight">PENDAKI <span class="text-[#ffb68b]">NUSANTARA</span></span>
        </div>
        <!-- Desktop Menu -->
        <div class="hidden md:flex space-x-8 font-medium text-sm uppercase tracking-wider">
            <a href="<?= URLROOT ?>/home/index" class="hover:text-[#ffb68b] transition-colors">Beranda</a>
            <a href="#mountains" class="hover:text-[#ffb68b] transition-colors">Gunung</a>
            <a href="#trips" class="hover:text-[#ffb68b] transition-colors">Trip</a>

        </div>
        
        <div class="flex items-center space-x-3">
            <div class="hidden md:flex items-center space-x-3">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="<?= URLROOT ?>/<?php echo $_SESSION['user_role']; ?>/index" class="text-[11px] font-bold text-[#adceb9] hover:underline">DASHBOARD</a>
                    <a href="<?= URLROOT ?>/auth/logout" class="bg-red-500/20 text-red-400 px-4 py-1.5 rounded-lg text-[11px] font-bold hover:bg-red-500/30 transition-all">KELUAR</a>
                <?php else: ?>
                    <a href="<?= URLROOT ?>/auth/login" class="text-[11px] font-semibold hover:text-[#ffb68b]">MASUK</a>
                    <a href="<?= URLROOT ?>/auth/register" class="btn-primary px-5 py-1.5 rounded-lg text-[11px] font-bold">DAFTAR</a>
                <?php endif; ?>
            </div>
            
            <!-- Mobile Menu Button -->
            <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden glass p-2 rounded-lg text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Drawer (Hidden by default) -->
        <div id="mobile-menu" class="hidden absolute top-20 left-0 right-0 glass m-4 p-6 rounded-2xl md:hidden flex flex-col space-y-4 z-50">
            <a href="#mountains" class="font-bold py-2 border-b border-white/5">Gunung</a>
            <a href="#trips" class="font-bold py-2 border-b border-white/5">Trip Mendatang</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="<?= URLROOT ?>/<?php echo $_SESSION['user_role']; ?>/index" class="text-[#adceb9] font-bold">Dashboard</a>
                <a href="<?= URLROOT ?>/auth/logout" class="text-red-400 font-bold">Keluar</a>
            <?php else: ?>
                <a href="<?= URLROOT ?>/auth/login" class="font-bold">Masuk</a>
                <a href="<?= URLROOT ?>/auth/register" class="text-[#ffb68b] font-bold">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="<?= URLROOT ?>/assets/img/hero.png" alt="Hero Mountain" class="w-full h-full object-cover">
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        
        <div class="relative z-10 text-center px-4 max-w-4xl">
            <span class="inline-block px-4 py-1 rounded-full glass text-xs font-bold tracking-widest text-[#adceb9] mb-6 uppercase">Expedition Awaits</span>
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">Taklukkan Puncak,<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-[#ffb68b] to-[#ff7f1c]">Temukan Jati Dirimu</span></h1>
            <p class="text-base md:text-lg text-gray-400 mb-10 max-w-2xl mx-auto">Platform pendakian gunung terlengkap di Indonesia. Booking trip, cek perlengkapan, dan bergabung dengan komunitas pendaki profesional.</p>

        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 px-6 max-w-5xl mx-auto -mt-20 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="glass p-6 rounded-3xl">
                <h3 class="text-3xl font-bold text-[#ffb68b] mb-1">50+</h3>
                <p class="text-gray-400 font-medium uppercase tracking-widest text-[10px]">Gunung Terdaftar</p>
            </div>
            <div class="glass p-6 rounded-3xl">
                <h3 class="text-3xl font-bold text-[#ffb68b] mb-1">1.2k+</h3>
                <p class="text-gray-400 font-medium uppercase tracking-widest text-[10px]">Trip Berhasil</p>
            </div>
            <div class="glass p-6 rounded-3xl">
                <h3 class="text-3xl font-bold text-[#ffb68b] mb-1">5k+</h3>
                <p class="text-gray-400 font-medium uppercase tracking-widest text-[10px]">Pendaki Aktif</p>
            </div>
        </div>
    </section>

    <!-- Featured Mountains -->
    <section id="mountains" class="py-16 px-6 max-w-6xl mx-auto">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-4xl font-bold mb-4">Gunung Populer</h2>
                <p class="text-gray-400">Pilih destinasi puncak impian Anda berikutnya.</p>
            </div>
            
            <!-- Search Form -->
            <form action="<?= URLROOT ?>/home/index" method="GET" class="flex items-center">
                <div class="glass flex items-center px-4 py-2 rounded-2xl border border-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" placeholder="Cari gunung atau lokasi..." class="bg-transparent outline-none text-sm w-64" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                </div>
            </form>
        </div>
        
        <div class="flex flex-wrap items-center gap-4 mb-8">
            <a href="<?= URLROOT ?>/home/index#mountains" class="px-6 py-2 rounded-full border border-white/10 text-xs font-bold uppercase tracking-widest hover:bg-[#ffb68b] hover:text-[#28332c] transition-all <?php echo !isset($_GET['difficulty']) ? 'bg-[#ffb68b] text-[#28332c]' : ''; ?>">Semua</a>
            <a href="<?= URLROOT ?>/home/index?difficulty=easy#mountains" class="px-6 py-2 rounded-full border border-white/10 text-xs font-bold uppercase tracking-widest hover:bg-[#adceb9] hover:text-[#28332c] transition-all <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'easy') ? 'bg-[#adceb9] text-[#28332c]' : ''; ?>">Easy</a>
            <a href="<?= URLROOT ?>/home/index?difficulty=medium#mountains" class="px-6 py-2 rounded-full border border-white/10 text-xs font-bold uppercase tracking-widest hover:bg-yellow-500 hover:text-[#28332c] transition-all <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'medium') ? 'bg-yellow-500 text-[#28332c]' : ''; ?>">Medium</a>
            <a href="<?= URLROOT ?>/home/index?difficulty=hard#mountains" class="px-6 py-2 rounded-full border border-white/10 text-xs font-bold uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'hard') ? 'bg-red-500 text-white' : ''; ?>">Hard</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach($data['mountains'] as $mountain): ?>
            <div class="glass rounded-3xl overflow-hidden group cursor-pointer">
                <div class="h-64 overflow-hidden relative">
                    <?php $img = !empty($mountain->image_url) ? $mountain->image_url : URLROOT . '/assets/img/hero.png'; ?>
                    <img src="<?php echo $img; ?>" alt="<?php echo $mountain->name; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 glass px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider text-[#adceb9]">
                        <?php echo $mountain->difficulty_level; ?>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-xs text-gray-500 font-medium mb-1 uppercase tracking-wider"><?php echo $mountain->location; ?></p>
                    <h3 class="text-xl font-bold mb-4"><?php echo $mountain->name; ?></h3>
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-sm font-medium text-gray-400"><?php echo $mountain->height_mdpl; ?> MDPL</span>
                            <?php if($mountain->avg_rating > 0): ?>
                            <div class="flex items-center text-[#ffb68b] text-[10px] mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 fill-current mr-1" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                <?php echo $mountain->avg_rating; ?> / 5.0
                            </div>
                            <?php endif; ?>
                        </div>
                        <a href="<?= URLROOT ?>/mountain/detail/<?php echo $mountain->id; ?>" class="text-[#ffb68b] text-sm font-bold">Detail &rarr;</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Upcoming Trips -->
    <section id="trips" class="py-16 bg-white/5 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold">Trip Mendatang</h2>
                <p class="text-gray-400 mt-4">Pilih ekspedisi Anda dan bergabunglah dengan pendaki lainnya.</p>
            </div>
            
            <div class="space-y-4">
                <?php foreach($data['trips'] as $trip): ?>
                <div class="glass p-6 rounded-3xl flex flex-col md:flex-row items-center justify-between hover:bg-white/10 transition-all">
                    <div class="flex items-center space-x-6 mb-4 md:mb-0">
                        <div class="relative w-20 h-20 rounded-2xl overflow-hidden group">
                            <?php $trip_img = !empty($trip->image_url) ? $trip->image_url : URLROOT . '/assets/img/hero.png'; ?>
                            <img src="<?php echo $trip_img; ?>" class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:opacity-60 transition-opacity">
                            <div class="relative z-10 h-full flex flex-col items-center justify-center text-center bg-black/20">
                                <span class="text-[10px] font-bold text-white uppercase"><?php echo date('M', strtotime($trip->start_date)); ?></span>
                                <span class="text-2xl font-bold text-[#ffb68b]"><?php echo date('d', strtotime($trip->start_date)); ?></span>
                            </div>
                        </div>
                        <div>
                            <a href="<?= URLROOT ?>/trip/detail/<?php echo $trip->id; ?>" class="hover:text-[#ffb68b] transition-colors">
                                <h4 class="text-xl font-bold"><?php echo $trip->title; ?></h4>
                            </a>
                            <p class="text-sm text-gray-500"><?php echo $trip->mountain_name; ?> • <?php echo $trip->quota; ?> Kuota Tersisa</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-8">
                        <div class="text-right">
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-widest mb-1">Mulai Dari</p>
                            <p class="text-2xl font-bold text-[#adceb9]">Rp <?php echo number_format($trip->price); ?></p>
                        </div>
                        <a href="<?= URLROOT ?>/booking/create/<?php echo $trip->id; ?>" class="btn-primary px-8 py-3 rounded-xl font-bold">Booking</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-white/5 text-center text-gray-500 text-sm">
        <p>&copy; 2026 Pendaki Gunung Nusantara. Built with ❤️ for adventurers.</p>
    </footer>
</body>
</html>
