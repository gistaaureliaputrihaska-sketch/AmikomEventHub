<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $order_id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $transaction = Transaction::with('event')->where('order_id', $order_id)->firstOrFail();

        // Pastikan transaksi ini sukses
        if (!in_array(strtolower($transaction->status), ['success', 'settlement'])) {
            return back()->with('error', 'Hanya transaksi yang berhasil yang dapat memberi ulasan.');
        }

        // Pastikan event sudah selesai minimal 1 hari (H+1)
        if (now()->lt($transaction->event->date->addDay())) {
            return back()->with('error', 'Ulasan baru dapat diberikan 1 hari setelah acara selesai.');
        }

        // Pastikan belum pernah review
        if ($transaction->review) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk tiket ini.');
        }

        $transaction->review()->create([
            'event_id' => $transaction->event_id,
            'customer_name' => $transaction->customer_name,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}