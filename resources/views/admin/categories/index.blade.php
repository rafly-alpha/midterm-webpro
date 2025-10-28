@extends('layouts.admin')

@section('title', 'Manage Categories | Royal Dining')
@section('header-title', 'Categories Management')
@section('header-subtitle', 'Manage menu categories')

@section('content')
<div class="max-w-5xl mx-auto">
  @if (session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
      {{ session('success') }}
    </div>
  @endif

  <div class="flex justify-between mb-6">
    <a href="{{ route('categories.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg font-semibold shadow flex items-center">
      <i class="fas fa-plus mr-2"></i>Add Category
    </a>
  </div>

  <div class="bg-white border border-yellow-100 rounded-xl shadow overflow-hidden">
    <table class="w-full">
      <thead class="bg-yellow-100">
        <tr>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">#</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Category Name</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Description</th>
          <th class="py-3 px-4 text-center text-sm font-semibold text-yellow-600">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($categories as $index => $category)
        <tr class="border-t border-yellow-50 hover:bg-yellow-50 transition-colors">
          <td class="py-3 px-4 text-sm text-gray-600">{{ $index + 1 }}</td>
          <td class="py-3 px-4 text-sm font-semibold text-yellow-700">{{ $category->name }}</td>
          <td class="py-3 px-4 text-sm text-gray-600">{{ $category->description }}</td>
          <td class="py-3 px-4 text-sm text-center">
            <div class="flex justify-center space-x-3">
              <a href="{{ route('categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                <i class="fas fa-edit mr-1"></i> Edit
              </a>
              <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')" class="text-red-600 hover:text-red-800 font-medium flex items-center">
                  <i class="fas fa-trash mr-1"></i> Delete
                </button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @if($categories->isEmpty())
    <div class="bg-white border border-yellow-100 rounded-xl shadow p-8 text-center">
      <i class="fas fa-folder text-4xl text-yellow-300 mb-4"></i>
      <h3 class="text-lg font-semibold text-gray-600 mb-2">No categories found</h3>
      <p class="text-gray-500 mb-4">Get started by creating your first category</p>
      <a href="{{ route('categories.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg font-semibold inline-flex items-center">
        <i class="fas fa-plus mr-2"></i>Add First Category
      </a>
    </div>
  @endif
</div>
@endsection