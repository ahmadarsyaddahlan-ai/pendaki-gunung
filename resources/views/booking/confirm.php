<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #121414; color: #e2e2e2; }
        h1, h2 { font-family: 'Montserrat', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .btn-primary { background: linear-gradient(135deg, #ffb68b 0%, #ff7f1c 100%); color: #28332c; }
    </style>
</head>
<body class="py-20 px-6">
    <div class="max-w-3xl mx-auto">
        <a href="<?= URLROOT ?>/home/index" class="text-gray-400 hover:text-white mb-8 inline-block">&larr; Kembali ke Beranda</a>
        
        <h1 class="text-4xl font-bold mb-10">Konfirmasi Pemesanan</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <!-- Trip Detail Card -->
            <div class="glass p-8 rounded-3xl">
                <div class="h-48 rounded-2xl bg-gray-800 mb-6 bg-[url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=800')] bg-cover bg-center"></div>
                <h2 class="text-2xl font-bold mb-2"><?php echo $data['trip']->title; ?></h2>
                <p class="text-[#ffb68b] font-semibold mb-6"><?php echo $data['trip']->mountain_name; ?></p>
                
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tanggal</span>
                        <span class="font-medium"><?php echo date('d M Y', strtotime($data['trip']->start_date)); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Lokasi</span>
                        <span class="font-medium"><?php echo $data['trip']->location; ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Durasi</span>
                        <span class="font-medium">3 Hari 2 Malam</span>
                    </div>
                </div>
            </div>
            
            <!-- Summary Card -->
            <div class="glass p-8 rounded-3xl flex flex-col">
                <h3 class="text-lg font-bold mb-6 uppercase tracking-widest text-gray-400">Ringkasan Biaya</h3>
                
                <div class="space-y-4 mb-auto">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Biaya Trip (1 Orang)</span>
                        <span class="font-medium">Rp <?php echo number_format($data['trip']->price); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Admin Fee</span>
                        <span class="font-medium">Rp 25,000</span>
                    </div>
                    <hr class="border-white/10">
                    <div class="flex justify-between text-xl font-bold">
                        <span>Total</span>
                        <span class="text-[#adceb9]">Rp <?php echo number_format($data['trip']->price + 25000); ?></span>
                    </div>
                </div>
                
                <form action="<?= URLROOT ?>/booking/store" method="POST" class="mt-10">
                    <input type="hidden" name="trip_id" value="<?php echo $data['trip']->id; ?>">
                    <input type="hidden" name="total_amount" value="<?php echo $data['trip']->price + 25000; ?>">
                    <button type="submit" class="w-full btn-primary py-4 rounded-2xl font-bold text-lg shadow-xl">Konfirmasi & Bayar</button>
                    <p class="text-center text-[10px] text-gray-500 mt-4 px-6">Dengan mengklik tombol di atas, Anda menyetujui syarat dan ketentuan pendakian.</p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
