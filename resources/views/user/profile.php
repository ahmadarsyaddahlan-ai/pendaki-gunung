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
        .input-field { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; padding: 12px; width: 100%; outline: none; transition: border 0.3s; color: white; }
        .input-field:focus { border-color: #adceb9; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    <!-- Sidebar (Simplified) -->
    <aside class="w-72 bg-[#121414] h-full flex flex-col p-6 z-30 border-r border-white/5">
        <a href="<?= URLROOT ?>/user/index" class="text-gray-400 hover:text-white mb-10 block">&larr; Kembali ke Dashboard</a>
        <div class="space-y-2">
            <div class="p-4 bg-[#adceb9]/10 text-[#adceb9] rounded-xl font-bold">Edit Profil</div>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-12">
        <div class="max-w-xl mx-auto">
            <h2 class="text-3xl font-bold mb-10 text-white">Pengaturan Profil</h2>
            
            <?php flash('profile_msg'); ?>

            <form action="<?= URLROOT ?>/user/update_profile" method="POST" class="glass p-10 rounded-3xl space-y-8">
                <div class="flex flex-col items-center mb-10">
                    <div class="w-24 h-24 rounded-full bg-[#adceb9] flex items-center justify-center text-3xl font-bold text-[#28332c] mb-4">
                        <?php echo strtoupper(substr($data['user']['name'], 0, 2)); ?>
                    </div>
                    <span class="text-xs text-gray-500 uppercase font-bold">Foto Profil Otomatis</span>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" class="input-field" value="<?php echo $data['user']['name']; ?>" required>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Alamat Email</label>
                    <input type="email" name="email" class="input-field" value="<?php echo $data['user']['email']; ?>" required>
                </div>

                <button type="submit" class="w-full bg-[#adceb9] text-[#28332c] py-4 rounded-xl font-bold text-lg hover:shadow-xl transition-all">SIMPAN PERUBAHAN</button>
            </form>
        </div>
    </main>
</body>
</html>
