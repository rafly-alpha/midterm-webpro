<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome | Royal Dining</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .category-filter {
      scrollbar-width: thin;
      scrollbar-color: #d97706 transparent;
    }
    .category-filter::-webkit-scrollbar {
      height: 6px;
    }
    .category-filter::-webkit-scrollbar-track {
      background: transparent;
    }
    .category-filter::-webkit-scrollbar-thumb {
      background-color: #d97706;
      border-radius: 3px;
    }
    .menu-item {
      transition: all 0.3s ease;
    }
    .menu-item:hover {
      transform: translateY(-5px);
    }
  </style>
</head>
<body class="bg-[#f8f5f0] text-gray-800">
  <!-- Navbar -->
  <nav class="fixed top-0 left-0 w-full bg-white/90 backdrop-blur-md shadow-sm z-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
      <a href="/" class="text-xl sm:text-2xl font-bold text-yellow-600 tracking-wide flex items-center hover:text-yellow-700 transition-colors">
        <i class="fas fa-crown mr-2"></i>
        Royal Dining
      </a>
      </h1>
      
      <!-- Desktop Menu -->
      <div class="hidden md:flex space-x-4 lg:space-x-6 text-gray-700 font-semibold items-center">
        <a href="/#about" class="hover:text-yellow-600 transition-colors">About</a>
        <a href="/#menu" class="hover:text-yellow-600 transition-colors">Menu</a>
        <a href="/#contact" class="hover:text-yellow-600 transition-colors">Contact</a>
        <a href="/login" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow transition-colors">Login</a>
        <a href="/register" class="border border-yellow-600 hover:bg-yellow-600 hover:text-white px-4 py-2 rounded-lg transition-colors">Register</a>
      </div>

      <!-- Mobile Menu Button -->
      <div class="md:hidden">
        <button id="mobileMenuButton" class="text-gray-700 hover:text-yellow-600 p-2">
          <i class="fas fa-bars text-xl"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="md:hidden hidden bg-white border-t">
      <div class="px-4 py-3 space-y-3">
        <a href="/#about" class="block hover:text-yellow-600 transition-colors">About</a>
        <a href="/#menu" class="block hover:text-yellow-600 transition-colors">Menu</a>
        <a href="/#contact" class="block hover:text-yellow-600 transition-colors">Contact</a>
        <div class="pt-2 space-y-2 border-t">
          <a href="/login" class="block bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-center transition-colors">Login</a>
          <a href="/register" class="block border border-yellow-600 hover:bg-yellow-600 hover:text-white px-4 py-2 rounded-lg text-center transition-colors">Register</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="relative min-h-screen flex flex-col justify-center items-center text-center pt-20 px-4">
  <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=80"
       class="absolute inset-0 w-full h-full object-cover" alt="Fine Dining Food">
  <div class="absolute inset-0 bg-gradient-to-r from-black/50 to-black/30"></div>
  <div class="relative z-10 max-w-2xl">
    <h2 class="text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4 drop-shadow-lg">Welcome to Royal Dining</h2>
    <p class="text-base sm:text-lg text-white/90 mb-8 px-4">Where luxury meets taste. Discover exquisite flavors crafted by master chefs in a refined atmosphere.</p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="/#menu" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg shadow-md font-semibold transition-colors">Explore Menu</a>
      <a href="/register" class="border border-white text-white hover:bg-white hover:text-yellow-600 px-6 py-3 rounded-lg font-semibold transition-colors">Book a Table</a>
    </div>
  </div>
