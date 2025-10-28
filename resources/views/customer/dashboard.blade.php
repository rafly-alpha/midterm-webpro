<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Customer Dashboard | Royal Dining</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    [x-cloak] { display: none !important; }
    .menu-card {
      transition: all 0.3s ease;
    }
    .menu-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body class="bg-gray-50 font-sans flex flex-col min-h-screen" x-data="app()" x-cloak>

<!-- Header -->
<header class="bg-white shadow-lg sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <!-- Logo -->
      <div class="flex items-center space-x-3">
        <div class="bg-yellow-500 p-2 rounded-lg">
          <i class="fas fa-utensils text-white text-lg"></i>
        </div>
        <h1 class="text-xl font-bold text-gray-800">Royal Dining</h1>
      </div>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex items-center space-x-1 bg-gray-100 rounded-lg p-1">
        <template x-for="item in menuItems" :key="item.name">
          <button 
            @click="handleTabChange(item.name)"
            :class="{
              'bg-white text-yellow-600 shadow-sm': activeTab === item.name,
              'text-gray-600 hover:text-yellow-600': activeTab !== item.name
            }"
            class="flex items-center space-x-2 px-4 py-2 rounded-md transition-all duration-200 font-medium text-sm">
            <i :class="item.icon" class="text-xs"></i>
            <span x-text="item.name"></span>
          </button>
        </template>
      </nav>

      <!-- Mobile Menu Button -->
      <div class="md:hidden">
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100">
          <i class="fas fa-bars text-xl"></i>
        </button>
      </div>

      <!-- User Actions -->
      <div class="flex items-center space-x-3">
        <!-- Logout -->
        <form action="{{ route('logout.confirm') }}" method="POST">
          @csrf
          <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg font-semibold transition-colors duration-200 flex items-center space-x-2 text-sm">
            <i class="fas fa-sign-out-alt"></i>
            <span class="hidden sm:inline">Logout</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</header>

<!-- Mobile Menu Overlay -->
<div x-show="mobileMenuOpen" 
     @click="mobileMenuOpen = false"
     class="fixed inset-0 bg-black bg-opacity-50 z-40 md:hidden"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
</div>

<!-- Mobile Menu Sidebar -->
<div x-show="mobileMenuOpen"
     class="fixed top-0 right-0 h-full w-64 bg-white shadow-xl z-50 md:hidden"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="translate-x-100">
  
  <div class="p-4 border-b border-gray-200">
    <div class="flex justify-between items-center">
      <h2 class="text-lg font-semibold text-gray-800">Menu</h2>
      <button @click="mobileMenuOpen = false" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>
  </div>
  
  <div class="p-4 space-y-2">
    <template x-for="item in menuItems" :key="item.name">
      <button 
        @click="handleTabChange(item.name); mobileMenuOpen = false;"
        :class="{
          'bg-yellow-50 text-yellow-600 border-yellow-200': activeTab === item.name,
          'text-gray-600 hover:bg-gray-50': activeTab !== item.name
        }"
        class="flex items-center space-x-3 w-full px-4 py-3 rounded-lg border transition-all duration-200 font-medium text-left">
        <i :class="item.icon" class="text-sm w-5"></i>
        <span x-text="item.name"></span>
      </button>
    </template>
  </div>
</div>

