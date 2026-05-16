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
            background-color: #0c0f0f;
            color: #e2e2e2;
        }
        h1, h2, h3 { font-family: 'Montserrat', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .admin-sidebar { border-right: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="flex h-screen overflow-hidden bg-[#0c0f0f]">
    <!-- Mobile Menu Toggle -->
    <button onclick="document.getElementById('admin-sidebar').classList.toggle('-translate-x-full')" class="lg:hidden fixed bottom-6 right-6 z-50 bg-[#ffb68b] text-[#28332c] p-4 rounded-full shadow-2xl">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
        </svg>
    </button>

    <!-- Admin Sidebar -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 transform -translate-x-full lg:relative lg:translate-x-0 w-64 admin-sidebar bg-[#121414] h-full flex flex-col p-5 z-40 transition-transform duration-300 ease-in-out">
        <a href="<?= URLROOT ?>/home/index" class="flex items-center space-x-3 mb-10 hover:opacity-80 transition-opacity px-3">
            <div class="w-8 h-8 bg-[#ffb68b] rounded flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#28332c]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m10 4a2 2 0 100-4m0 4a2 2 0 110-4m-4 1v8m-6-5h8" />
                </svg>
            </div>
            <span class="text-base font-bold tracking-tight">PGN <span class="text-[#ffb68b]">ADMIN</span></span>
        </a>

        <nav class="flex-1 space-y-1 overflow-y-auto">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-4 px-3">Sistem</p>
            <a href="<?= URLROOT ?>/home/index" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-[#ffb68b]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="text-gray-400 group-hover:text-white text-[13px] font-medium">Beranda</span>
            </a>
            
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-6 mb-4 px-3">Utama</p>
            <a href="<?= URLROOT ?>/admin/index" class="flex items-center space-x-3 p-3 rounded-xl bg-[#ffb68b]/10 text-[#ffb68b]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                <span class="font-semibold text-[13px]">Overview</span>
            </a>

            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-8 mb-4 px-3">Manajemen</p>
            <a href="<?= URLROOT ?>/admin/users" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="text-gray-400 group-hover:text-white text-[13px]">Pengguna</span>
            </a>
            <a href="<?= URLROOT ?>/admin/mountains" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="text-gray-400 group-hover:text-white text-[13px]">Gunung</span>
            </a>
            <a href="<?= URLROOT ?>/admin/trips" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-gray-400 group-hover:text-white text-[13px]">Trip & Ekspedisi</span>
            </a>

            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-8 mb-4 px-3">Keuangan</p>
            <a href="<?= URLROOT ?>/admin/verifications" class="flex items-center justify-between p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <div class="flex items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-gray-400 group-hover:text-white text-[13px]">Verifikasi</span>
                </div>
                <span class="bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full font-bold"><?php echo $data['stats']['pending_payments']; ?></span>
            </a>
            <a href="<?= URLROOT ?>/admin/finance" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-gray-400 group-hover:text-white text-[13px]">Laporan Keuangan</span>
            </a>
        </nav>

        <div class="mt-auto pt-6 border-t border-white/5">
            <a href="<?= URLROOT ?>/auth/logout" class="flex items-center space-x-3 p-3 rounded-xl text-red-400 hover:bg-red-500/10 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="font-bold text-[13px]">LOGOUT</span>
            </a>
        </div>
    </aside>


    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto p-6 lg:p-10 bg-[#0c0f0f]">
        <header class="flex justify-between items-center mb-10">
            <h2 class="text-2xl font-bold">Admin Dashboard</h2>
            <div class="flex items-center space-x-4">
                <div class="glass px-4 py-2 rounded-xl flex items-center space-x-2">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <span class="text-xs font-bold uppercase tracking-wider">System Online</span>
                </div>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
            <a href="<?= URLROOT ?>/admin/users" class="glass p-5 rounded-2xl hover:bg-white/5 transition-all group">
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest mb-2 group-hover:text-[#ffb68b]">Total User</p>
                <h3 class="text-2xl font-bold"><?php echo number_format($data['stats']['users']); ?></h3>
                <p class="text-[10px] text-green-500 mt-2">+12% vs bulan lalu</p>
            </a>
            <a href="<?= URLROOT ?>/admin/mountains" class="glass p-5 rounded-2xl hover:bg-white/5 transition-all group">
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest mb-2 group-hover:text-[#ffb68b]">Gunung</p>
                <h3 class="text-2xl font-bold"><?php echo $data['stats']['mountains']; ?></h3>
                <p class="text-[10px] text-gray-500 mt-2">Aktif di platform</p>
            </a>
            <a href="<?= URLROOT ?>/admin/trips" class="glass p-5 rounded-2xl border-l-4 border-[#ffb68b] hover:bg-white/5 transition-all group">
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest mb-2 group-hover:text-[#ffb68b]">Trip Berjalan</p>
                <h3 class="text-2xl font-bold"><?php echo $data['stats']['trips']; ?></h3>
                <p class="text-[10px] text-blue-500 mt-2">8 trip selesai minggu ini</p>
            </a>
            <a href="<?= URLROOT ?>/admin/verifications" class="glass p-5 rounded-2xl border-l-4 border-red-500 hover:bg-white/5 transition-all group">
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest mb-2 group-hover:text-red-400">Verifikasi Pending</p>
                <h3 class="text-2xl font-bold text-red-500"><?php echo $data['stats']['pending_payments']; ?></h3>
                <p class="text-[10px] text-gray-500 mt-2">Butuh tindakan segera</p>
            </a>
        </div>

        <!-- Recent Activity Table -->
        <div class="glass rounded-3xl overflow-hidden">
            <div class="px-8 py-6 border-b border-white/5 flex justify-between items-center">
                <h3 class="font-bold">Verifikasi Pembayaran Terbaru</h3>
                <?php flash('admin_msg'); ?>
            </div>
            <table class="w-full text-left">
                <thead class="bg-white/5 text-[10px] font-bold uppercase tracking-widest text-gray-500">
                    <tr>
                        <th class="px-8 py-4">User</th>
                        <th class="px-8 py-4">Trip</th>
                        <th class="px-8 py-4">Jumlah</th>
                        <th class="px-8 py-4">Status</th>
                        <th class="px-8 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if(empty($data['bookings'])): ?>
                        <tr><td colspan="5" class="text-center py-10 text-gray-500 text-sm">Belum ada pemesanan masuk.</td></tr>
                    <?php else: ?>
                        <?php foreach($data['bookings'] as $booking): ?>
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-8 py-4 flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-[#adceb9] flex items-center justify-center text-[10px] font-bold text-[#28332c]">
                                    <?php echo strtoupper(substr($booking->user_name, 0, 2)); ?>
                                </div>
                                <span class="text-sm"><?php echo $booking->user_name; ?></span>
                            </td>
                            <td class="px-8 py-4 text-sm"><?= htmlspecialchars($booking->trip_title, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="px-8 py-4 text-sm font-bold">Rp <?php echo number_format($booking->total_amount); ?></td>
                            <td class="px-8 py-4">
                                <?php 
                                    $status_class = 'bg-yellow-500/10 text-yellow-500';
                                    if($booking->status == 'confirmed') $status_class = 'bg-[#adceb9]/10 text-[#adceb9]';
                                    if($booking->status == 'cancelled') $status_class = 'bg-red-500/10 text-red-500';
                                ?>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold <?php echo $status_class; ?> uppercase">
                                    <?= htmlspecialchars($booking->status, ENT_QUOTES, 'UTF-8'); ?> 
                                </span>
                            </td>
                            <td class="px-8 py-4">
                                <?php if($booking->status == 'pending'): ?>
                                    <?php if($booking->proof_url): ?>
                                        <button onclick="viewProof('<?= URLROOT ?>/uploads/payment_proofs/<?php echo $booking->proof_url; ?>')" class="block text-[10px] text-blue-400 font-bold mb-2 underline uppercase text-left">LIHAT BUKTI</button>
                                    <?php endif; ?>
                                    <a href="<?= URLROOT ?>/admin/verify/<?php echo $booking->id; ?>" class="text-[#adceb9] hover:underline text-xs font-bold mr-4">Verifikasi</a>
                                    <a href="<?= URLROOT ?>/admin/reject/<?php echo $booking->id; ?>" class="text-red-400 hover:underline text-xs font-bold">Tolak</a>
                                <?php else: ?>
                                    <span class="text-gray-600 text-xs">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Proof Modal -->
    <div id="proofModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-6 bg-black/90">
        <button onclick="closeModal()" class="absolute top-10 right-10 text-white hover:text-[#ffb68b] transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <div class="max-w-4xl max-h-full overflow-auto">
            <img id="modalImage" src="" class="rounded-2xl shadow-2xl border border-white/10 mx-auto">
        </div>
    </div>

    <script>
        function viewProof(url) {
            document.getElementById('modalImage').src = url;
            document.getElementById('proofModal').classList.remove('hidden');
        }
        function closeModal() {
            document.getElementById('proofModal').classList.add('hidden');
        }
    </script>
</body>
</html>
