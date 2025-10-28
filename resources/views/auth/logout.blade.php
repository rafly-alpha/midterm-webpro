<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logout | Royal Dining</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-yellow-100 to-yellow-50 flex items-center justify-center min-h-screen font-sans text-gray-800">

  <div class="bg-white/90 backdrop-blur-sm p-10 rounded-2xl shadow-2xl border border-yellow-200 text-center max-w-md w-full">
    <h1 class="text-4xl font-extrabold text-yellow-600 mb-3 tracking-wide">Royal Dining</h1>
    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Confirm Logout</h2>
    <p class="text-gray-600 mb-8 leading-relaxed">
      Are you sure you want to log out?  
      We'll miss serving you our finest digital dishes.
    </p>

    <!-- UBAH ACTION MENJADI route('logout') - YANG SUPPORT POST -->
    <form action="{{ route('logout') }}" method="POST" class="flex flex-col sm:flex-row justify-center gap-4">
      @csrf
      <button type="submit"
        class="bg-yellow-500 hover:bg-yellow-600 transition-colors px-8 py-3 rounded-lg font-semibold text-white shadow-md hover:shadow-yellow-400/40">
        Yes, Logout
      </button>
      <a href="/dashboard"
        class="bg-gray-200 hover:bg-gray-300 transition-colors px-8 py-3 rounded-lg font-semibold text-gray-800 shadow-sm">
        Cancel
      </a>
    </form>

    <div class="mt-10 text-gray-400 text-sm">
      <p>© 2025 Royal Dining. All rights reserved.</p>
    </div>
  </div>

</body>
</html>