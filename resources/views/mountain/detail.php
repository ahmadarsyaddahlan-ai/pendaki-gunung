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
    </style>
</head>
<body class="bg-[#121414]">
    <!-- Hero Detail -->
    <section class="relative h-[60vh] flex items-end pb-12 px-6 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <?php $detail_img = !empty($data['mountain']->image_url) ? $data['mountain']->image_url : URLROOT . '/assets/img/hero.png'; ?>
            <img src="<?php echo $detail_img; ?>" alt="Mountain View" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#121414] to-transparent"></div>
        </div>
        <div class="relative z-10 bottom-0 left-0 w-full max-w-7xl mx-auto">
            <a href="<?= URLROOT ?>/home/index" class="text-[#ffb68b] font-bold mb-4 inline-block">&larr; Kembali</a>
            <h1 class="text-6xl font-bold mb-4"><?php echo $data['mountain']->name; ?></h1>
            <p class="text-xl text-gray-400"><?php echo $data['mountain']->location; ?> • <?php echo $data['mountain']->height_mdpl; ?> MDPL</p>
        </div>
    </section>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-12 py-20 grid grid-cols-1 md:grid-cols-3 gap-16">
        <div class="md:col-span-2">
            <h2 class="text-3xl font-bold mb-8">Deskripsi Gunung</h2>
            <div class="text-gray-400 leading-relaxed space-y-6 text-lg border-b border-white/5 pb-16">
                <?php echo nl2br($data['mountain']->description); ?>
            </div>

            <!-- Review Section -->
            <div class="mt-16">
                <h3 class="text-2xl font-bold mb-10">Ulasan Pendaki</h3>
                <?php flash('review_msg'); ?>
                
                <div class="space-y-8">
                    <?php if(empty($data['reviews'])): ?>
                        <p class="text-gray-500 italic">Belum ada ulasan untuk gunung ini.</p>
                    <?php else: ?>
                        <?php foreach($data['reviews'] as $review): ?>
                        <div class="glass p-6 rounded-3xl">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-[#ffb68b] flex items-center justify-center text-[10px] font-bold text-[#28332c]">
                                        <?php echo strtoupper(substr($review->user_name, 0, 2)); ?>
                                    </div>
                                    <span class="font-bold"><?php echo $review->user_name; ?></span>
                                </div>
                                <div class="flex text-[#ffb68b]">
                                    <?php for($i=0; $i<$review->rating; $i++) echo '★'; ?>
                                </div>
                            </div>
                            <p class="text-gray-400"><?php echo $review->comment; ?></p>
                            <p class="text-[10px] text-gray-600 mt-4 uppercase font-bold tracking-widest"><?php echo date('d M Y', strtotime($review->created_at)); ?></p>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div class="glass p-8 rounded-3xl">
                <h3 class="text-xl font-bold mb-6">Informasi Cepat</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center border-b border-white/5 pb-4">
                        <span class="text-gray-500">Tingkat Kesulitan</span>
                        <span class="font-bold text-[#ffb68b] uppercase"><?php echo $data['mountain']->difficulty_level; ?></span>
                    </div>
                    <div class="flex justify-between items-center border-b border-white/5 pb-4">
                        <span class="text-gray-500">Estimasi Pendakian</span>
                        <span class="font-bold">3 - 4 Hari</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-white/5 pb-4">
                        <span class="text-gray-500">Izin Simaksi</span>
                        <span class="font-bold">Diperlukan</span>
                    </div>
                </div>
                <a href="<?= URLROOT ?>/home/index?search=<?php echo urlencode($data['mountain']->name); ?>#trips" class="block w-full bg-[#ffb68b] text-[#28332c] py-4 rounded-xl font-bold mt-8 text-center">Cek Trip Tersedia</a>
            </div>
        </div>
    </main>
</body>
</html>
