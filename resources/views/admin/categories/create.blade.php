@extends('layouts.admin')

@section('title', 'Add Category | Royal Dining')
@section('header-title', 'Add New Category')
@section('header-subtitle', 'Create a new menu category')

@section('content')
<div class="max-w-lg mx-auto">
  <div class="bg-white border border-yellow-100 rounded-2xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-yellow-600 mb-6 text-center">Add New Category</h1>

    <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
      @csrf
      
      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Category Name</label>
        <input type="text" name="name" value="{{ old('name') }}" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500 outline-none transition-colors" 
               required
               placeholder="Enter category name">
        @error('name')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Description</label>
        <textarea name="description" 
                  class="w-full border border-yellow-200 rounded-lg p-2 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500 outline-none transition-colors" 
                  rows="3"
                  placeholder="Enter category description">{{ old('description') }}</textarea>
        @error('description')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="flex justify-between pt-4">
        <a href="{{ route('categories.index') }}" class="text-gray-600 hover:text-yellow-600 font-semibold flex items-center">
          <i class="fas fa-arrow-left mr-2"></i> Back to Categories
        </a>
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg font-semibold shadow transition-colors flex items-center">
          <i class="fas fa-plus mr-2"></i> Create Category
        </button>
      </div>
    </form>
  </div>
</div>
@endsection