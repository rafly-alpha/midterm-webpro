<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CustomerOrderController extends Controller
{
    public function startOrder(Request $request)
    {
        try {
            DB::beginTransaction();

            $user = Auth::user();

            $existingOrder = Order::where('user_id', $user->id)
                ->where('status', 'pending')
                ->first();

            if ($existingOrder) {
                DB::commit();
                return response()->json([
                    'success' => true,
                    'order_id' => $existingOrder->id,
                    'message' => 'Continue existing order'
                ]);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => 0,
                'status' => 'pending'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'message' => 'New order created successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Start order error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to start order: ' . $e->getMessage()
            ], 500);
        }
    }

    // Add item to order
    public function addItemToOrder(Request $request)
    {
        try {
            $request->validate([
                'order_id' => 'required|exists:orders,id',
                'menu_id' => 'required|exists:menus,id',
                'quantity' => 'required|integer|min:1'
            ]);

            $user = Auth::user();
            
            
            $order = Order::where('id', $request->order_id)
                        ->where('user_id', $user->id)
                        ->where('status', 'pending')
                        ->firstOrFail();

            $menu = Menu::findOrFail($request->menu_id);

            DB::transaction(function () use ($order, $menu, $request) {
                
                $orderItem = OrderItem::where('order_id', $order->id)
                    ->where('menu_id', $menu->id)
                    ->first();

                if ($orderItem) {
                    $orderItem->quantity += $request->quantity;
                    $orderItem->subtotal = $orderItem->quantity * $menu->price;
                    $orderItem->save();
                } else {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $menu->id,
                        'quantity' => $request->quantity,
                        'subtotal' => $menu->price * $request->quantity
                    ]);
                }

                // Update total price order
                $this->updateOrderTotal($order);
            });

            // Get updated order with items
            $updatedOrder = Order::with('items.menu')->find($order->id); 

            return response()->json([
                'success' => true,
                'message' => 'Item added to order successfully',
                'order' => [
                    'id' => $updatedOrder->id,
                    'total' => $updatedOrder->total_price,
                    'items' => $updatedOrder->items->map(function ($item) { 
                        return [
                            'id' => $item->id,
                            'name' => $item->menu->name,
                            'price' => $item->menu->price,
                            'quantity' => $item->quantity,
                            'subtotal' => $item->subtotal
                        ];
                    })
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get current active order
    public function getCurrentOrder()
    {
        $user = Auth::user();
        
        $order = Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->with('items.menu') 
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'No active order'
            ]);
        }

        return response()->json([
            'success' => true,
            'order' => [
                'id' => $order->id,
                'total' => $order->total_price,
                'items' => $order->items->map(function ($item) { 
                    return [
                        'id' => $item->id,
                        'name' => $item->menu->name,
                        'price' => $item->menu->price,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->subtotal
                    ];
                })
            ]
        ]);
    }

    // Complete order (pay in kasir)
    public function completeOrder(Request $request)
    {
        try {
            $request->validate([
                'order_id' => 'required|exists:orders,id'
            ]);

            $user = Auth::user();
            $order = Order::where('id', $request->order_id)
                        ->where('user_id', $user->id)
                        ->where('status', 'pending')
                        ->with('items.menu') 
                        ->firstOrFail();

            
            if ($order->items->count() === 0) { 
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot complete empty order'
                ], 400);
            }

            // Update status 'processing' 
            $order->status = 'waiting-payment';
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Order completed! Please proceed to cashier for payment.',
                'order' => [
                    'id' => $order->id,
                    'total' => $order->total_price,
                    'status' => $order->status,
                    'items' => $order->items->map(function ($item) { 
                        return [
                            'name' => $item->menu->name,
                            'quantity' => $item->quantity,
                            'price' => $item->menu->price,
                            'subtotal' => $item->subtotal
                        ];
                    })
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // Cancel order
    public function cancelOrder(Request $request)
    {
        try {
            $request->validate([
                'order_id' => 'required|exists:orders,id'
            ]);

            $user = Auth::user();
            $order = Order::where('id', $request->order_id)
                        ->where('user_id', $user->id)
                        ->where('status', 'pending')
                        ->firstOrFail();

            // $order->status = 'cancelled';
            // $order->save();
            OrderItem::where('order_id', $order->id)->delete();
            $order->delete();

            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get orders (processing, completed, cancelled)
    public function getOrders()
    {
        $user = Auth::user();
        
        $orders = Order::where('user_id', $user->id)
            ->whereIn('status', ['processing', 'waiting-payment'])
            ->with('items.menu') 
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'total' => $order->total_price,
                    'status' => $order->status,
                    'created_at' => $order->created_at->format('Y-m-d H:i'),
                    'items' => $order->items->map(function ($item) { 
                        return [
                            'name' => $item->menu->name,
                            'quantity' => $item->quantity,
                            'price' => $item->menu->price,
                            'subtotal' => $item->subtotal
                        ];
                    })
                ];
            });

        return response()->json($orders);
    }

    // Get history (completed orders only)
    public function getHistory()
    {
        $user = Auth::user();
        
        $history = Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with('items.menu')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'total' => $order->total_price,
                    'status' => $order->status,
                    'completed_at' => $order->updated_at->format('Y-m-d H:i'),
                    'items' => $order->items->map(function ($item) {
                        return [
                            'name' => $item->menu->name,
                            'quantity' => $item->quantity,
                            'price' => $item->menu->price,
                            'subtotal' => $item->subtotal
                        ];
                    })
                ];
            });

        return response()->json($history);
    }

    private function updateOrderTotal(Order $order)
    {
        $total = OrderItem::where('order_id', $order->id)->sum('subtotal');
        $order->total_price = $total;
        $order->save();
    }
}