<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;

class EventController extends Controller
{
    function show(\App\Models\Event $event){
        $categories = \App\Models\Category::all();
        return view('event-detail', compact('categories', 'event'));
    }

    function checkout(){
        return view('checkout');
    }

    function ticket($order_id){
    $transaction = \App\Models\Transaction::with(['event', 'review'])->where('order_id', $order_id)->firstOrFail();

    $canReview = false;
    if (in_array(strtolower($transaction->status), ['success', 'settlement']) && !$transaction->review) {
        if (now()->gte($transaction->event->date->copy()->addDay())) {
            $canReview = true;
        }
    }

    return view('ticket', compact('transaction', 'canReview'));
}

    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $events = Event::where('category_id', $category->id)->get();

        return view('katalog', compact('events', 'category'));
    }


    public function filterByCategory(Request $request)
    {
        $query = Event::query();

        if ($request->has('category') && $request->category != '') {
            $category = Category::where('slug', $request->category)->first();

            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        $events = $query->latest()->get();

        return response()->json($events);
    }
}