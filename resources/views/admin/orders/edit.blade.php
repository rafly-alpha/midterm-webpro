@extends('layouts.admin')

@section('title', 'Edit Order | Royal Dining')
@section('header-title', 'Edit Order')
@section('header-subtitle', 'Update order status')

@section('content')
<div class="max-w-lg mx-auto">
  <div class="bg-white border border-yellow-100 rounded-2xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-yellow-600 mb-6 text-center">Edit Order #{{ $order->id }}</h1>

    <form action="{{ route('orders.update', $order->id) }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      <div>
        <label class="block text-sm font-semibold mb-2 text-gray-700">Status</label>
        <select name="status" 
                class="w-full border border-yellow-200 rounded-lg px-3 py-2 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500 outline-none transition-colors">
          <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="waiting-payment" {{ $order->status == 'waiting-payment' ? 'selected' : '' }}>Waiting Payment</option>
          <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
          <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
          <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        @error('status')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="pt-4 flex justify-between items-center">
        <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-yellow-600 font-semibold flex items-center">
          <i class="fas fa-arrow-left mr-2"></i> Back to Orders
        </a>
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg font-semibold shadow transition-colors flex items-center">
          <i class="fas fa-save mr-2"></i> Update Order
        </button>
      </div>
    </form>
  </div>
</div>
@endsection