@extends('layouts.admin')

@section('title', 'Edit Menu | Royal Dining')
@section('header-title', 'Edit Menu')
@section('header-subtitle', 'Update menu details')

@section('content')
<div class="max-w-3xl mx-auto">
  <div class="bg-white border border-yellow-100 rounded-2xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-yellow-600 mb-6 text-center">Edit Menu</h1>

    <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf
      @method('PUT')

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Name</label>
        <input type="text" name="name" value="{{ old('name', $menu->name) }}" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500 outline-none transition-colors" 
               required>
        @error('name')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Price</label>
        <input type="number" name="price" value="{{ old('price', $menu->price) }}" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500 outline-none transition-colors" 
               required>
        @error('price')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Description</label>
        <textarea name="description" rows="3" 
                  class="w-full border border-yellow-200 rounded-lg p-2 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500 outline-none transition-colors">{{ old('description', $menu->description) }}</textarea>
        @error('description')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Category</label>
        <select name="category_id" 
                class="w-full border border-yellow-200 rounded-lg p-2 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500 outline-none transition-colors">
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ $menu->category_id == $cat->id ? 'selected' : '' }}>
              {{ $cat->name }}
            </option>
          @endforeach
        </select>
        @error('category_id')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Current Image</label>
        @if($menu->image)
          <img src="{{ asset('storage/' . $menu->image) }}" class="w-32 h-32 object-cover rounded mb-2 border border-yellow-200">
        @else
          <p class="text-gray-500 text-sm mb-2">No image uploaded</p>
        @endif
        <input type="file" name="image" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500 outline-none transition-colors">
        @error('image')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>
      
      <div class="flex justify-between pt-4">
        <a href="{{ route('menus.index') }}" class="text-gray-600 hover:text-yellow-600 font-semibold flex items-center">
          <i class="fas fa-arrow-left mr-2"></i> Back to Menus
        </a>
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg font-semibold shadow transition-colors flex items-center">
          <i class="fas fa-save mr-2"></i> Update Menu
        </button>
      </div>

    </form>
  </div>
</div>
@endsection