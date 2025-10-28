@extends('layouts.admin')

@section('title', 'Add User | Royal Dining')
@section('header-title', 'Add New User')
@section('header-subtitle', 'Create a new user account')

@section('content')
<div class="max-w-3xl mx-auto">
  <div class="bg-white border border-yellow-100 rounded-2xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-yellow-600 mb-6 text-center">Add New User</h1>

    <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
      @csrf

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Name</label>
        <input type="text" name="name" value="{{ old('name') }}" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition-colors" 
               required
               placeholder="Enter your name">
        @error('name')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition-colors" 
               required
               placeholder="Enter email address">
        @error('email')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Role</label>
        <select name="role" 
                class="w-full border border-yellow-200 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition-colors" 
                required>
          <option value="">-- Select Role --</option>
          <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
          <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option>
        </select>
        @error('role')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Password</label>
        <input type="password" name="password" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition-colors" 
               required
               placeholder="Enter password">
        @error('password')
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1 text-gray-700">Confirm Password</label>
        <input type="password" name="password_confirmation" 
               class="w-full border border-yellow-200 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition-colors" 
               required
               placeholder="Confirm password">
      </div>

      <div class="pt-4 flex justify-between items-center">
        <a href="{{ route('users.index') }}" class="text-gray-600 hover:text-yellow-600 font-semibold flex items-center">
          <i class="fas fa-arrow-left mr-2"></i> Back to Users
        </a>
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg font-semibold shadow transition-colors flex items-center">
          <i class="fas fa-plus mr-2"></i> Create User
        </button>
      </div>
    </form>
  </div>
</div>
@endsection