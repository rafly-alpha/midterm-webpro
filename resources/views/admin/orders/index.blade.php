@extends('layouts.admin')

@section('title', 'Orders | Admin - Royal Dining')
@section('header-title', 'Manage Orders')
@section('header-subtitle', 'View and manage customer orders')

@section('content')
<div class="max-w-6xl mx-auto">
  @if (session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-6">
      {{ session('success') }}
    </div>
  @endif

  <div class="bg-white border border-yellow-100 rounded-xl shadow overflow-hidden">
    <table class="min-w-full">
      <thead class="bg-yellow-100">
        <tr>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">#</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Customer</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Total Price</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Status</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Date</th>
          <th class="py-3 px-4 text-center text-sm font-semibold text-yellow-600">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($orders as $order)
          <tr class="border-t border-yellow-50 hover:bg-yellow-50 transition-colors">
            <td class="py-3 px-4 text-sm text-gray-600">{{ $order->id }}</td>
            <td class="py-3 px-4 text-sm font-semibold text-gray-800">{{ $order->user->name }}</td>
            <td class="py-3 px-4 text-sm font-semibold text-yellow-600">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
            <td class="py-3 px-4 text-sm">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize 
                {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $order->status == 'waiting-payment' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $order->status == 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
                {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                {{ $order->status }}
              </span>
            </td>
            <td class="py-3 px-4 text-sm text-gray-600">{{ $order->created_at->format('d M Y') }}</td>
            <td class="py-3 px-4 text-sm text-center">
              <div class="flex justify-center space-x-3">
                <a href="{{ route('orders.show', $order->id) }}" class="text-yellow-600 hover:text-yellow-800 font-medium">
                  <i class="fas fa-eye mr-1"></i>View
                </a>
                <a href="{{ route('orders.edit', $order->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                  <i class="fas fa-edit mr-1"></i>Edit
                </a>
                <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" onclick="return confirm('Are you sure you want to delete this order?')" class="text-red-600 hover:text-red-800 font-medium">
                    <i class="fas fa-trash mr-1"></i>Delete
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @if($orders->isEmpty())
    <div class="bg-white border border-yellow-100 rounded-xl shadow p-8 text-center">
      <i class="fas fa-receipt text-4xl text-yellow-300 mb-4"></i>
      <h3 class="text-lg font-semibold text-gray-600 mb-2">No orders found</h3>
      <p class="text-gray-500">Customer orders will appear here</p>
    </div>
  @endif

  @if($orders->hasPages())
    <div class="mt-6">
      {{ $orders->links() }}
    </div>
  @endif
</div>
@endsection