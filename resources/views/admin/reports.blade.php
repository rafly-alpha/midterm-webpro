@extends('layouts.admin')

@section('title', 'Reports | Royal Dining')
@section('header-title', 'Reports Dashboard')
@section('header-subtitle', 'Analytics & Performance Reports')

@section('content')
<!-- Report Filters -->
<!-- <div class="bg-white border border-yellow-100 shadow-md rounded-2xl p-6 mb-6">
    <h2 class="text-2xl font-bold text-yellow-600 mb-4">Report Filters</h2>
    <form id="reportFilter" action="{{ route('admin.reports') }}" method="GET">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                <select name="date_range" class="w-full border border-yellow-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <option value="7" {{ request('date_range') == '7' ? 'selected' : '' }}>Last 7 Days</option>
                    <option value="30" {{ request('date_range') == '30' || !request('date_range') ? 'selected' : '' }}>Last 30 Days</option>
                    <option value="90" {{ request('date_range') == '90' ? 'selected' : '' }}>Last 90 Days</option>
                    <option value="365" {{ request('date_range') == '365' ? 'selected' : '' }}>Last Year</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Report Type</label>
                <select name="report_type" class="w-full border border-yellow-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <option value="sales" {{ request('report_type') == 'sales' ? 'selected' : '' }}>Sales Report</option>
                    <option value="orders" {{ request('report_type') == 'orders' ? 'selected' : '' }}>Orders Report</option>
                    <option value="customers" {{ request('report_type') == 'customers' ? 'selected' : '' }}>Customers Report</option>
                    <option value="menu" {{ request('report_type') == 'menu' ? 'selected' : '' }}>Menu Performance</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                <select name="category_id" class="w-full border border-yellow-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <option value="all">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                    Generate Report
                </button>
                <a href="{{ route('admin.reports') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div> -->

<!-- Key Metrics -->
<h2 class="text-2xl font-bold text-yellow-600 mb-4">Key Metrics</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white border border-yellow-100 shadow-md rounded-2xl p-6 text-center hover:shadow-lg transition">
        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-600">Total Revenue</h3>
        <p class="text-3xl font-bold text-green-600 mt-2">${{ number_format($totalRevenue, 2) }}</p>
        <p class="text-sm {{ $revenueGrowth >= 0 ? 'text-green-500' : 'text-red-500' }} mt-1">
            {{ $revenueGrowth >= 0 ? '+' : '' }}{{ number_format($revenueGrowth, 1) }}% from last period
        </p>
    </div>
    
    <div class="bg-white border border-yellow-100 shadow-md rounded-2xl p-6 text-center hover:shadow-lg transition">
        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-receipt text-blue-600 text-xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-600">Total Orders</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalOrders }}</p>
        <p class="text-sm {{ $orderGrowth >= 0 ? 'text-blue-500' : 'text-red-500' }} mt-1">
            {{ $orderGrowth >= 0 ? '+' : '' }}{{ number_format($orderGrowth, 1) }}% from last period
        </p>
    </div>
    
    <div class="bg-white border border-yellow-100 shadow-md rounded-2xl p-6 text-center hover:shadow-lg transition">
        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-users text-purple-600 text-xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-600">New Customers</h3>
        <p class="text-3xl font-bold text-purple-600 mt-2">{{ $newCustomers }}</p>
        <p class="text-sm {{ $customerGrowth >= 0 ? 'text-purple-500' : 'text-red-500' }} mt-1">
            {{ $customerGrowth >= 0 ? '+' : '' }}{{ number_format($customerGrowth, 1) }}% from last period
        </p>
    </div>
    
    <div class="bg-white border border-yellow-100 shadow-md rounded-2xl p-6 text-center hover:shadow-lg transition">
        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-utensils text-red-600 text-xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-600">Avg. Order Value</h3>
        <p class="text-3xl font-bold text-red-600 mt-2">${{ number_format($averageOrderValue, 2) }}</p>
        <p class="text-sm {{ $aovGrowth >= 0 ? 'text-red-500' : 'text-red-400' }} mt-1">
            {{ $aovGrowth >= 0 ? '+' : '' }}{{ number_format($aovGrowth, 1) }}% from last period
        </p>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Revenue Trend Chart -->
    <div class="bg-white border border-yellow-100 rounded-2xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-yellow-600">Revenue Trend</h2>
            <div class="flex space-x-2">
                <button id="weeklyBtn" class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-lg text-sm font-semibold">Weekly</button>
                <button id="monthlyBtn" class="bg-white text-gray-600 px-3 py-1 rounded-lg text-sm font-semibold border">Monthly</button>
            </div>
        </div>
        <div class="h-64">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Order Distribution Chart -->
    <div class="bg-white border border-yellow-100 rounded-2xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-yellow-600">Order Distribution</h2>
            <div class="flex space-x-2">
                <button id="byCategoryBtn" class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-lg text-sm font-semibold">By Category</button>
                <button id="byTimeBtn" class="bg-white text-gray-600 px-3 py-1 rounded-lg text-sm font-semibold border">By Time</button>
            </div>
        </div>
        <div class="h-64">
            <canvas id="orderDistributionChart"></canvas>
        </div>
    </div>
