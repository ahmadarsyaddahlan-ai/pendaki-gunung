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
        h1, h2, h3 { font-family: 'Montserrat', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-active {
            border-left: 4px solid #ffb68b;
            background: rgba(255, 182, 139, 0.1);
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 glass h-full flex flex-col p-5 z-30">
        <a href="<?= URLROOT ?>/home/index" class="flex items-center space-x-2 mb-10 hover:opacity-80 transition-opacity">
            <div class="w-7 h-7 bg-[#ffb68b] rounded flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#28332c]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <span class="text-sm font-bold tracking-tight">PENDAKI <span class="text-[#ffb68b]">NUSANTARA</span></span>
        </a>

        <nav class="flex-1 space-y-2">
            <a href="<?= URLROOT ?>/home/index" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-[#ffb68b]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="text-gray-400 group-hover:text-white text-sm font-medium">Beranda</span>
            </a>
            <a href="<?= URLROOT ?>/user/index" class="flex items-center space-x-3 p-3 rounded-xl sidebar-active">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#ffb68b]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="font-semibold">Dashboard</span>
            </a>
            <a href="#trip-list" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span class="text-gray-400">Trip Saya</span>
            </a>
            <a href="#checklist" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span class="text-gray-400">Perlengkapan</span>
            </a>
            <a href="<?= URLROOT ?>/user/profile" class="flex items-center space-x-3 p-3 rounded-xl text-gray-400 hover:text-white transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="text-sm">Profile</span>
            </a>
        </nav>

        <div class="mt-auto pt-6 border-t border-white/10">
            <div class="flex items-center space-x-3 mb-6">
                <img src="<?php echo $data['user']['avatar']; ?>" alt="Avatar" class="w-10 h-10 rounded-full border border-[#ffb68b]">
                <div>
                <h4 class="text-sm font-bold text-white"><?php echo $data['user']['name']; ?></h4>
                <p class="text-[9px] text-gray-500 font-bold uppercase tracking-[2px] mt-0.5"><?php echo $data['user']['role']; ?></p>
            </div>
            </div>
            <a href="<?= URLROOT ?>/home/index" class="flex items-center space-x-3 p-3 rounded-xl text-red-400 hover:bg-red-400/10 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="font-semibold text-sm">Keluar</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto p-8 bg-[#0c0f0f]">
        <!-- Top Header -->
        <header class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-xl font-bold">Halo, <?php echo explode(' ', $data['user']['name'])[0]; ?>! 👋</h2>
                <p class="text-[11px] text-gray-500">Siap untuk petualangan berikutnya?</p>
            </div>
            <div class="flex items-center space-x-4 relative">
                <button onclick="this.nextElementSibling.classList.toggle('hidden')" class="glass p-2 rounded-xl text-gray-400 hover:text-white relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border border-[#121414]"></span>
                </button>
                
                <!-- Notification Dropdown -->
                <div class="hidden absolute right-0 top-12 w-80 glass rounded-3xl p-6 shadow-2xl z-50">
                    <h4 class="font-bold mb-4">Notifikasi</h4>
                    <div class="space-y-4">
                        <div class="p-3 bg-white/5 rounded-xl border-l-4 border-green-500">
                            <p class="text-xs font-bold text-green-500 uppercase mb-1">Berhasil!</p>
                            <p class="text-[11px] text-gray-300">Pembayaran trip Rinjani Anda telah diverifikasi.</p>
                        </div>
                        <div class="p-3 bg-white/5 rounded-xl border-l-4 border-yellow-500 text-gray-500 italic">
                            <p class="text-[11px]">Belum ada notifikasi baru lainnya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
            <div class="glass p-5 rounded-2xl relative overflow-hidden group">
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-[#ffb68b]/10 rounded-full blur-2xl group-hover:bg-[#ffb68b]/20 transition-all"></div>
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest mb-2">Puncak Ditaklukkan</p>
                <div class="flex items-baseline space-x-2">
                    <span class="text-2xl font-bold"><?php echo $data['stats']->total_summits; ?></span>
                    <span class="text-[9px] text-[#adceb9] font-medium">+<?php echo $data['stats']->total_summits; ?> total</span>
                </div>
            </div>
            <div class="glass p-6 rounded-3xl relative overflow-hidden group">
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-[#adceb9]/10 rounded-full blur-2xl group-hover:bg-[#adceb9]/20 transition-all"></div>
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest mb-2">Trip Mendatang</p>
                <div class="flex items-baseline space-x-2">
                    <span class="text-2xl font-bold"><?php echo $data['stats']->upcoming_trips; ?></span>
                    <span class="text-[9px] text-gray-500">Trip Aktif</span>
                </div>
            </div>
            <div class="glass p-6 rounded-3xl relative overflow-hidden group">
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all"></div>
                <p class="text-gray-400 text-[9px] font-bold uppercase tracking-widest mb-2">Total Jarak</p>
                <div class="flex items-baseline space-x-2">
                    <span class="text-2xl font-bold">145</span>
                    <span class="text-[9px] text-gray-500 font-medium">KM</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
            <!-- Trip List (Moved to left 2/3) -->
            <div class="lg:col-span-2" id="trip-list">
                <div class="glass rounded-2xl p-6">
                    <div class="flex justify-between items-center mb-8">
                        <h3 class="text-lg font-bold">Trip Saya</h3>
                        <a href="#" class="text-sm text-[#ffb68b] font-semibold hover:underline">Lihat Semua</a>
                    </div>
                    <div class="space-y-4">
                        <?php if(empty($data['bookings'])): ?>
                            <div class="text-center py-10">
                                <p class="text-gray-500">Anda belum memiliki pesanan trip.</p>
                                <a href="<?= URLROOT ?>/home/index" class="text-[#ffb68b] font-bold mt-4 inline-block">Cari Trip Sekarang &rarr;</a>
                            </div>
                        <?php else: ?>
                            <?php foreach($data['bookings'] as $booking): ?>
                            <div class="p-6 bg-white/5 rounded-3xl hover:bg-white/10 transition-all mb-4">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 rounded-xl bg-gray-800 bg-[url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=200')] bg-cover"></div>
                                        <div>
                                            <h4 class="text-sm font-bold"><?php echo $booking->trip_title; ?></h4>
                                        <p class="text-[10px] text-gray-500"><?php echo date('d M Y', strtotime($booking->start_date)); ?></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <?php 
                                            $status_class = 'bg-yellow-500/10 text-yellow-500';
                                            if($booking->status == 'confirmed') $status_class = 'bg-[#adceb9]/10 text-[#adceb9]';
                                        ?>
                                        <span class="px-3 py-1 rounded-full <?php echo $status_class; ?> text-[9px] font-bold uppercase tracking-wider">
                                            <?php echo $booking->status; ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center border-t border-white/5 pt-4">
                                    <span class="text-xs font-bold text-[#adceb9]">Rp <?php echo number_format($booking->total_amount); ?></span>
                                    
                                    <?php if($booking->status == 'pending'): ?>
                                    <form action="<?= URLROOT ?>/booking/uploadProof" method="POST" enctype="multipart/form-data" class="flex items-center space-x-2">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking->id; ?>">
                                        <input type="file" name="proof" class="text-[9px] text-gray-500 w-24" required>
                                        <button type="submit" class="bg-[#ffb68b] text-[#28332c] text-[9px] font-bold px-2 py-1 rounded">Unggah</button>
                                    </form>
                                    <?php elseif($booking->status == 'confirmed'): ?>
                                        <div class="flex space-x-2">
                                            <a href="<?= URLROOT ?>/booking/ticket/<?php echo $booking->id; ?>" target="_blank" class="text-[9px] font-bold text-[#ffb68b] border border-[#ffb68b]/20 px-2 py-1 rounded hover:bg-[#ffb68b]/10 transition-all flex items-center space-x-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg>
                                                <span>Cetak Tiket</span>
                                            </a>
                                            <button onclick="this.nextElementSibling.classList.toggle('hidden')" class="text-[9px] font-bold text-gray-400 border border-white/10 px-2 py-1 rounded hover:bg-white/5 transition-all">Beri Ulasan</button>
                                            <form action="<?= URLROOT ?>/mountain/store_review" method="POST" class="hidden absolute bg-[#1c1f1f] border border-white/10 p-6 rounded-2xl mt-10 z-20 w-72 shadow-[0_20px_50px_rgba(0,0,0,0.5)]">
                                                <input type="hidden" name="mountain_id" value="<?php echo $booking->mountain_id; ?>">
                                                <div class="mb-4">
                                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Rating</label>
                                                    <select name="rating" class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-sm text-[#ffb68b] outline-none">
                                                        <option value="5" class="bg-[#1c1f1f]">★★★★★ Sempurna</option>
                                                        <option value="4" class="bg-[#1c1f1f]">★★★★ Bagus</option>
                                                        <option value="3" class="bg-[#1c1f1f]">★★★ Cukup</option>
                                                        <option value="2" class="bg-[#1c1f1f]">★★ Kurang</option>
                                                        <option value="1" class="bg-[#1c1f1f]">★ Buruk</option>
                                                    </select>
                                                </div>
                                                <div class="mb-4">
                                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Komentar</label>
                                                    <textarea name="comment" rows="3" class="w-full bg-white/5 border border-white/10 rounded-lg p-3 text-xs outline-none focus:border-[#ffb68b]" placeholder="Bagikan pengalamanmu..."></textarea>
                                                </div>
                                                <button type="submit" class="w-full bg-[#adceb9] text-[#28332c] text-xs font-bold py-2 rounded-xl hover:scale-[1.02] transition-transform">Kirim Ulasan</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Equipment Checklist (Right 1/3) -->
            <div class="lg:col-span-1" id="checklist">
                <div class="glass rounded-3xl p-8">
                    <h3 class="text-xl font-bold mb-6">Persiapan Alat</h3>
                    <div class="space-y-4">
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input type="checkbox" class="w-5 h-5 rounded border-white/10 bg-white/5 checked:bg-[#ffb68b]">
                            <span class="text-sm group-hover:text-[#ffb68b] transition-colors">Carrier / Daypack</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input type="checkbox" class="w-5 h-5 rounded border-white/10 bg-white/5 checked:bg-[#ffb68b]">
                            <span class="text-sm group-hover:text-[#ffb68b] transition-colors">Sepatu Gunung</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input type="checkbox" class="w-5 h-5 rounded border-white/10 bg-white/5 checked:bg-[#ffb68b]">
                            <span class="text-sm group-hover:text-[#ffb68b] transition-colors">Jaket Windproof</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input type="checkbox" class="w-5 h-5 rounded border-white/10 bg-white/5 checked:bg-[#ffb68b]">
                            <span class="text-sm group-hover:text-[#ffb68b] transition-colors">Sleeping Bag</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input type="checkbox" class="w-5 h-5 rounded border-white/10 bg-white/5 checked:bg-[#ffb68b]">
                            <span class="text-sm group-hover:text-[#ffb68b] transition-colors">Matras</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input type="checkbox" class="w-5 h-5 rounded border-white/10 bg-white/5 checked:bg-[#ffb68b]">
                            <span class="text-sm group-hover:text-[#ffb68b] transition-colors">Headlamp / Senter</span>
                        </label>
                    </div>
                    <p class="text-[10px] text-gray-500 mt-8 leading-relaxed">Daftar ini adalah perlengkapan standar pendakian. Pastikan semua dalam kondisi baik sebelum berangkat.</p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
