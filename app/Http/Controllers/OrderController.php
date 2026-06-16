<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderNotification;
use App\Services\StockService;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::whereNotNull('created_by')->with('user')->latest();

        if ($request->filled('user')) {
            $query->where('created_by', $request->user);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();
        $users = User::has('order')->orderBy('name')->get();
        $staff_orders = Order::where('created_by' , Auth::id())->latest()->get();

        if(auth()->user()->role->name === 'admin'){
            return view('admin.orders.index', compact('orders','users'));
        } else {
            return view('staff.orders.index', compact('staff_orders'));
        }
    }

    public function create(){
        $products= Product::where('is_active' , '=' , 1)->where('stock' , '>' , 0)->latest()->get();
        
        if(auth()->user()->role->name === 'admin'){
            return view('admin.orders.create', compact('products'));
        } else {
            return view('staff.orders.create', compact('products'));
        }
    }

    public function store(Request $request, StockService $stockService)
    {
        DB::transaction(function () use ($request, $stockService)   //If all steps succeed → COMMIT, If anything throws an exception → ROLLBACK
        {
            $order = Order::create([
                'created_by' => auth()->id(),
                'status' => 'pending',
                'total_amount' => 0
            ]);

            $total = 0;

            foreach ($request->products as $item) {
                $product = Product::lockForUpdate()->find($item['id']);

                if ($product->stock < $item['qty']) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Insufficient stock for ' . $product->name . ' , please reorder',
                    ]);
                }

                $subtotal = $product->price * $item['qty'];
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal
                ]);

                // Deduct stock log
                $stockService->adjust( $product, -$item['qty'], 'order');
            }

            $order->update(['total_amount' => $total]);

            $admins = User::whereHas('role', fn($q) => $q->where('slug','admin'))->get();
            Notification::send($admins, new OrderNotification($order));
        });

        if(auth()->user()->role->name === 'admin'){
            return redirect()->route('admin.orders.store')->with('success', 'Order created');
        } else {
            return redirect()->route('staff.orders.store')->with('success', 'Order created');
        }
    }

    public function show(Order $order){
        $order->load([
            // load from Order model relationship function
            'items.product',  // order-items -> product
            'user',            // created_by
        ]);

        if(auth()->user()->role->name === 'admin'){
            return view('admin.orders.show', compact('order'));
        } else {
            return view('staff.orders.show', compact('order'));
        }
    }

    public function complete(Order $order){
        if(auth()->user()->role->name !== 'admin'){
            abort(403, 'Unauthorized');
        }

        DB::transaction(function () use ($order){
            $order->update([
                'status' => 'completed',
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('admin.orders.index')->with('success','Order Completed');
    }

    public function destroy(Order $order, StockService $stockService){
        if(auth()->user()->role->name !== 'admin'){
            abort(403, 'Unauthorized');
        }

        DB::transaction(function () use ($order, $stockService)
        {
            if ($order->status == 'pending') {
                foreach ($order->items as $item) {
                    $product = Product::lockForUpdate()->find($item->product->id);
                    // recover stock log
                    $stockService->adjust( $product, $item->quantity, 'order_cancelled');
                }                
            }

            $order->delete();
        });

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted');
    }
}
