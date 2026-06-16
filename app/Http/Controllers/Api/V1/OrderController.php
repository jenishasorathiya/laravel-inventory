<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderNotification;
use App\Services\StockService;
use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\Product;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('created_by' , Auth::id())->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }


    public function store(Request $request, StockService $stockService)
    {
        try
        {
            $request->validate([
                'products' => 'required|array|min:1',
                'products.*.id' => 'required|exists:products,id',
                'products.*.qty' => 'required|integer|min:1',
            ]);

            $order = DB::transaction(function () use ($request, $stockService) {

                $order = Order::create([
                    'created_by' => auth()->id(),
                    'status' => 'pending',
                    'total_amount' => 0
                ]);

                $total = 0;

                foreach ($request->products as $item) {

                    $product = Product::find($item['id']);

                    if (!$product) {
                        throw new \Exception("Product not found");
                    }

                    if ($product->stock < $item['qty']) {
                        throw new \Exception("Insufficient stock for {$product->name}");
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
                
                return $order;
            });

            return response()->json([
                'success' => true,
                'message' => 'Order Created Successfully',  
                'data' => $order
            ], 201);
        }
        catch(\Throwable $e){
            return response()->json([
                'Error' => $e->getMessage(),
                'Line' => $e->getLine(),  
                'File' => $e->getFile()
            ], 500);
        }        
    }


    public function show(string $id)
    {
        $order = Order::where('created_by' , Auth::id())->find($id);

        if(!$order){
            return response()->json([
                'success' => false,
                'meassage' => 'Order not found or Order is not created by you'
            ]);
        }

        $order->load([
            // load from Order model relationship function
            'items.product',  // order-items -> product
            'user',            // created_by
        ]);

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }
}
