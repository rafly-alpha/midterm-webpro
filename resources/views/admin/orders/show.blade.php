@extends('layouts.admin')

@section('title', 'Order Detail | Royal Dining')
@section('header-title', 'Order Details')
@section('header-subtitle', 'View order information')

@section('content')
<div class="max-w-4xl mx-auto">
  <div class="bg-white border border-yellow-100 rounded-2xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-yellow-600 mb-6 text-center">Order #{{ $order->id }} Details</h1>

    <!-- Order Information -->
    <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-6 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <p class="text-sm text-gray-600 mb-1">Customer</p>
          <p class="font-semibold text-gray-800">{{ $order->user->name }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600 mb-1">Status</p>
          <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium capitalize 
            {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
            {{ $order->status == 'waiting-payment' ? 'bg-blue-100 text-blue-800' : '' }}
            {{ $order->status == 'processing' ? 'bg-purple-100 text-purple-800' : '' }}
            {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
            {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
            {{ $order->status }}
          </span>
        </div>
        <div>
          <p class="text-sm text-gray-600 mb-1">Total Price</p>
          <p class="font-semibold text-yellow-600 text-lg">Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600 mb-1">Date</p>
          <p class="font-semibold text-gray-800">{{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
      </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white border border-yellow-100 rounded-xl p-6">
      <h2 class="text-xl font-semibold text-yellow-600 mb-4">Order Items</h2>
      <div class="overflow-hidden border border-yellow-100 rounded-lg">
        <table class="min-w-full">
          <thead class="bg-yellow-100">
            <tr>
              <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Menu</th>
              <th class="py-3 px-4 text-center text-sm font-semibold text-yellow-600">Quantity</th>
              <th class="py-3 px-4 text-right text-sm font-semibold text-yellow-600">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($order->items as $item)
              <tr class="border-t border-yellow-50 hover:bg-yellow-50 transition-colors">
                <td class="py-3 px-4 text-sm font-medium text-gray-800">{{ $item->menu->name }}</td>
                <td class="py-3 px-4 text-sm text-center text-gray-600">{{ $item->quantity }}</td>
                <td class="py-3 px-4 text-sm text-right font-semibold text-yellow-600">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- Back Button -->
    <div class="text-center mt-8">
      <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-yellow-600 font-semibold flex items-center justify-center">
        <i class="fas fa-arrow-left mr-2"></i> Back to Orders
      </a>
    </div>
  </div>
</div>
@endsection