</section>

  <!-- About Section -->
  <section id="about" class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 text-center">
      <h3 class="text-3xl font-bold text-yellow-700 mb-6">About Us</h3>
      <p class="text-gray-700 max-w-3xl mx-auto text-base sm:text-lg">
        At Royal Dining, we bring you a world-class culinary experience with elegant ambiance and top-notch service. 
        Our chefs combine international flavors with local ingredients to create a dining experience you'll never forget.
      </p>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-10 mt-12">
        <div class="bg-[#fdf8f1] p-6 rounded-xl shadow-md">
          <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=600&q=80" 
               class="w-full h-48 object-cover rounded-lg mb-4">
          <h4 class="text-lg font-semibold text-yellow-700 mb-2">Exquisite Cuisine</h4>
          <p class="text-gray-600 text-sm">Delight in dishes crafted with passion and premium ingredients by our award-winning chefs.</p>
        </div>
        <div class="bg-[#fdf8f1] p-6 rounded-xl shadow-md">
          <img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=600&q=80" 
               class="w-full h-48 object-cover rounded-lg mb-4">
          <h4 class="text-lg font-semibold text-yellow-700 mb-2">Elegant Ambiance</h4>
          <p class="text-gray-600 text-sm">Enjoy fine dining in a luxurious setting that blends classic style with modern comfort.</p>
        </div>
        <div class="bg-[#fdf8f1] p-6 rounded-xl shadow-md">
          <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fHByZW1pdW0lMjBzZXJ2aWNlfGVufDB8fDB8fHww&auto=format&fit=crop&w=600&q=80" 
               class="w-full h-48 object-cover rounded-lg mb-4">
          <h4 class="text-lg font-semibold text-yellow-700 mb-2">Premium Service</h4>
          <p class="text-gray-600 text-sm">Our professional staff ensures every detail is perfect—from your first sip to your last bite.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Menu Section -->
  <section id="menu" class="py-16 bg-[#fffaf3]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
      <div class="text-center mb-12">
        <h3 class="text-3xl font-bold text-yellow-700 mb-4">Our Menu</h3>
        <p class="text-gray-700 max-w-2xl mx-auto">Discover our carefully crafted dishes made with the finest ingredients</p>
      </div>

      <!-- Search and Filter -->
      <div class="mb-8">
        <div class="flex flex-col sm:flex-row gap-4 mb-6">
          <!-- Search Input -->
          <div class="flex-1 relative">
            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input 
              type="text" 
              id="searchInput" 
              placeholder="Search menu items..." 
              class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors"
            >
          </div>
          
          <!-- Category Filter -->
          <select id="categoryFilter" class="border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors">
            <option value="">All Categories</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
          </select>
        </div>

        <!-- Category Filter Buttons (Mobile Horizontal Scroll) -->
        <div class="category-filter overflow-x-auto whitespace-nowrap pb-2 -mx-2 px-2">
          <div class="inline-flex space-x-2">
            <button class="category-btn px-4 py-2 rounded-full bg-yellow-500 text-white font-semibold transition-colors" data-category="">
              All
            </button>
            @foreach($categories as $category)
              <button class="category-btn px-4 py-2 rounded-full bg-white border border-yellow-500 text-yellow-600 hover:bg-yellow-500 hover:text-white font-semibold transition-colors" data-category="{{ $category->id }}">
                {{ $category->name }}
              </button>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Menu Items Grouped by Category -->
      <div id="menuContainer">
        @foreach($categories as $category)
          @if($category->menus->count() > 0)
            <div class="category-section mb-12" data-category="{{ $category->id }}">
              <h4 class="text-2xl font-bold text-yellow-700 mb-6 pb-2 border-b border-yellow-200">{{ $category->name }}</h4>
              <p class="text-gray-600 mb-6">{{ $category->description }}</p>
              
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($category->menus as $menu)
                  <div class="menu-item bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300" data-menu-name="{{ strtolower($menu->name) }}">
                    <div class="relative mb-4">
                      <img 
                        src="{{ $menu->image ? asset('storage/' . $menu->image) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80' }}" 
                        alt="{{ $menu->name }}" 
                        class="w-full h-48 object-cover rounded-lg"
                      >
                      <div class="absolute top-3 right-3 bg-yellow-500 text-white px-3 py-1 rounded-full font-semibold text-sm">
                        Rp{{ number_format($menu->price, 0, ',', '.') }}
                      </div>
                    </div>
                    <h5 class="font-semibold text-lg text-yellow-700 mb-2">{{ $menu->name }}</h5>
                    <p class="text-gray-600 text-sm mb-4">{{ $menu->description }}</p>
                    <div class="flex justify-between items-center">
                      <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $category->name }}</span>
                      @auth
                        <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                          Add to Cart
                        </button>
                      @else
                        <a href="/login" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                          Order Now
                        </a>
                      @endauth
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif
        @endforeach
      </div>

      <!-- No Results Message -->
      <div id="noResults" class="hidden text-center py-12">
        <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
        <h4 class="text-xl font-semibold text-gray-600 mb-2">No items found</h4>
        <p class="text-gray-500">Try adjusting your search or filter criteria</p>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
      <h3 class="text-3xl font-bold text-yellow-700 mb-6">Contact Us</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="flex flex-col items-center">
          <i class="fas fa-map-marker-alt text-yellow-600 text-2xl mb-3"></i>
          <p class="text-gray-700 font-semibold">Location</p>
          <p class="text-gray-600 text-sm">123 Culinary Avenue</p>
          <p class="text-gray-600 text-sm">Gourmet City</p>
        </div>
        <div class="flex flex-col items-center">
          <i class="fas fa-phone text-yellow-600 text-2xl mb-3"></i>
          <p class="text-gray-700 font-semibold">Phone</p>
          <p class="text-gray-600 text-sm">+1 (234) 567-890</p>
        </div>
        <div class="flex flex-col items-center">
          <i class="fas fa-envelope text-yellow-600 text-2xl mb-3"></i>
          <p class="text-gray-700 font-semibold">Email</p>
          <p class="text-gray-600 text-sm">contact@royaldining.com</p>
        </div>
      </div>
      <a href="/register" class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-3 rounded-lg shadow-md font-semibold transition-colors inline-block">
        Book a Table
      </a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-[#fff8e1] text-center py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
      <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <div class="mb-4 md:mb-0">
          <h2 class="text-xl font-bold text-yellow-600 flex items-center justify-center md:justify-start">
            <i class="fas fa-crown mr-2"></i>
            Royal Dining
          </h2>
        </div>
        <div class="flex space-x-6 text-gray-600">
          <a href="#" class="hover:text-yellow-600 transition-colors">
            <i class="fab fa-facebook text-lg"></i>
          </a>
          <a href="#" class="hover:text-yellow-600 transition-colors">
            <i class="fab fa-instagram text-lg"></i>
          </a>
          <a href="#" class="hover:text-yellow-600 transition-colors">
            <i class="fab fa-twitter text-lg"></i>
          </a>
        </div>
      </div>
      <p class="text-sm text-gray-600">© {{ date('Y') }} Royal Dining. All rights reserved.</p>
    </div>
  </footer>

  <script>
    // Mobile Menu Toggle
    document.getElementById('mobileMenuButton').addEventListener('click', function() {
      const mobileMenu = document.getElementById('mobileMenu');
      mobileMenu.classList.toggle('hidden');
    });

    // Filter and Search Functionality
    function filterMenu() {
      const searchTerm = document.getElementById('searchInput').value.toLowerCase();
      const selectedCategory = document.getElementById('categoryFilter').value;
      const categorySections = document.querySelectorAll('.category-section');
      const menuItems = document.querySelectorAll('.menu-item');
      let visibleItems = 0;

      categorySections.forEach(section => {
        const sectionCategory = section.getAttribute('data-category');
        let sectionVisible = false;

        // Filter menu items within this section
        const items = section.querySelectorAll('.menu-item');
        items.forEach(item => {
          const menuName = item.getAttribute('data-menu-name');
          const matchesSearch = !searchTerm || menuName.includes(searchTerm);
          const matchesCategory = !selectedCategory || selectedCategory === sectionCategory;

          if (matchesSearch && matchesCategory) {
            item.style.display = 'block';
            sectionVisible = true;
            visibleItems++;
          } else {
            item.style.display = 'none';
          }
        });

        // Show/hide category section based on visible items
        section.style.display = sectionVisible ? 'block' : 'none';
      });

      // Show/hide no results message
      const noResults = document.getElementById('noResults');
      noResults.style.display = visibleItems > 0 ? 'none' : 'block';
    }

    // Event Listeners
    document.getElementById('searchInput').addEventListener('input', filterMenu);
    document.getElementById('categoryFilter').addEventListener('change', filterMenu);

    // Category button functionality
    document.querySelectorAll('.category-btn').forEach(button => {
      button.addEventListener('click', function() {
        const category = this.getAttribute('data-category');
        document.getElementById('categoryFilter').value = category;
        
        // Update active state of buttons
        document.querySelectorAll('.category-btn').forEach(btn => {
          btn.classList.remove('bg-yellow-500', 'text-white');
          btn.classList.add('bg-white', 'border', 'border-yellow-500', 'text-yellow-600');
        });
        this.classList.remove('bg-white', 'border', 'border-yellow-500', 'text-yellow-600');
        this.classList.add('bg-yellow-500', 'text-white');
        
        filterMenu();
      });
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  </script>
</body>
</html>