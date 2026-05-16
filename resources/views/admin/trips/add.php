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
        .input-field { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; padding: 12px; width: 100%; outline: none; transition: border 0.3s; color: white; }
        .input-field:focus { border-color: #ffb68b; }
        select option { background: #121414; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    <aside class="w-72 bg-[#121414] h-full flex flex-col p-6 z-30 border-right border-white/5">
        <nav class="flex-1">
             <a href="<?= URLROOT ?>/admin/trips" class="text-gray-400 hover:text-white">&larr; Kembali ke Daftar Trip</a>
        </nav>
    </aside>

    <main class="flex-1 overflow-y-auto p-10">
        <div class="max-w-2xl">
            <h2 class="text-3xl font-bold mb-10">Buat Paket Trip Baru</h2>
            
            <form action="<?= URLROOT ?>/admin/store_trip" method="POST" class="glass p-10 rounded-3xl space-y-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Nama Paket Perjalanan</label>
                    <input type="text" name="title" class="input-field" placeholder="Contoh: Ekspedisi Merapi Sunrise" required>
                </div>
                
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Pilih Gunung</label>
                    <select name="mountain_id" class="input-field" required>
                        <option value="">-- Pilih Gunung --</option>
                        <?php foreach($data['mountains'] as $mountain): ?>
                            <option value="<?php echo $mountain->id; ?>"><?php echo $mountain->name; ?> (<?php echo $mountain->location; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="input-field" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="input-field" required>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Harga Paket (IDR)</label>
                        <input type="number" name="price" class="input-field" placeholder="500000" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Kuota Peserta</label>
                        <input type="number" name="quota" class="input-field" placeholder="20" required>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-[#ffb68b] text-[#28332c] py-4 rounded-xl font-bold text-lg hover:shadow-xl transition-all">PUBLIKASIKAN TRIP</button>
            </form>
        </div>
    </main>
</body>
</html>
