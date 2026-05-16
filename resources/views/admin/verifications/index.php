<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0c0f0f; color: #e2e2e2; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-[#121414] h-full flex flex-col p-5 z-30 border-r border-white/5">
        <a href="<?= URLROOT ?>/home/index" class="flex items-center space-x-3 mb-12 hover:opacity-80 transition-opacity">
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
            <a href="<?= URLROOT ?>/admin/verifications" class="flex items-center justify-between p-3 rounded-xl bg-[#ffb68b]/10 text-[#ffb68b]">
                <div class="flex items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-semibold text-[13px]">Verifikasi</span>
                </div>
            </a>
            <a href="<?= URLROOT ?>/admin/finance" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-gray-400 group-hover:text-white text-[13px]">Laporan Keuangan</span>
            </a>
        </nav>

        <div class="mt-auto pt-6 border-t border-white/5 text-center">
            <a href="<?= URLROOT ?>/auth/logout" class="text-red-400 text-xs font-bold hover:underline">LOGOUT</a>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-10">
        <h2 class="text-2xl font-bold mb-10">Daftar Pembayaran Masuk</h2>
        <?php flash('admin_msg'); ?>

        <div class="glass rounded-3xl overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-white/5 text-[10px] font-bold uppercase tracking-widest text-gray-500">
                    <tr>
                        <th class="px-8 py-4">User</th>
                        <th class="px-8 py-4">Paket Trip</th>
                        <th class="px-8 py-4">Bukti Bayar</th>
                        <th class="px-8 py-4">Status</th>
                        <th class="px-8 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if(empty($data['bookings'])): ?>
                        <tr><td colspan="5" class="text-center py-10 text-gray-500 text-sm">Tidak ada transaksi yang perlu diverifikasi.</td></tr>
                    <?php else: ?>
                        <?php foreach($data['bookings'] as $booking): ?>
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-8 py-4 text-sm font-bold"><?php echo $booking->user_name; ?></td>
                            <td class="px-8 py-4 text-sm"><?php echo $booking->trip_title; ?></td>
                            <td class="px-8 py-4">
                                <?php if($booking->proof_url): ?>
                                    <button onclick="viewProof('<?= URLROOT ?>/uploads/payment_proofs/<?php echo $booking->proof_url; ?>')" class="text-blue-400 text-xs underline font-bold uppercase">Lihat Gambar</button>
                                <?php else: ?>
                                    <span class="text-gray-600 text-xs italic">Belum Upload</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-8 py-4 text-sm">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold <?php echo ($booking->status == 'confirmed') ? 'bg-green-500/10 text-green-400' : 'bg-yellow-500/10 text-yellow-400'; ?> uppercase">
                                    <?php echo $booking->status; ?>
                                </span>
                            </td>
                            <td class="px-8 py-4">
                                <?php if($booking->status == 'pending' && $booking->proof_url): ?>
                                    <a href="<?= URLROOT ?>/admin/verify/<?php echo $booking->id; ?>" class="bg-[#adceb9] text-[#28332c] px-3 py-1 rounded text-[10px] font-bold mr-2">VERIFIKASI</a>
                                    <a href="<?= URLROOT ?>/admin/reject/<?php echo $booking->id; ?>" class="bg-red-500/20 text-red-400 px-3 py-1 rounded text-[10px] font-bold">TOLAK</a>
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
