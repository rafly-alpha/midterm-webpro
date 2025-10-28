@extends('layouts.admin')

@section('title', 'Dashboard | Royal Dining')
@section('header-title', 'Admin Dashboard')
@section('header-subtitle', 'Welcome back, ' . (Auth::user()->name ?? 'Admin'))

@section('content')
<!-- Statistics Cards -->
<h2 class="text-2xl font-bold text-yellow-600 mb-6">Dashboard Overview</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
  <div class="bg-white border border-yellow-100 shadow-md rounded-2xl p-6 text-center hover:shadow-lg transition">
    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
      <i class="fas fa-folder text-yellow-600 text-xl"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-600">Categories</h3>
    <p class="text-4xl font-bold text-yellow-600 mt-2">{{ $categoryCount }}</p>
  </div>
  
  <div class="bg-white border border-yellow-100 shadow-md rounded-2xl p-6 text-center hover:shadow-lg transition">
    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
      <i class="fas fa-utensils text-yellow-600 text-xl"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-600">Menus</h3>
    <p class="text-4xl font-bold text-yellow-600 mt-2">{{ $menuCount }}</p>
  </div>
  
  <div class="bg-white border border-yellow-100 shadow-md rounded-2xl p-6 text-center hover:shadow-lg transition">
    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
      <i class="fas fa-receipt text-yellow-600 text-xl"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-600">Orders</h3>
    <p class="text-4xl font-bold text-yellow-600 mt-2">{{ $orderCount }}</p>
  </div>
  
  <div class="bg-white border border-yellow-100 shadow-md rounded-2xl p-6 text-center hover:shadow-lg transition">
    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
      <i class="fas fa-users text-yellow-600 text-xl"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-600">Customers</h3>
    <p class="text-4xl font-bold text-yellow-600 mt-2">{{ $userCount }}</p>
  </div>
</div>

<!-- Charts and Additional Content -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
  <!-- Order Statistics Chart -->
  <div class="bg-white border border-yellow-100 rounded-2xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-yellow-600">Order Statistics</h2>
      <div class="flex space-x-2">
        <button id="btn7Days" class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-lg text-sm font-semibold">7 Days</button>
        <button id="btn30Days" class="bg-white text-gray-600 px-3 py-1 rounded-lg text-sm font-semibold border">30 Days</button>
      </div>
    </div>
    <div class="h-64">
      <canvas id="orderChart"></canvas>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="bg-white border border-yellow-100 rounded-2xl shadow-md p-6">
    <h2 class="text-2xl font-bold text-yellow-600 mb-4">Quick Actions</h2>
    <div class="grid grid-cols-2 gap-4">
      <a href="{{ route('categories.index') }}" class="flex items-center p-3 rounded-lg border border-yellow-100 hover:border-yellow-500 hover:bg-yellow-50 transition-colors">
        <i class="fas fa-folder text-yellow-600 mr-3"></i>
        <span class="font-medium text-gray-700">Categories</span>
      </a>
      <a href="{{ route('menus.index') }}" class="flex items-center p-3 rounded-lg border border-yellow-100 hover:border-yellow-500 hover:bg-yellow-50 transition-colors">
        <i class="fas fa-utensils text-yellow-600 mr-3"></i>
        <span class="font-medium text-gray-700">Menus</span>
      </a>
      <a href="{{ route('orders.index') }}" class="flex items-center p-3 rounded-lg border border-yellow-100 hover:border-yellow-500 hover:bg-yellow-50 transition-colors">
        <i class="fas fa-receipt text-yellow-600 mr-3"></i>
        <span class="font-medium text-gray-700">Orders</span>
      </a>
      <a href="{{ route('users.index') }}" class="flex items-center p-3 rounded-lg border border-yellow-100 hover:border-yellow-500 hover:bg-yellow-50 transition-colors">
        <i class="fas fa-users text-yellow-600 mr-3"></i>
        <span class="font-medium text-gray-700">Users</span>
      </a>
      <a href="{{ route('admin.reports') }}" class="flex items-center p-3 rounded-lg border border-yellow-100 hover:border-yellow-500 hover:bg-yellow-50 transition-colors">
        <i class="fas fa-chart-bar text-yellow-600 mr-3"></i>
        <span class="font-medium text-gray-700">Reports</span>
      </a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let orderChart;

  // Initialize Chart
  document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('orderChart').getContext('2d');
    
    orderChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: {!! json_encode($orderChartData['labels']) !!},
        datasets: [{
          label: 'Orders',
          data: {!! json_encode($orderChartData['data']) !!},
          borderColor: '#f59e0b',
          backgroundColor: 'rgba(245, 158, 11, 0.1)',
          borderWidth: 3,
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            backgroundColor: 'rgba(0, 0, 0, 0.8)',
            titleColor: '#fff',
            bodyColor: '#fff',
            callbacks: {
              label: function(context) {
                return `Orders: ${context.parsed.y}`;
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: {
              color: 'rgba(0, 0, 0, 0.1)'
            },
            ticks: {
              color: '#6b7280',
              precision: 0
            }
          },
          x: {
            grid: {
              display: false
            },
            ticks: {
              color: '#6b7280'
            }
          }
        }
      }
    });

    // Add event listeners for period buttons
    document.getElementById('btn7Days').addEventListener('click', function() {
      updateChartPeriod('7days');
    });

    document.getElementById('btn30Days').addEventListener('click', function() {
      updateChartPeriod('30days');
    });

    // Set initial button state
    updateButtonStates('{{ $orderChartData["period"] }}');
  });

  function updateChartPeriod(period) {
    // Show loading state
    const buttons = document.querySelectorAll('#btn7Days, #btn30Days');
    buttons.forEach(btn => {
      btn.disabled = true;
      btn.innerHTML = 'Loading...';
    });

    // Fetch new data
    fetch(`{{ route('admin.dashboard.order-chart') }}?period=${period}`)
      .then(response => response.json())
      .then(data => {
        // Update chart
        orderChart.data.labels = data.labels;
        orderChart.data.datasets[0].data = data.data;
        orderChart.update();

        // Update button states
        updateButtonStates(period);
      })
      .catch(error => {
        console.error('Error fetching chart data:', error);
      })
      .finally(() => {
        // Reset button states
        buttons.forEach(btn => {
          btn.disabled = false;
          btn.innerHTML = btn.id === 'btn7Days' ? '7 Days' : '30 Days';
        });
      });
  }

  function updateButtonStates(activePeriod) {
    const btn7Days = document.getElementById('btn7Days');
    const btn30Days = document.getElementById('btn30Days');

    if (activePeriod === '7days') {
      btn7Days.classList.add('bg-yellow-100', 'text-yellow-600');
      btn7Days.classList.remove('bg-white', 'text-gray-600', 'border');
      btn30Days.classList.add('bg-white', 'text-gray-600', 'border');
      btn30Days.classList.remove('bg-yellow-100', 'text-yellow-600');
    } else {
      btn30Days.classList.add('bg-yellow-100', 'text-yellow-600');
      btn30Days.classList.remove('bg-white', 'text-gray-600', 'border');
      btn7Days.classList.add('bg-white', 'text-gray-600', 'border');
      btn7Days.classList.remove('bg-yellow-100', 'text-yellow-600');
    }
  }
</script>
@endpush