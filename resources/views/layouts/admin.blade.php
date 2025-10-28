<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard | Royal Dining')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    [x-cloak] { display: none !important; }
    .sidebar-transition {
      transition: all 0.3s ease;
    }
    .content-transition {
      transition: all 0.3s ease;
    }
    @media (max-width: 768px) {
      .sidebar-mobile {
        transform: translateX(-100%);
      }
      .sidebar-mobile.open {
        transform: translateX(0);
      }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-yellow-50 to-white min-h-screen text-gray-800" x-data="{ sidebarOpen: false }">
  
  <!-- Main Layout Container -->
  <div class="flex h-screen">
    
    <!-- Sidebar for Desktop -->
    <aside class="hidden lg:flex flex-col w-64 bg-white shadow-lg border-r border-yellow-100">
      <!-- Logo -->
      <div class="p-4 border-b border-yellow-100">
        <div class="flex items-center space-x-3">
          <div class="bg-yellow-500 p-2 rounded-lg">
            <i class="fas fa-utensils text-white"></i>
          </div>
          <h1 class="text-xl font-bold text-yellow-600">Royal Dining</h1>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-chart-pie w-6 text-center"></i>
          <span>Dashboard</span>
        </a>
        
        <a href="{{ route('categories.index') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('categories.*') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-folder w-6 text-center"></i>
          <span>Categories</span>
        </a>
        
        <a href="{{ route('menus.index') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('menus.*') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-utensils w-6 text-center"></i>
          <span>Menus</span>
        </a>
        
        <a href="{{ route('orders.index') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('orders.*') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-receipt w-6 text-center"></i>
          <span>Orders</span>
        </a>
        
        <a href="{{ route('users.index') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('users.*') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-users w-6 text-center"></i>
          <span>Users</span>
        </a>

        <a href="{{ route('admin.reports') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('admin.reports') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-chart-bar w-6 text-center"></i>
          <span>Reports</span>
        </a>
      </nav>

      <!-- User Info & Logout -->
      <div class="p-4 border-t border-yellow-100">
        <div class="flex items-center space-x-3 mb-3">
          <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center text-white font-semibold">
            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
          </div>
          <div>
            <p class="font-semibold text-sm">{{ Auth::user()->name ?? 'Admin' }}</p>
            <p class="text-xs text-gray-500">Administrator</p>
          </div>
        </div>
        
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button class="w-full flex items-center space-x-3 p-2 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors">
            <i class="fas fa-sign-out-alt w-6 text-center"></i>
            <span>Logout</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Mobile Sidebar Overlay -->
    <div 
      x-show="sidebarOpen" 
      @click="sidebarOpen = false"
      class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-40"
      x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0"
      x-transition:enter-end="opacity-100"
      x-transition:leave="transition ease-in duration-300"
      x-transition:leave-start="opacity-100"
      x-transition:leave-end="opacity-0">
    </div>

    <!-- Mobile Sidebar -->
    <aside 
      x-show="sidebarOpen"
      class="sidebar-transition lg:hidden fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg border-r border-yellow-100 flex flex-col">
      
      <!-- Logo -->
      <div class="p-4 border-b border-yellow-100 flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <div class="bg-yellow-500 p-2 rounded-lg">
            <i class="fas fa-utensils text-white"></i>
          </div>
          <h1 class="text-xl font-bold text-yellow-600">Royal Dining</h1>
        </div>
        <button @click="sidebarOpen = false" class="text-gray-500 hover:text-gray-700">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-chart-pie w-6 text-center"></i>
          <span>Dashboard</span>
        </a>
        
        <a href="{{ route('categories.index') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('categories.*') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-folder w-6 text-center"></i>
          <span>Categories</span>
        </a>
        
        <a href="{{ route('menus.index') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('menus.*') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-utensils w-6 text-center"></i>
          <span>Menus</span>
        </a>
        
        <a href="{{ route('orders.index') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('orders.*') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-receipt w-6 text-center"></i>
          <span>Orders</span>
        </a>
        
        <a href="{{ route('users.index') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('users.*') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-users w-6 text-center"></i>
          <span>Users</span>
        </a>
        
        <a href="{{ route('admin.reports') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors {{ request()->routeIs('admin.reports') ? 'bg-yellow-50 text-yellow-600 font-semibold' : '' }}">
          <i class="fas fa-chart-bar w-6 text-center"></i>
          <span>Reports</span>
        </a>
        
      </nav>

      <!-- User Info & Logout -->
      <div class="p-4 border-t border-yellow-100">
        <div class="flex items-center space-x-3 mb-3">
          <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center text-white font-semibold">
            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
          </div>
          <div>
            <p class="font-semibold text-sm">{{ Auth::user()->name ?? 'Admin' }}</p>
            <p class="text-xs text-gray-500">Administrator</p>
          </div>
        </div>
        
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button class="w-full flex items-center space-x-3 p-2 rounded-lg text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 transition-colors">
            <i class="fas fa-sign-out-alt w-6 text-center"></i>
            <span>Logout</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col overflow-hidden">
      
      <!-- Header -->
      <header class="bg-yellow-500 shadow text-white py-4">
        <div class="flex items-center justify-between px-6">
          <!-- Left: Menu Button and Title -->
          <div class="flex items-center space-x-4">
            <button 
              @click="sidebarOpen = true" 
              class="lg:hidden text-white hover:text-yellow-100">
              <i class="fas fa-bars text-xl"></i>
            </button>
            <div>
              <h1 class="text-2xl font-bold tracking-wide">@yield('header-title', 'Admin Dashboard')</h1>
              <p class="text-yellow-100 text-sm mt-1">@yield('header-subtitle', 'Welcome back, ' . (Auth::user()->name ?? 'Admin'))</p>
            </div>
          </div>
          
          <!-- Right: User Info -->
          <div class="flex items-center space-x-4">
            <div class="hidden md:block text-right">
              <span class="font-semibold">{{ Auth::user()->name ?? 'Admin' }}</span>
              <p class="text-yellow-100 text-sm">Administrator</p>
            </div>
            <div class="w-10 h-10 bg-yellow-600 rounded-full flex items-center justify-center text-white font-semibold">
              {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
            </div>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 overflow-y-auto p-6">
        @yield('content')
      </main>

      <!-- Footer -->
      <footer class="text-center text-gray-500 text-sm py-4 border-t border-yellow-100 bg-white">
        © {{ date('Y') }} Royal Dining — Admin Panel
      </footer>
    </div>
  </div>

  @stack('scripts')
</body>
</html>