<!-- Main Content -->
<main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
  
  <!-- Dashboard Tab -->
  <div x-show="activeTab === 'Dashboard'" class="space-y-6">
    <!-- Welcome Section -->
    <div class="text-center mb-8">
      <h2 class="text-2xl font-bold text-gray-800 mb-2">Welcome to Royal Dining</h2>
      <p class="text-gray-600">Ready to order delicious food?</p>
    </div>

    <!-- Start Order Button -->
    <div class="text-center py-12 bg-white rounded-lg shadow-sm" x-show="!currentOrder">
      <i class="fas fa-utensils text-4xl text-gray-300 mb-4"></i>
      <h3 class="text-xl font-semibold text-gray-600 mb-2">Start Your Order</h3>
      <p class="text-gray-500 mb-6">Click below to begin ordering</p>
      <button @click="startOrder()" class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-3 rounded-lg font-semibold text-lg">
        <i class="fas fa-play mr-2"></i>Start Oder Here
      </button>
    </div>

    <!-- Continue Order Section -->
    <div x-show="currentOrder" class="space-y-6">
      <!-- Order Summary -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-800">Your Order ID : <span x-text="currentOrder.id"></span></h3>
          <div class="flex space-x-2">
            <button @click="completeOrder()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-semibold">
              <i class="fas fa-paper-plane mr-2"></i>Submit Order
            </button>
            <button @click="cancelOrder()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-semibold">
              <i class="fas fa-times mr-2"></i>Cancel
            </button>
          </div>
        </div>

        <!-- Order Items -->
        <div class="border-t border-gray-200 pt-4">
          <template x-if="currentOrder.items.length === 0">
            <p class="text-gray-500 text-center py-4">No items added yet</p>
          </template>
          <template x-if="currentOrder.items.length > 0">
            <div class="space-y-2">
              <template x-for="item in currentOrder.items" :key="item.id">
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                  <div>
                    <span class="font-semibold text-gray-800" x-text="item.name"></span>
                    <span class="text-gray-500 text-sm ml-2">x<span x-text="item.quantity"></span></span>
                  </div>
                  <span class="text-gray-800 font-semibold">Rp<span x-text="new Intl.NumberFormat('id-ID').format(item.subtotal)"></span></span>
                </div>
              </template>
              <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                <span class="font-bold text-lg">Total</span>
                <span class="font-bold text-yellow-600 text-lg">Rp<span x-text="new Intl.NumberFormat('id-ID').format(currentOrder.total)"></span></span>
              </div>
            </div>
          </template>
        </div>
      </div>

      <!-- Menu Section -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Add Items to Your Order</h3>

        <!-- Search & Filter -->
        <div class="flex flex-col sm:flex-row gap-3 mb-6">
          <div class="w-full sm:w-48">
            <select x-model="filterCategory" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-sm">
              <option value="">All Categories</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          
          <div class="flex-1 w-full">
            <div class="relative">
              <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
              <input type="text" x-model="searchTerm" placeholder="Search menu..." 
                     class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-sm">
            </div>
          </div>
        </div>

        <!-- Menu by Categories -->
        <div class="space-y-8">
          @foreach($categories as $category)
            <div x-show="!filterCategory || filterCategory == '{{ $category->id }}'">
              <h4 class="text-lg font-semibold text-gray-800 mb-4">{{ $category->name }}</h4>
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($category->menus as $menu)
                  <div class="menu-card bg-gray-50 rounded-lg border border-gray-200 p-4 flex flex-col items-center"
                       x-show="!searchTerm || '{{ $menu->name }}'.toLowerCase().includes(searchTerm.toLowerCase())">
                    <div class="relative w-full mb-3">
                      <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-32 object-cover rounded-lg">
                      <div class="absolute top-2 right-2 bg-yellow-500 text-white px-2 py-1 rounded text-sm font-semibold">
                        Rp{{ number_format($menu->price, 0, ',', '.') }}
                      </div>
                    </div>
                    <h5 class="font-semibold text-gray-800 text-center mb-2">{{ $menu->name }}</h5>
                    <p class="text-gray-600 text-xs text-center mb-3">{{ $menu->description }}</p>
                    <button @click="addToOrder({{ $menu->id }})" 
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg font-semibold flex items-center space-x-2 text-sm w-full justify-center">
                      <i class="fas fa-plus"></i>
                      <span>Add to Order</span>
                    </button>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <!-- Orders Tab -->
  <div x-show="activeTab === 'Orders'">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-2xl font-bold text-gray-800">Your Orders</h2>
      <span class="text-gray-600 text-sm" x-text="`${orders.length} orders`"></span>
    </div>

    <!-- Empty Orders -->
    <template x-if="orders.length === 0">
      <div class="text-center py-12 bg-white rounded-lg shadow-sm">
        <i class="fas fa-receipt text-4xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">No orders yet</h3>
        <p class="text-gray-500 mb-6">Your orders will appear here</p>
        <button @click="activeTab = 'Dashboard'" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg font-semibold">
          Start Ordering
        </button>
      </div>
    </template>

    
    <!-- Orders List -->
    <template x-if="orders.length > 0">
        <div class="space-y-4">
            <template x-for="order in orders" :key="order.id">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-3">
                        <div>
                            <h3 class="font-semibold text-gray-800">
                                Order ID : <span x-text="order.id"></span>
                            </h3>
                            <!-- <p class="text-blue-500 text-sm font-semibold">
                                <i class="fas fa-clock mr-1"></i>
                                <span x-text="order.status"></span> - Waiting for order
                            </p> -->
                            <p class="text-sm font-semibold" 
                              :class="{
                                'text-yellow-500': order.status === 'waiting-payment',
                                'text-blue-500': order.status === 'processing'
                              }">
                                <i :class="{
                                    'fas fa-clock': order.status === 'waiting-payment',
                                    'fas fa-cog animate-spin': order.status === 'processing'
                                }" class="mr-1"></i>
                                <span x-text="order.status === 'waiting-payment' ? 'Waiting for payment' : 'Being processed'"></span>
                            </p>
                            <p class="text-gray-500 text-xs" x-text="`Ordered: ${order.created_at}`"></p>
                        </div>
                        <span class="text-yellow-600 font-semibold mt-2 sm:mt-0">
                            Rp<span x-text="new Intl.NumberFormat('id-ID').format(order.total)"></span>
                        </span>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-3">
                        <template x-for="item in order.items" :key="item.name">
                            <div class="flex justify-between items-center py-1 text-sm">
                                <span class="text-gray-600" x-text="`${item.name} x ${item.quantity}`"></span>
                                <span class="text-gray-800 font-semibold">
                                    Rp<span x-text="new Intl.NumberFormat('id-ID').format(item.subtotal)"></span>
                                </span>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </template>
  </div>

  <!-- History Tab -->
  <div x-show="activeTab === 'History'">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-2xl font-bold text-gray-800">Order History</h2>
      <span class="text-gray-600 text-sm" x-text="`${history.length} orders`"></span>
    </div>

    <!-- Empty History -->
    <template x-if="history.length === 0">
      <div class="text-center py-12 bg-white rounded-lg shadow-sm">
        <i class="fas fa-history text-4xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">No history yet</h3>
        <p class="text-gray-500">Your completed orders will appear here</p>
      </div>
    </template>

    
    <!-- History List -->
    <template x-if="history.length > 0">
        <div class="space-y-4">
            <template x-for="order in history" :key="order.id">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-3">
                        <div>
                            <h3 class="font-semibold text-gray-800">
                                Order ID : <span x-text="order.id"></span>
                            </h3>
                            <p class="text-green-500 text-sm font-semibold">
                                <i class="fas fa-check-circle mr-1"></i>
                                <span x-text="order.status"></span>
                            </p>
                            <p class="text-gray-500 text-xs" x-text="`Completed: ${order.completed_at}`"></p>
                        </div>
                        <span class="text-yellow-600 font-semibold mt-2 sm:mt-0">
                            Rp<span x-text="new Intl.NumberFormat('id-ID').format(order.total)"></span>
                        </span>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-3">
                        <template x-for="item in order.items" :key="item.name">
                            <div class="flex justify-between items-center py-1 text-sm">
                                <span class="text-gray-600" x-text="`${item.name} x ${item.quantity}`"></span>
                                <span class="text-gray-800 font-semibold">
                                    Rp<span x-text="new Intl.NumberFormat('id-ID').format(item.subtotal)"></span>
                                </span>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </template>
  </div>

