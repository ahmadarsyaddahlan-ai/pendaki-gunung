<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; color: #1f2937; }
        .ticket-card { background: white; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); overflow: hidden; max-width: 800px; margin: 40px auto; }
        .ticket-header { background: #121414; padding: 40px; color: white; }
        h1 { font-family: 'Montserrat', sans-serif; }
        .barcode-sim { height: 60px; background: repeating-linear-gradient(90deg, #000, #000 2px, transparent 2px, transparent 6px); }
        @media print {
            body { background: white; padding: 0; }
            .ticket-card { margin: 0; box-shadow: none; border: 1px solid #eee; }
            .no-print { display: none; }
        }
    </style>
</head>
<body class="p-4">
    <div class="no-print max-w-[800px] mx-auto mb-6 flex justify-between items-center">
        <a href="<?= URLROOT ?>/user/index" class="text-sm font-semibold text-gray-500 hover:text-black">&larr; Kembali ke Dashboard</a>
        <button onclick="window.print()" class="bg-[#ffb68b] text-[#28332c] px-6 py-2 rounded-xl font-bold shadow-lg hover:scale-105 transition-all">Cetak Sekarang</button>
    </div>

    <div class="ticket-card">
        <div class="ticket-header flex justify-between items-center">
            <div>
                <p class="text-[10px] font-bold text-[#ffb68b] uppercase tracking-[3px] mb-2">Izin Pendakian Resmi</p>
                <h1 class="text-2xl font-bold uppercase tracking-tighter">PENDAKI <span class="text-[#ffb68b]">NUSANTARA</span></h1>
            </div>
            <div class="text-right">
                <p class="text-[10px] text-gray-500 uppercase font-bold">Kode Booking</p>
                <p class="text-xl font-bold text-[#ffb68b]"><?php echo $data['booking']->booking_code; ?></p>
            </div>
        </div>

        <div class="p-10">
            <div class="grid grid-cols-2 gap-12 mb-12">
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Nama Pendaki</label>
                    <p class="text-lg font-bold"><?php echo $data['booking']->user_name; ?></p>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Gunung Tujuan</label>
                    <p class="text-lg font-bold text-[#28332c]"><?php echo $data['booking']->trip_title; ?></p>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Tanggal Keberangkatan</label>
                    <p class="text-base font-semibold"><?php echo date('d F Y', strtotime($data['booking']->start_date)); ?></p>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Status Pembayaran</label>
                    <div class="flex items-center space-x-2 text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-bold uppercase tracking-wider">Terverifikasi (LUNAS)</span>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 mb-10">
                <h3 class="text-xs font-bold uppercase mb-4 text-gray-400 tracking-widest">Informasi Penting</h3>
                <ul class="text-xs text-gray-600 space-y-2">
                    <li class="flex items-start">
                        <span class="mr-2">•</span>
                        Harap bawa KTP/ID asli saat melakukan registrasi ulang di basecamp.
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">•</span>
                        Wajib membawa perlengkapan standar pendakian yang telah ditentukan.
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">•</span>
                        Tiket ini berlaku untuk 1 (satu) orang sesuai nama yang tertera.
                    </li>
                </ul>
            </div>

            <div class="flex items-end justify-between">
                <div class="w-1/2">
                    <div class="barcode-sim mb-2"></div>
                    <p class="text-[10px] text-gray-400 font-mono tracking-widest"><?php echo md5($data['booking']->booking_code); ?></p>
                </div>
                <div class="text-right">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?php echo $data['booking']->booking_code; ?>" class="w-20 h-20 opacity-80" alt="QR Code">
                </div>
            </div>
        </div>

        <div class="bg-gray-50 p-6 text-center border-t border-dashed border-gray-200">
            <p class="text-[9px] text-gray-400 uppercase tracking-widest">Diterbitkan secara elektronik oleh Pendaki Gunung Nusantara. Simpan tiket ini sebagai bukti sah.</p>
        </div>
    </div>
</body>
</html>
