<?php

declare(strict_types=1);

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function history(Request $request): Response
    {
        $user = Auth::user();

        $query = Order::query()
            ->where('user_id', $user->id)
            ->with(['items.product'])
            ->orderBy('created_at', 'desc');

        $orders = $query->paginate(10);

        return Inertia::render('History', [
            'orders' => $orders->items(),
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
            ]
        ]);
    }

    public function detail(Order $order): Response
    {
        $order->load('items.product');

        return Inertia::render('HistoryOrder', [
            'order' => $order,
        ]);
    }

}
