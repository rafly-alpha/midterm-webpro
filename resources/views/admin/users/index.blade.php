@extends('layouts.admin')

@section('title', 'Users | Royal Dining')
@section('header-title', 'Manage Users')
@section('header-subtitle', 'View and manage system users')

@section('content')
<div class="max-w-5xl mx-auto">
  @if (session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
      {{ session('success') }}
    </div>
  @endif

  <div class="flex justify-between mb-6">
    <a href="{{ route('users.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg font-semibold shadow">
      + Add User
    </a>
  </div>

  <div class="bg-white border border-yellow-100 rounded-xl shadow overflow-hidden">
    <table class="w-full">
      <thead class="bg-yellow-100">
        <tr>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">ID</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Name</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Email</th>
          <th class="py-3 px-4 text-left text-sm font-semibold text-yellow-600">Role</th>
          <th class="py-3 px-4 text-center text-sm font-semibold text-yellow-600">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $user)
        <tr class="border-t border-yellow-50 hover:bg-yellow-50 transition-colors">
          <td class="py-3 px-4 text-sm text-gray-600">{{ $user->id }}</td>
          <td class="py-3 px-4 text-sm font-semibold text-gray-800">{{ $user->name }}</td>
          <td class="py-3 px-4 text-sm text-gray-600">{{ $user->email }}</td>
          <td class="py-3 px-4 text-sm">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize 
              {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800' }}">
              {{ $user->role }}
            </span>
          </td>
          <td class="py-3 px-4 text-sm text-center">
            <div class="flex justify-center space-x-3">
              <a href="{{ route('users.edit', $user->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                <i class="fas fa-edit mr-1"></i>Edit
              </a>
              <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you sure you want to delete this user?')" class="text-red-600 hover:text-red-800 font-medium">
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

  @if($users->isEmpty())
    <div class="bg-white border border-yellow-100 rounded-xl shadow p-8 text-center">
      <i class="fas fa-users text-4xl text-yellow-300 mb-4"></i>
      <h3 class="text-lg font-semibold text-gray-600 mb-2">No users found</h3>
      <p class="text-gray-500 mb-4">Get started by creating your first user</p>
      <a href="{{ route('users.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg font-semibold inline-flex items-center">
        <i class="fas fa-plus mr-2"></i>Add First User
      </a>
    </div>
  @endif
</div>
@endsection