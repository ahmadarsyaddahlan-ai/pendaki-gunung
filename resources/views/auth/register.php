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
        h1 { font-family: 'Montserrat', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .btn-primary { background: linear-gradient(135deg, #ffb68b 0%, #ff7f1c 100%); color: #28332c; }
    </style>
</head>
<body class="h-screen flex items-center justify-center p-6 bg-[url('<?= URLROOT ?>/assets/img/hero.png')] bg-cover bg-center">
    <div class="absolute inset-0 bg-[#121414]/80 backdrop-blur-sm"></div>
    
    <div class="relative z-10 w-full max-w-md glass p-10 rounded-3xl">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold mb-2">Daftar Akun</h1>
            <p class="text-gray-400">Bergabunglah dengan komunitas pendaki terbesar</p>
        </div>
        
        <div class="mb-6">
            <?php flash('register_error'); ?>
        </div>
        
        <form action="<?= URLROOT ?>/auth/register" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1 uppercase tracking-widest">Nama Lengkap</label>
                <input type="text" name="name" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:border-[#ffb68b] transition-colors" placeholder="Nama Anda" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1 uppercase tracking-widest">Email</label>
                <input type="email" name="email" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:border-[#ffb68b] transition-colors" placeholder="email@contoh.com" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1 uppercase tracking-widest">Password</label>
                <input type="password" name="password" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:border-[#ffb68b] transition-colors" placeholder="••••••••" required>
            </div>
            <button type="submit" class="w-full btn-primary py-4 rounded-2xl font-bold text-lg shadow-lg mt-4">DAFTAR</button>
        </form>
        
        <p class="text-center mt-8 text-gray-500">
            Sudah punya akun? <a href="<?= URLROOT ?>/auth/login" class="text-[#ffb68b] font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>
</body>
</html>
