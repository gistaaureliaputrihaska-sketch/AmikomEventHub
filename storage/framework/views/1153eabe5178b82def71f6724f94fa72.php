<?php $__env->startSection('title', 'Checkout - ' . $event->title); ?>
<?php $__env->startSection('content'); ?>
<main class="max-w-3xl mx-auto px-6 py-20">
    <div class="mb-12">
    <a href="<?php echo e(route('events.show', $event->id)); ?>" class="text-indigo-600 font-bold flex items-center gap-2 mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Event
        </a>
        <h1 class="text-4xl font-extrabold">Checkout</h1>
        <p class="text-slate-500 mt-2">Lengkapi data Anda untuk mendapatkan tiket.</p>
    </div>

    <?php if(session('error')): ?>
    <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl font-bold">
        <?php echo e(session('error')); ?>

    </div>
    <?php endif; ?>

    <?php if(session('success')): ?>
    <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl font-bold">
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 gap-8">
        <!-- Summary Card -->
        <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
            <h3 class="text-xl font-bold mb-6 border-b pb-4">Pesanan Anda</h3>
            <div class="flex gap-6 items-start">
                <img src="<?php echo e(($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                 ? asset('storage/' . $event->poster_path)
                 : 'https://placehold.co/200x200'); ?>"
                    alt="Event" class="w-24 h-24 rounded-2xl object-cover">
                <div>
                    <h4 class="font-extrabold text-lg"><?php echo e($event->title); ?></h4>
                    <p class="text-slate-500"><?php echo e($event->date->format('d M Y')); ?> • <?php echo e($event->location); ?></p>
                    <p class="text-indigo-600 font-bold mt-2">1 x Rp <?php echo e(number_format($event->price, 0, ',', '.')); ?></p>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t space-y-3">
                <div class="flex justify-between text-slate-500">
                    <span>Harga Tiket</span>
                    <span>Rp <?php echo e(number_format($event->price, 0, ',', '.')); ?></span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Biaya Layanan</span>
                    <span>Rp 5.000</span>
                </div>
                <div class="flex justify-between text-2xl font-black mt-4 pt-4 border-t">
                    <span>Total Bayar</span>
                    <span class="text-indigo-600">Rp <?php echo e(number_format($event->price + 5000, 0, ',', '.')); ?></span>
                </div>
                </div>
        </div>

        <?php if(auth()->guard()->guest()): ?>
        <!-- Tombol Login Google (SSO) -->
        <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
            <h3 class="text-xl font-bold mb-2">Pesan Lebih Cepat</h3>
            <p class="text-slate-500 mb-6">Login sekali klik, data kamu otomatis terisi.</p>
            <a href="<?php echo e(route('google.login', ['redirect' => url()->current()])); ?>"
                class="w-full flex items-center justify-center gap-3 py-4 border-2 border-slate-200 rounded-2xl font-bold text-slate-700 hover:border-indigo-600 hover:text-indigo-600 transition">
                <svg class="w-5 h-5" viewBox="0 0 48 48">
                    <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.9 32.6 29.4 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.1 8 3l6-6C34.6 5.1 29.6 3 24 3 12.4 3 3 12.4 3 24s9.4 21 21 21 21-9.4 21-21c0-1.2-.1-2.4-.4-3.5z"/>
                    <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.6 15.9 18.9 13 24 13c3.1 0 5.8 1.1 8 3l6-6C34.6 6.1 29.6 4 24 4c-7.8 0-14.5 4.4-18 10.7z"/>
                    <path fill="#4CAF50" d="M24 44c5.4 0 10.3-2 14-5.3l-6.5-5.4C29.6 35.1 27 36 24 36c-5.4 0-9.9-3.4-11.4-8.1l-6.6 5C9.5 39.5 16.2 44 24 44z"/>
                    <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-1.3 3.7-4.8 6.5-8.8 7.3l6.5 5.4C36.8 38.5 40 32.2 40 24c0-1.2-.1-2.4-.4-3.5z"/>
                </svg>
                Continue with Google
            </a>
        </div>
        <div class="relative flex items-center">
            <div class="flex-grow border-t border-slate-200"></div>
            <span class="mx-4 text-slate-400 text-sm font-bold">ATAU ISI MANUAL</span>
            <div class="flex-grow border-t border-slate-200"></div>
        </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
            <h3 class="text-xl font-bold mb-6 italic text-indigo-600 underline underline-offset-8">📦 Data Pemesan</h3>
            <form action="<?php echo e(route('checkout.store', $event->id)); ?>" method="POST" class="space-y-6">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama
                        Lengkap</label>
                    <input type="text" name="customer_name" placeholder="Masukkan nama sesuai identitas"
                        class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium"
                        required value="<?php echo e(old('customer_name', auth()->user()->name ?? '')); ?>">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Email
                            Aktif</label>
                            <input type="email" name="customer_email" placeholder="contoh@gmail.com"
                            class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium"
                            required value="<?php echo e(old('customer_email', auth()->user()->email ?? '')); ?>">
                        <p class="text-[10px] text-slate-400 mt-2 font-bold uppercase tracking-tighter">*E-Ticket
                            akan dikirim ke email ini</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">No.
                            WhatsApp</label>
                        <input type="tel" name="customer_phone" placeholder="08xxxxxxx"
                            class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium"
                            required value="<?php echo e(old('customer_phone')); ?>">
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-5 bg-indigo-600 text-white rounded-2xl font-black text-xl shadow-xl shadow-indigo-200 hover:bg-indigo-700 active:scale-95 transition-all">
                    Lanjut Pembayaran
                    </button>
                <p class="text-center text-xs text-slate-400">Dengan menekan tombol di atas, Anda menyetujui Syarat
                    & Ketentuan kami.</p>
            </form>
        </div>

    </div>
</main>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\laragon\www\laravel-app-3426\resources\views/checkout/create.blade.php ENDPATH**/ ?>