</div>

<!-- Top Performing Items -->
<div class="bg-white border border-yellow-100 rounded-2xl shadow-md p-6 mb-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-yellow-600">Top Performing Menu Items</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-yellow-100">
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Menu Item</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Category</th>
                    <th class="text-right py-3 px-4 font-semibold text-gray-700">Quantity Sold</th>
                    <th class="text-right py-3 px-4 font-semibold text-gray-700">Revenue</th>
                    <th class="text-right py-3 px-4 font-semibold text-gray-700">% of Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topMenuItems as $item)
                <tr class="border-b border-yellow-50 hover:bg-yellow-50 transition-colors">
                    <td class="py-3 px-4">{{ $item->menu_name }}</td>
                    <td class="py-3 px-4">{{ $item->category_name }}</td>
                    <td class="py-3 px-4 text-right">{{ $item->total_quantity }}</td>
                    <td class="py-3 px-4 text-right text-green-600 font-semibold">${{ number_format($item->total_revenue, 2) }}</td>
                    <td class="py-3 px-4 text-right">{{ number_format(($item->total_revenue / $totalRevenue) * 100, 1) }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white border border-yellow-100 rounded-2xl shadow-md p-6 mb-8">
    <h2 class="text-2xl font-bold text-yellow-600 mb-6">Recent Orders</h2>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-yellow-100">
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Order ID</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Customer</th>
                    <th class="text-right py-3 px-4 font-semibold text-gray-700">Amount</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr class="border-b border-yellow-50 hover:bg-yellow-50 transition-colors">
                    <td class="py-3 px-4">#{{ $order->id }}</td>
                    <td class="py-3 px-4">{{ $order->user_name }}</td>
                    <td class="py-3 px-4 text-right">${{ number_format($order->total_price, 2) }}</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold 
                            {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $order->status == 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="py-3 px-4">{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentChartType = 'weekly';
    let currentDistributionType = 'category';
    let revenueChart, distributionChart;

    // Data dari controller
    const weeklyData = {
        labels: {!! json_encode($revenueChart['labels']) !!},
        data: {!! json_encode($revenueChart['data']) !!}
    };
    
    const monthlyData = {
        labels: {!! json_encode($monthlyRevenueChart['labels']) !!},
        data: {!! json_encode($monthlyRevenueChart['data']) !!}
    };

    // Time distribution data dari controller
    const timeDistributionData = {
        labels: {!! json_encode($timeDistribution['labels']) !!},
        order_data: {!! json_encode($timeDistribution['order_data']) !!},
        revenue_data: {!! json_encode($timeDistribution['revenue_data']) !!}
    };

    // Initialize Charts
    initializeRevenueChart();
    initializeDistributionChart();

    // Revenue Chart Toggle
    document.getElementById('weeklyBtn').addEventListener('click', function() {
        if (currentChartType !== 'weekly') {
            currentChartType = 'weekly';
            updateChartButtons('weeklyBtn', 'monthlyBtn');
            updateRevenueChart('weekly');
        }
    });

    document.getElementById('monthlyBtn').addEventListener('click', function() {
        if (currentChartType !== 'monthly') {
            currentChartType = 'monthly';
            updateChartButtons('monthlyBtn', 'weeklyBtn');
            updateRevenueChart('monthly');
        }
    });

    // Distribution Chart Toggle
    document.getElementById('byCategoryBtn').addEventListener('click', function() {
        if (currentDistributionType !== 'category') {
            currentDistributionType = 'category';
            updateDistributionButtons('byCategoryBtn', 'byTimeBtn');
            updateDistributionChart('category');
        }
    });

    document.getElementById('byTimeBtn').addEventListener('click', function() {
        if (currentDistributionType !== 'time') {
            currentDistributionType = 'time';
            updateDistributionButtons('byTimeBtn', 'byCategoryBtn');
            updateDistributionChart('time');
        }
    });

    function updateChartButtons(activeId, inactiveId) {
        document.getElementById(activeId).classList.add('bg-yellow-100', 'text-yellow-600');
        document.getElementById(activeId).classList.remove('bg-white', 'text-gray-600', 'border');
        document.getElementById(inactiveId).classList.add('bg-white', 'text-gray-600', 'border');
        document.getElementById(inactiveId).classList.remove('bg-yellow-100', 'text-yellow-600');
    }

    function updateDistributionButtons(activeId, inactiveId) {
        document.getElementById(activeId).classList.add('bg-yellow-100', 'text-yellow-600');
        document.getElementById(activeId).classList.remove('bg-white', 'text-gray-600', 'border');
        document.getElementById(inactiveId).classList.add('bg-white', 'text-gray-600', 'border');
        document.getElementById(inactiveId).classList.remove('bg-yellow-100', 'text-yellow-600');
    }

    function initializeRevenueChart() {
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: weeklyData.labels,
                datasets: [{
                    label: 'Revenue',
                    data: weeklyData.data,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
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
                        callbacks: {
                            label: function(context) {
                                return `Revenue: $${context.parsed.y.toFixed(2)}`;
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
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    function initializeDistributionChart() {
        const distributionCtx = document.getElementById('orderDistributionChart').getContext('2d');
        distributionChart = new Chart(distributionCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categoryDistribution['labels']) !!},
                datasets: [{
                    data: {!! json_encode($categoryDistribution['data']) !!},
                    backgroundColor: [
                        '#f59e0b',
                        '#ef4444',
                        '#10b981',
                        '#3b82f6',
                        '#8b5cf6',
                        '#ec4899'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    function updateRevenueChart(type) {
        if (type === 'weekly') {
            revenueChart.data.labels = weeklyData.labels;
            revenueChart.data.datasets[0].data = weeklyData.data;
        } else {
            revenueChart.data.labels = monthlyData.labels;
            revenueChart.data.datasets[0].data = monthlyData.data;
        }
        revenueChart.update();
    }

    function updateDistributionChart(type) {
        if (type === 'category') {
            // Show category distribution
            distributionChart.data.labels = {!! json_encode($categoryDistribution['labels']) !!};
            distributionChart.data.datasets[0].data = {!! json_encode($categoryDistribution['data']) !!};
            distributionChart.data.datasets[0].backgroundColor = [
                '#f59e0b', '#ef4444', '#10b981', '#3b82f6', '#8b5cf6', '#ec4899'
            ];
            distributionChart.config.type = 'doughnut';
            distributionChart.options.plugins.legend.position = 'bottom';
        } else {
            // Show time distribution dengan data real
            distributionChart.data.labels = timeDistributionData.labels;
            distributionChart.data.datasets[0].data = timeDistributionData.order_data;
            distributionChart.data.datasets[0].backgroundColor = [
                '#f59e0b', '#ef4444', '#10b981', '#3b82f6'
            ];
            distributionChart.config.type = 'bar';
            distributionChart.options.plugins.legend.position = 'bottom';
            
            // Update options untuk bar chart
            distributionChart.options.scales = {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        callback: function(value) {
                            return value + ' orders';
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            };
        }
        distributionChart.update();
    }
});
</script>
@endpush