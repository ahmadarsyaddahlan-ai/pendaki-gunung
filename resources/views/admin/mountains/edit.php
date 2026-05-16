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
        h1, h2 { font-family: 'Montserrat', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .input-field { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; padding: 12px; width: 100%; outline: none; transition: border 0.3s; }
        .input-field:focus { border-color: #ffb68b; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    <!-- Reusing Sidebar Layout -->
    <aside class="w-72 bg-[#121414] h-full flex flex-col p-6 z-30 border-right border-white/5">
        <div class="flex items-center space-x-3 mb-12">
            <div class="w-8 h-8 bg-[#ffb68b] rounded flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#28332c]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m10 4a2 2 0 100-4m0 4a2 2 0 110-4m-4 1v8m-6-5h8" />
                </svg>
            </div>
            <span class="text-lg font-bold tracking-tight">PGN <span class="text-[#ffb68b]">ADMIN</span></span>
        </div>
        <nav class="flex-1">
             <a href="<?= URLROOT ?>/admin/mountains" class="text-gray-400 hover:text-white">&larr; Kembali ke Daftar</a>
        </nav>
    </aside>

    <main class="flex-1 overflow-y-auto p-10">
        <div class="max-w-2xl">
            <h2 class="text-3xl font-bold mb-10">Edit Gunung</h2>
            
            <form action="<?= URLROOT ?>/admin/update_mountain/<?php echo $data['mountain']->id; ?>" method="POST" enctype="multipart/form-data" class="glass p-10 rounded-3xl space-y-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Nama Gunung</label>
                        <input type="text" name="name" class="input-field" value="<?php echo htmlspecialchars($data['mountain']->name); ?>" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Upload Gambar Gunung (Opsional)</label>
                        <input type="file" name="image_file" accept="image/*" class="input-field text-gray-400">
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Lokasi (Provinsi/Wilayah)</label>
                        <input type="text" name="location" class="input-field" value="<?php echo htmlspecialchars($data['mountain']->location); ?>" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Ketinggian (MDPL)</label>
                        <input type="number" name="height" class="input-field" value="<?php echo htmlspecialchars($data['mountain']->height_mdpl); ?>" required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Tingkat Kesulitan</label>
                    <select name="difficulty" class="input-field text-gray-400">
                        <option value="easy" <?php echo strtolower($data['mountain']->difficulty_level) == 'easy' ? 'selected' : ''; ?>>Easy (Mudah)</option>
                        <option value="medium" <?php echo strtolower($data['mountain']->difficulty_level) == 'medium' ? 'selected' : ''; ?>>Medium (Sedang)</option>
                        <option value="hard" <?php echo strtolower($data['mountain']->difficulty_level) == 'hard' ? 'selected' : ''; ?>>Hard (Sulit)</option>
                        <option value="extreme" <?php echo strtolower($data['mountain']->difficulty_level) == 'extreme' ? 'selected' : ''; ?>>Extreme (Ekstrem)</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Deskripsi Singkat</label>
                    <textarea name="description" class="input-field h-32" required><?php echo htmlspecialchars($data['mountain']->description); ?></textarea>
                </div>
                
                <button type="submit" class="w-full bg-[#ffb68b] text-[#28332c] py-4 rounded-xl font-bold text-lg hover:shadow-xl transition-all">SIMPAN PERUBAHAN</button>
            </form>
        </div>
    </main>
</body>
</html>
