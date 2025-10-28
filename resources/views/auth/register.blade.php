<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Royal Dining</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-white via-yellow-50 to-amber-100 flex items-center justify-center min-h-screen font-sans">

  <div class="bg-white/90 backdrop-blur-md p-8 rounded-2xl shadow-2xl w-full max-w-md text-gray-800 border border-yellow-200">
    <h2 class="text-3xl font-bold text-center text-amber-600 mb-3">Create Account</h2>
    <p class="text-center text-gray-500 mb-6">Join Royal Dining and savor the taste of luxury.</p>

    @if ($errors->any())
      <div class="bg-red-100 text-red-600 p-2 rounded mb-4 text-sm">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="/register" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-semibold mb-1">Full Name</label>
        <input type="text" name="name" class="w-full p-2 rounded border border-gray-300 focus:border-amber-500 focus:ring-1 focus:ring-amber-400 outline-none" required>
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Email Address</label>
        <input type="email" name="email" class="w-full p-2 rounded border border-gray-300 focus:border-amber-500 focus:ring-1 focus:ring-amber-400 outline-none" required>
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Password</label>
        <input type="password" name="password" class="w-full p-2 rounded border border-gray-300 focus:border-amber-500 focus:ring-1 focus:ring-amber-400 outline-none" required>
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation" class="w-full p-2 rounded border border-gray-300 focus:border-amber-500 focus:ring-1 focus:ring-amber-400 outline-none" required>
      </div>
      <button class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2 rounded transition">Register</button>
    </form>

    <p class="text-center text-sm text-gray-600 mt-6">
      Already have an account?
      <a href="/login" class="text-amber-600 hover:underline font-semibold">Login here</a>
    </p>
  </div>
</body>
</html>
