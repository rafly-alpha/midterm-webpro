<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Royal Dining</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-white via-yellow-50 to-amber-100 flex items-center justify-center min-h-screen font-sans">

  <div class="bg-white/90 backdrop-blur-md p-8 rounded-2xl shadow-2xl w-full max-w-md text-gray-800 border border-yellow-200">
    <h2 class="text-3xl font-bold text-center text-amber-600 mb-3">Welcome Back</h2>
    <p class="text-center text-gray-500 mb-6">Log in to continue your Royal Dining experience.</p>

    @if(session('error'))
      <div class="bg-red-100 text-red-600 p-2 rounded mb-4 text-sm">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="bg-green-100 text-green-600 p-2 rounded mb-4 text-sm">{{ session('success') }}</div>
    @endif

    <form action="/login" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-semibold mb-1">Email Address</label>
        <input type="email" name="email" class="w-full p-2 rounded border border-gray-300 focus:border-amber-500 focus:ring-1 focus:ring-amber-400 outline-none" required>
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Password</label>
        <input type="password" name="password" class="w-full p-2 rounded border border-gray-300 focus:border-amber-500 focus:ring-1 focus:ring-amber-400 outline-none" required>
      </div>
      <button class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2 rounded transition">Login</button>
    </form>

    <p class="text-center text-sm text-gray-600 mt-6">
      Don't have an account?
      <a href="/register" class="text-amber-600 hover:underline font-semibold">Register here</a>
    </p>
  </div>
</body>
</html>
