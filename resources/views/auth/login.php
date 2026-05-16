<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #121414;
            color: #e2e2e2;
        }
        h1 { font-family: 'Montserrat', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #ffb68b 0%, #ff7f1c 100%);
            color: #28332c;
        }
    </style>
</head>
<body class="h-screen flex items-center justify-center p-6 bg-[url('<?= URLROOT ?>/assets/img/hero.png')] bg-cover bg-center">
    <div class="absolute inset-0 bg-[#121414]/80 backdrop-blur-sm"></div>
    
    <div class="relative z-10 w-full max-w-[360px] glass p-8 rounded-[2rem]">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold mb-1 tracking-tight">Selamat Datang</h1>
            <p class="text-xs text-gray-400">Masuk untuk melanjutkan petualangan</p>
        </div>

        <div class="mb-6 space-y-2">
            <?php flash('login_error'); ?>
            <?php flash('register_success'); ?>
        </div>
        
        <form action="<?= URLROOT ?>/auth/login" method="POST" class="space-y-5">
            <div>
                <label class="block text-[10px] font-bold text-gray-500 mb-1.5 uppercase tracking-[0.2em]">Email</label>
                <input type="email" name="email" class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#ffb68b] transition-all" placeholder="email@contoh.com" required>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-500 mb-1.5 uppercase tracking-[0.2em]">Password</label>
                <input type="password" name="password" class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#ffb68b] transition-all" placeholder="••••••••" required>
            </div>
            <div class="flex justify-between items-center text-[11px]">
                <label class="flex items-center cursor-pointer group">
                    <input type="checkbox" class="w-3.5 h-3.5 rounded border-white/10 bg-white/5 text-[#ffb68b] focus:ring-0">
                    <span class="ml-2 text-gray-500 group-hover:text-gray-300 transition-colors">Ingat saya</span>
                </label>
                <a href="#" class="text-[#ffb68b] hover:opacity-80">Lupa password?</a>
            </div>
            <button type="submit" class="w-full btn-primary py-3.5 rounded-2xl font-bold text-sm shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all uppercase tracking-widest">MASUK</button>
        </form>
        
        <p class="text-center mt-8 text-[11px] text-gray-500">
            Belum punya akun? <a href="<?= URLROOT ?>/auth/register" class="text-[#ffb68b] font-bold hover:underline">Daftar sekarang</a>
        </p>
    </div>
</body>
</html>
