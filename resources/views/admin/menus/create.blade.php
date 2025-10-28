@extends('layouts.admin')

@section('title', 'Add Menu | Royal Dining')
@section('header-title', 'Add New Menu')
@section('header-subtitle', 'Create a new menu item')

@section('content')
<div class="max-w-3xl mx-auto">
  <div class="bg-white border border-yellow-100 rounded-2xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-yellow-600 mb-6 text-center">Add New Menu</h1>

    <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Name</label>
        <input type="text" name="name" value="{{ old('name') }}" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition-colors" 
               required
               placeholder="Enter menu name">
        @error('name')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Price</label>
        <input type="number" name="price" value="{{ old('price') }}" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition-colors" 
               required
               placeholder="Enter price">
        @error('price')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Description</label>
        <textarea name="description" rows="3" 
                  class="w-full border border-yellow-200 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition-colors"
                  placeholder="Enter menu description">{{ old('description') }}</textarea>
        @error('description')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Category</label>
        <select name="category_id" 
                class="w-full border border-yellow-200 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition-colors" 
                required>
          <option value="">-- Choose Category --</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
              {{ $cat->name }}
            </option>
          @endforeach
        </select>
        @error('category_id')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Image</label>
        <input type="file" name="image" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition-colors">
        @error('image')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="pt-4 flex justify-between items-center">
        <a href="{{ route('menus.index') }}" class="text-gray-600 hover:text-yellow-600 font-semibold flex items-center">
          <i class="fas fa-arrow-left mr-2"></i> Back to Menus
        </a>
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg font-semibold shadow transition-colors flex items-center">
          <i class="fas fa-plus mr-2"></i> Create Menu
        </button>
      </div>
    </form>
  </div>
</div>
@endsection