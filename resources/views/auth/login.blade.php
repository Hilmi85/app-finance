<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tailwind Login - Finance App</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-r from-blue-300 to-blue-100 px-4">
  <div class="bg-white/30 backdrop-blur-md p-6 sm:p-8 rounded-2xl shadow-xl w-full max-w-md">
    <div class="text-center mb-6">
      <h2 class="text-xl sm:text-2xl font-bold text-blue-900">
        <i class="fas fa-coins mr-2"></i>Finance App
      </h2>
      <p class="text-sm sm:text-base text-gray-700">Sign in to manage your finances</p>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
      @csrf
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
          <i class="fas fa-envelope mr-1"></i>Email
        </label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
          placeholder="you@example.com" />
        @error('email')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
          <i class="fas fa-lock mr-1"></i>Password
        </label>
        <input type="password" id="password" name="password" required
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror"
          placeholder="••••••••" />
        @error('password')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="flex items-center justify-between">
        <label class="flex items-center text-sm text-gray-600">
          <input type="checkbox" name="remember"
            class="mr-2 rounded border-gray-300 text-blue-600" {{ old('remember') ? 'checked' : '' }} />
          Remember Me
        </label>
      </div>

      <button type="submit"
        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg shadow-md transition duration-200">
        Login
      </button>

      <div class="text-center mt-4 text-sm space-x-2">
        <a href="#" class="text-blue-700 hover:underline">Forgot password?</a>
        <span class="text-gray-500">|</span>
        <a href="#" class="text-blue-700 hover:underline">Create account</a>
      </div>
    </form>
  </div>
</body>
</html>
