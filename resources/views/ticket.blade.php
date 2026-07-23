<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - AmikomEventHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-indigo-600 text-white min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full">
        <!-- Success Banner -->
        <div class="text-center mb-8">
            <div
                class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-white">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-black">Pembayaran Berhasil!</h1>
            <p class="text-indigo-100 mt-2">Tiket Anda telah terbit dan siap digunakan.</p>
        </div>

        <!-- Ticket Card -->
        <div class="bg-white text-slate-900 rounded-[2.5rem] overflow-hidden shadow-2xl relative">
            <!-- Ticket Header -->
            <div class="p-8 bg-indigo-50 border-b-4 border-dashed border-indigo-100 text-center relative">
                <p class="text-indigo-600 font-bold uppercase tracking-widest text-xs mb-2">E-Ticket Resmi</p>
                <h2 class="text-2xl font-black leading-tight">{{ $transaction->event->title }}</h2>

                <!-- Ticket Side Cuts -->
                <div class="absolute -left-4 -bottom-4 w-8 h-8 bg-indigo-600 rounded-full"></div>
                <div class="absolute -right-4 -bottom-4 w-8 h-8 bg-indigo-600 rounded-full"></div>
            </div>

            <!-- Ticket Body -->
            <div class="p-8 space-y-8">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase mb-1">Nama Pembeli</p>
                        <p class="font-bold text-lg">{{ $transaction->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase mb-1">Tanggal & Waktu</p>
                        <p class="font-bold text-lg">{{ $transaction->event->date->format('d M, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase mb-1">Order ID</p>
                        <p class="font-bold">{{ $transaction->order_id }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase mb-1">Lokasi</p>
                        <p class="font-bold">{{ $transaction->event->location }}</p>
                    </div>
                </div>

                <div class="bg-slate-100 p-6 rounded-3xl flex flex-col items-center">
                    <p class="text-slate-400 text-xs font-bold uppercase mb-4">Scan QR untuk Check-in</p>
                    <div class="w-48 h-48 bg-white p-2 rounded-xl shadow-inner flex items-center justify-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($transaction->order_id) }}" alt="QR Code" class="w-full h-full">
                    </div>
                    <p class="mt-4 font-mono font-bold text-slate-800">{{ $transaction->order_id }}</p>
                </div>
            </div>

            <!-- ===== RATING & REVIEW ===== -->
            <div class="px-8 pb-4">
                @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-xl font-bold text-sm">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-xl font-bold text-sm">{{ session('error') }}</div>
                @endif

                @if($transaction->review)
                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100">
                        <p class="text-xs font-bold uppercase text-slate-400 mb-2">Ulasan Anda</p>
                        <div class="flex gap-1 mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="text-xl {{ $i <= $transaction->review->rating ? 'text-yellow-400' : 'text-slate-200' }}">★</span>
                            @endfor
                        </div>
                        @if($transaction->review->comment)
                        <p class="text-slate-600 text-sm italic">"{{ $transaction->review->comment }}"</p>
                        @endif
                    </div>
                @elseif($canReview)
                    <div class="bg-indigo-50 rounded-2xl p-6 border border-indigo-100">
                        <p class="font-bold mb-4">Beri Ulasan untuk Acara Ini</p>
                        <form action="{{ route('review.store', $transaction->order_id) }}" method="POST">
                            @csrf
                            <div class="flex gap-2 mb-4 justify-center text-3xl" id="starRating">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer star-label" data-value="{{ $i }}">
                                        <input type="radio" name="rating" value="{{ $i }}" class="hidden" required>
                                        <span class="star-icon text-slate-300">★</span>
                                    </label>
                                @endfor
                            </div>
                            <textarea name="comment" rows="3" placeholder="Bagaimana pengalaman Anda? (opsional)"
                                class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl text-sm focus:border-indigo-600 outline-none mb-4"></textarea>
                            <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition">
                                Kirim Ulasan
                            </button>
                        </form>
                    </div>
                    <script>
                        document.querySelectorAll('#starRating .star-label').forEach(label => {
                            label.addEventListener('click', function() {
                                const value = parseInt(this.dataset.value);
                                document.querySelectorAll('#starRating .star-label').forEach(l => {
                                    const icon = l.querySelector('.star-icon');
                                    icon.classList.toggle('text-yellow-400', parseInt(l.dataset.value) <= value);
                                    icon.classList.toggle('text-slate-300', parseInt(l.dataset.value) > value);
                                });
                            });
                        });
                    </script>
                @else
                    <div class="bg-slate-50 rounded-2xl p-4 text-center text-slate-400 text-sm font-medium">
                        Ulasan dapat diberikan 1 hari setelah acara selesai.
                    </div>
                @endif
            </div>

            <div class="px-8 pb-8">
                <button onclick="window.print()"
                    class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg hover:bg-indigo-700 transition">
                    Cetak / Simpan PDF
                </button>
                <a href="{{ url('/') }}"
                    class="block text-center mt-4 text-slate-500 font-bold hover:text-indigo-600">Kembali ke Beranda</a>
            </div>
        </div>
    </div>

</body>

</html>