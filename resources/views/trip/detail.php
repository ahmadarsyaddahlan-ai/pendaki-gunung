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
        h1, h2, h3 { font-family: 'Montserrat', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .btn-primary { background: linear-gradient(135deg, #ffb68b 0%, #ff7f1c 100%); color: #28332c; }
    </style>
</head>
<body class="bg-[#121414] py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <a href="<?= URLROOT ?>/home/index" class="text-gray-400 hover:text-white mb-8 inline-block">&larr; Kembali ke Beranda</a>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Left Side: Image and Title -->
            <div class="lg:col-span-2">
                <div class="h-96 rounded-3xl overflow-hidden mb-10 shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=1200" class="w-full h-full object-cover">
                </div>
                <h1 class="text-5xl font-bold mb-4"><?php echo $data['trip']->title; ?></h1>
                <p class="text-2xl text-[#ffb68b] font-semibold mb-10"><?php echo $data['trip']->mountain_name; ?></p>
                
                <div class="space-y-8">
                    <div>
                        <h3 class="text-xl font-bold mb-4">Tentang Perjalanan</h3>
                        <p class="text-gray-400 leading-relaxed text-lg">Bergabunglah dalam ekspedisi tak terlupakan menuju puncak <?php echo $data['trip']->mountain_name; ?>. Perjalanan ini dirancang untuk memberikan pengalaman mendaki yang aman dan berkesan, lengkap dengan pemandu profesional dan logistik yang terjamin.</p>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div class="glass p-4 rounded-2xl text-center">
                            <span class="block text-xs text-gray-500 uppercase font-bold mb-1">Durasi</span>
                            <span class="font-bold">4 Hari</span>
                        </div>
                        <div class="glass p-4 rounded-2xl text-center">
                            <span class="block text-xs text-gray-500 uppercase font-bold mb-1">Kuota</span>
                            <span class="font-bold"><?php echo $data['trip']->quota; ?> Orang</span>
                        </div>
                        <div class="glass p-4 rounded-2xl text-center">
                            <span class="block text-xs text-gray-500 uppercase font-bold mb-1">Tersedia</span>
                            <span class="font-bold text-[#adceb9]"><?php echo $data['trip']->remaining_quota; ?> Slot</span>
                        </div>
                        <div class="glass p-4 rounded-2xl text-center">
                            <span class="block text-xs text-gray-500 uppercase font-bold mb-1">Start</span>
                            <span class="font-bold"><?php echo date('d M', strtotime($data['trip']->start_date)); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side: Sticky Booking Card -->
            <div class="lg:col-span-1">
                <div class="glass p-8 rounded-3xl sticky top-10 border border-[#ffb68b]/20">
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Harga Paket</p>
                    <h3 class="text-4xl font-bold text-[#adceb9] mb-8">Rp <?php echo number_format($data['trip']->price); ?> <span class="text-sm text-gray-500 font-normal">/orang</span></h3>
                    
                    <div class="space-y-4 mb-10">
                        <div class="flex items-center space-x-3 text-sm text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Tenda & Alat Masak</span>
                        </div>
                        <div class="flex items-center space-x-3 text-sm text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Pemandu Profesional</span>
                        </div>
                        <div class="flex items-center space-x-3 text-sm text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Makan & Logistik</span>
                        </div>
                    </div>
                    
                    <a href="<?= URLROOT ?>/booking/create/<?php echo $data['trip']->id; ?>" class="block w-full btn-primary text-center py-4 rounded-2xl font-bold text-lg shadow-xl hover:scale-105 transition-transform">BOOKING SEKARANG</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
