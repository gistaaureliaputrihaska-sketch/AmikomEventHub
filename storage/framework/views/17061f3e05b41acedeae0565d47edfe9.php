
 <?php $__env->startSection('title', 'Laporan Transaksi - Admin'); ?>
 <?php $__env->startSection('page_title', 'Laporan Transaksi'); ?>
 <?php $__env->startSection('page_subtitle', 'Pantau arus kas dan penjualan tiket Anda.'); ?>

 <?php $__env->startSection('content'); ?>
 <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
     <div class="overflow-x-auto">
         <table class="w-full text-left border-collapse">
             <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                 <tr>
                     <th class="px-8 py-4">Order ID</th>
                     <th class="px-8 py-4">Detail Pembeli</th>
                     <th class="px-8 py-4">Event</th>
                     <th class="px-8 py-4">Tgl Transaksi</th>
                     <th class="px-8 py-4">Status</th>
                     <th class="px-8 py-4 text-right">Total Tagihan</th>
                 </tr>
             </thead>
             <tbody class="divide-y border-t">
                 <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                 <tr class="hover:bg-slate-50/50 transition <?php echo e($trx->status == 'pending' ? 'text-slate-400' : ''); ?>">
                     <td class="px-8 py-6">
                         <span class="font-mono font-bold px-3 py-1 rounded-lg text-sm <?php echo e($trx->status == 'pending' ? 'bg-slate-100' : 'text-indigo-600 bg-indigo-50'); ?>">
                             <?php echo e($trx->order_id); ?>

                         </span>
                     </td>
                     <td class="px-8 py-6">
                         <p class="font-bold text-slate-800"><?php echo e($trx->customer_name); ?></p>
                         <p class="text-xs text-slate-500"><?php echo e($trx->customer_email); ?><br><?php echo e($trx->customer_phone); ?></p>
                     </td>
                     <td class="px-8 py-6">
                         <p class="font-medium text-slate-700"><?php echo e($trx->event->title ?? '-'); ?></p>
                         </td>
                     <td class="px-8 py-6 text-sm text-slate-500">
                         <?php echo e($trx->created_at->format('d M Y, H:i')); ?>

                     </td>
                     <td class="px-8 py-6">
                         <?php if($trx->status === 'settlement' || $trx->status === 'success'): ?>
                             <span class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-bold uppercase ring-1 ring-green-200">Success</span>
                         <?php elseif($trx->status === 'pending'): ?>
                             <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-lg text-xs font-bold uppercase ring-1 ring-orange-200">Pending</span>
                         <?php else: ?>
                             <span class="px-3 py-1 bg-rose-100 text-rose-700 rounded-lg text-xs font-bold uppercase ring-1 ring-rose-200"><?php echo e($trx->status); ?></span>
                         <?php endif; ?>
                     </td>
                     <td class="px-8 py-6 text-right font-black <?php echo e($trx->status == 'pending' ? '' : 'text-slate-900'); ?>">
                         Rp <?php echo e(number_format($trx->total_price, 0, ',', '.')); ?>

                     </td>
                 </tr>
                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                 <tr>
                     <td colspan="6" class="px-8 py-10 text-center text-slate-500">Belum ada transaksi</td>
                     </tr>
                 <?php endif; ?>
             </tbody>
         </table>
     </div>

     <div class="px-8 py-6 bg-slate-50/50 border-t items-center">
         <?php echo e($transactions->links()); ?>

     </div>
 </div>
 <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\laragon\www\laravel-app-3426\resources\views/admin/transactions/index.blade.php ENDPATH**/ ?>