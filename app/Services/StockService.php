<?php

namespace App\Services;

use App\Models\User;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Notification;
use App\Notifications\LowStockNotification;


class StockService
{
    public function adjust(Product $product, int $change, string $type)
    {
        $before = $product->stock;
        $after  = $before + $change;

        if ($after < 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Stock cannot be negative.'
            ]);
        }

        $product->update(['stock' => $after]);

        StockHistory::create([
            'product_id'   => $product->id,
            'change'       => $change,
            'before_change' => $before,
            'after_change'  => $after,
            'type'         => $type,
            'user_id'      => Auth::id()
        ]);

        if($product->stock <= 5)
        {
            $admins = User::whereHas('role', fn($q) => $q->where('slug','admin'))->get();

            Notification::send($admins, new LowStockNotification($product));
        }
    }
}