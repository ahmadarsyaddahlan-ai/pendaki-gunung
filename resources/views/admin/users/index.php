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
            <a href="<?= URLROOT ?>/admin/users" class="flex items-center space-x-3 p-3 rounded-xl bg-[#ffb68b]/10 text-[#ffb68b]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="font-semibold text-[13px]">Pengguna</span>
            </a>
            
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-8 mb-4 px-3">Keuangan</p>
            <a href="<?= URLROOT ?>/admin/verifications" class="flex items-center justify-between p-3 rounded-xl hover:bg-white/5 transition-colors group">
                <div class="flex items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-gray-400 group-hover:text-white text-[13px]">Verifikasi</span>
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
        <h2 class="text-2xl font-bold mb-10">Daftar Seluruh Pengguna</h2>

        <div class="glass rounded-3xl overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-white/5 text-[10px] font-bold uppercase tracking-widest text-gray-500">
                    <tr>
                        <th class="px-8 py-4">Nama</th>
                        <th class="px-8 py-4">Email</th>
                        <th class="px-8 py-4">Role</th>
                        <th class="px-8 py-4">Terdaftar Pada</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php foreach($data['users'] as $user): ?>
                    <tr class="hover:bg-white/5 transition-colors">
                        <td class="px-8 py-4 flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-[#adceb9] flex items-center justify-center text-[10px] font-bold text-[#28332c]">
                                <?php echo strtoupper(substr($user->name, 0, 2)); ?>
                            </div>
                            <span class="text-sm"><?php echo $user->name; ?></span>
                        </td>
                        <td class="px-8 py-4 text-sm text-gray-400"><?php echo $user->email; ?></td>
                        <td class="px-8 py-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold <?php echo ($user->role == 'admin') ? 'bg-red-500/10 text-red-400' : 'bg-blue-500/10 text-blue-400'; ?> uppercase">
                                <?php echo $user->role; ?>
                            </span>
                        </td>
                        <td class="px-8 py-4 text-sm text-gray-500"><?php echo date('d M Y', strtotime($user->created_at)); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