</main>

<!-- Footer -->
<footer class="bg-white border-t border-gray-200 mt-8 py-6">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
    <p>© {{ date('Y') }} Royal Dining — Customer Dashboard</p>
  </div>
</footer>

<script>
function app() {
    return {
        activeTab: 'Dashboard',
        mobileMenuOpen: false,
        currentOrder: null,
        orders: [],
        history: [],
        filterCategory: '',
        searchTerm: '',
        menuItems: [
            {name:'Dashboard', icon:'fas fa-home'},
            {name:'Orders', icon:'fas fa-receipt'},
            {name:'History', icon:'fas fa-history'}
        ],

        // Initialize
        async init() {
            await this.loadCurrentOrder();
            await this.loadOrders();
            await this.loadHistory();
        },

        // Start new order
        async startOrder() {
            try {
                const response = await fetch("{{ route('customer.order.start') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();
                console.log('Start order response:', data);

                if (data.success) {
                    await this.loadCurrentOrder();
                    this.showNotification('Order started! Add items to your order.', 'success');
                } else {
                    this.showNotification('Failed to start order', 'error');
                }

            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Error starting order', 'error');
            }
        },

        // Add item to order
        async addToOrder(menu_id) {
            if (!this.currentOrder) {
                this.showNotification('Please start an order first', 'error');
                return;
            }

            try {
                const response = await fetch("{{ route('customer.order.add-item') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        order_id: this.currentOrder.id,
                        menu_id: menu_id,
                        quantity: 1
                    })
                });

                const data = await response.json();
                console.log('Add item response:', data);

                if (data.success) {
                    this.currentOrder = data.order;
                    this.showNotification('Item added to order!', 'success');
                } else {
                    this.showNotification('Failed: ' + data.message, 'error');
                }

            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Error adding item to order', 'error');
            }
        },

        // Complete order
        async completeOrder() {
            if (!this.currentOrder || this.currentOrder.items.length === 0) {
                this.showNotification('Please add items to your order first', 'error');
                return;
            }

            if (!confirm('Complete this order and proceed to payment at cashier?')) return;

            try {
                const response = await fetch("{{ route('customer.order.complete') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        order_id: this.currentOrder.id
                    })
                });

                const data = await response.json();
                console.log('Complete order response:', data);

                if (data.success) {
                    this.showNotification('Order completed! Please pay at cashier.', 'success');
                    this.currentOrder = null;
                    await this.loadOrders();
                    this.activeTab = 'Orders';
                } else {
                    this.showNotification('Failed: ' + data.message, 'error');
                }

            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Error completing order', 'error');
            }
        },

        // Cancel order
        async cancelOrder() {
            if (!this.currentOrder) return;

            if (!confirm('Are you sure you want to cancel this order? All items will be removed.')) return;

            try {
                const response = await fetch("{{ route('customer.order.cancel') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        order_id: this.currentOrder.id
                    })
                });

                const data = await response.json();
                console.log('Cancel order response:', data);

                if (data.success) {
                    this.showNotification('Order cancelled', 'success');
                    this.currentOrder = null;
                } else {
                    this.showNotification('Failed: ' + data.message, 'error');
                }

            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Error cancelling order', 'error');
            }
        },

        // Load current order
        async loadCurrentOrder() {
            try {
                const response = await fetch("{{ route('customer.order.current') }}");
                const data = await response.json();
                
                if (data.success) {
                    this.currentOrder = data.order;
                } else {
                    this.currentOrder = null;
                }
            } catch (error) {
                console.error('Error loading current order:', error);
                this.currentOrder = null;
            }
        },

        // Load orders
        async loadOrders() {
            try {
                const response = await fetch("{{ route('customer.orders') }}");
                this.orders = await response.json();
            } catch (error) {
                console.error('Error loading orders:', error);
            }
        },

        // Load history
        async loadHistory() {
            try {
                const response = await fetch("{{ route('customer.history') }}");
                this.history = await response.json();
            } catch (error) {
                console.error('Error loading history:', error);
            }
        },

        // Notification function
        showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
                type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 3000);
        },

        // Switch tab handler
        handleTabChange(tabName) {
            this.activeTab = tabName;
            this.mobileMenuOpen = false;
            if (tabName === 'Orders') {
                this.loadOrders();
            } else if (tabName === 'History') {
                this.loadHistory();
            }
        }
    }
}
</script>

</body>
</html>