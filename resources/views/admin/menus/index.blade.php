@extends('layouts.admin')

@section('title', 'Manage Menus | Royal Dining')
@section('header-title', 'Manage Menus')
@section('header-subtitle', 'View and manage all menu items')

@section('content')
<div class="max-w-6xl mx-auto">
  @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
      {{ session('success') }}
    </div>
  @endif

  <div class="flex justify-between mb-6">
    <a href="{{ route('menus.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg font-semibold shadow">
      + Add New Menu
    </a>
  </div>

  <div class="bg-white border border-yellow-100 rounded-xl shadow overflow-hidden">
    <table class="w-full">
      <thead class="bg-yellow-100">
        <tr>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Image</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Name</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Category</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Price</th>
          <th class="py-3 px-4 text-center text-sm font-semibold text-yellow-600">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($menus as $menu)
        <tr class="border-t border-yellow-50 hover:bg-yellow-50 transition-colors">
          <td class="py-3 px-4">
            @if($menu->image)
              <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-16 h-16 object-cover rounded">
            @else
              <span class="text-gray-400 italic text-sm">No Image</span>
            @endif
          </td>
          <td class="py-3 px-4 text-sm font-semibold text-gray-800">{{ $menu->name }}</td>
          <td class="py-3 px-4 text-sm text-gray-600">{{ $menu->category->name ?? '-' }}</td>
          <td class="py-3 px-4 text-sm font-semibold text-yellow-600">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
          <td class="py-3 px-4 text-sm text-center">
            <div class="flex justify-center space-x-3">
              <a href="{{ route('menus.edit', $menu->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                <i class="fas fa-edit mr-1"></i>Edit
              </a>
              <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you sure you want to delete this menu?')" class="text-red-600 hover:text-red-800 font-medium">
                  <i class="fas fa-trash mr-1"></i>Delete
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="text-center py-4 text-gray-500">No menus available.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection