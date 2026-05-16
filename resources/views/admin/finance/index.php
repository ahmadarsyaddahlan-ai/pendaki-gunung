<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0c0f0f; color: #e2e2e2; }
        h1, h2, h3 { font-family: 'Montserrat', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.05); }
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
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 transform -translate-x-full lg:relative lg:translate-x-0 w-64 admin-sidebar bg-[#121414] h-full flex flex-col p-5 z-40 transition-transform duration-300 ease-in-out border-r border-white/5">
        <a href="<?= URLROOT ?>/home/index" class="flex items-center space-x-3 mb-12 hover:opacity-80 transition-opacity px-3">
            <div class="w-8 h-8 bg-[#ffb68b] rounded flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#28332c]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m10 4a2 2 0 100-4m0 4a2 2 0 110-4m-4 1v8m-6-5h8" />
                </svg>
            </div>
            <span class="text-base font-bold tracking-tight">PGN <span class="text-[#ffb68b]">ADMIN</span></span>
        </a>

        <nav class="flex-1 space-y-1">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-4 px-3">Sistem</p>
            <a href="<?= URLROOT ?>/home/index" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-[#ffb68b]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="text-gray-400 group-hover:text-white text-[13px] font-medium">Beranda</span>
            </a>
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-6 mb-4 px-3">Utama</p>
            <a href="<?= URLROOT ?>/admin/index" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                <span class="text-gray-400 group-hover:text-white text-[13px]">Overview</span>
            </a>
            
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-8 mb-4 px-3">Keuangan</p>
            <a href="<?= URLROOT ?>/admin/verifications" class="flex items-center justify-between p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <div class="flex items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-gray-400 group-hover:text-white text-[13px]">Verifikasi</span>
                </div>
                <span class="bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full font-bold"><?php echo $data['stats']->pending_payments; ?></span>
            </a>
            <a href="<?= URLROOT ?>/admin/finance" class="flex items-center space-x-3 p-3 rounded-xl bg-[#ffb68b]/10 text-[#ffb68b]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-semibold text-[13px]">Laporan Keuangan</span>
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
            <h2 class="text-2xl font-bold">Laporan Keuangan</h2>
            <div class="glass px-4 py-2 rounded-xl flex items-center space-x-2">
                <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Periode: All Time</span>
            </div>
        </header>

        <!-- Revenue Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="glass p-6 rounded-3xl border-l-4 border-green-500">
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest mb-2">Total Pendapatan (Sukses)</p>
                <h3 class="text-3xl font-bold text-green-400">Rp <?php echo number_format($data['stats']->total_revenue); ?></h3>
                <p class="text-xs text-gray-500 mt-2">Dihitung dari trip yang sudah diverifikasi</p>
            </div>
            <div class="glass p-6 rounded-3xl border-l-4 border-yellow-500">
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest mb-2">Potensi Pendapatan (Pending)</p>
                <h3 class="text-3xl font-bold text-yellow-400">Rp <?php echo number_format($data['stats']->pending_revenue); ?></h3>
                <p class="text-xs text-gray-500 mt-2">Menunggu verifikasi pembayaran</p>
            </div>
            <div class="glass p-6 rounded-3xl">
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest mb-2">Total Transaksi Sukses</p>
                <h3 class="text-3xl font-bold"><?php echo $data['stats']->successful_transactions; ?></h3>
                <p class="text-xs text-gray-500 mt-2">Jumlah pendaki yang sudah bayar</p>
            </div>
        </div>

        <!-- Financial History -->
        <div class="glass rounded-3xl overflow-hidden">
            <div class="px-8 py-6 border-b border-white/5">
                <h3 class="font-bold text-lg text-[#ffb68b]">Riwayat Arus Kas Masuk</h3>
            </div>
            <table class="w-full text-left">
                <thead class="bg-white/5 text-[10px] font-bold uppercase tracking-widest text-gray-500">
                    <tr>
                        <th class="px-8 py-4">Tanggal</th>
                        <th class="px-8 py-4">User / Pendaki</th>
                        <th class="px-8 py-4">Detail Trip</th>
                        <th class="px-8 py-4 text-right">Jumlah (IDR)</th>
                        <th class="px-8 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if(empty($data['bookings'])): ?>
                        <tr><td colspan="5" class="text-center py-10 text-gray-500 text-sm">Belum ada riwayat transaksi.</td></tr>
                    <?php else: ?>
                        <?php foreach($data['bookings'] as $booking): ?>
                        <tr class="hover:bg-white/2 transition-colors">
                            <td class="px-8 py-4 text-xs text-gray-400"><?php echo date('d M Y', strtotime($booking->created_at)); ?></td>
                            <td class="px-8 py-4 text-sm font-medium"><?= htmlspecialchars($booking->user_name, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="px-8 py-4 text-xs"> $booking->trip_title; ?></td>
                            <td class="px-8 py-4 text-sm font-bold text-right <?php echo ($booking->status == 'confirmed') ? 'text-green-400' : 'text-gray-400'; ?>">
                                Rp <?php echo number_format($booking->total_amount); ?>
                            </td>
                            <td class="px-8 py-4">
                                <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase <?php echo ($booking->status == 'confirmed') ? 'bg-green-500/10 text-green-400' : 'bg-yellow-500/10 text-yellow-400'; ?>">
                                    <?php echo $booking->status; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
