<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register - Finance App</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-300 to-blue-200 px-4">
  <div class="bg-white/30 backdrop-blur-lg p-6 sm:p-8 rounded-2xl shadow-xl w-full max-w-md">
    <div class="text-center mb-6">
      <h2 class="text-xl sm:text-2xl font-bold text-green-800">
        <i class="fas fa-user-plus mr-2"></i>Finance App
      </h2>
      <p class="text-sm sm:text-base text-gray-700">Create a new account</p>
    </div>

    <form method="POST" action="">
      @csrf

      <div class="mb-4">
        <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
          <i class="fas fa-user mr-1"></i>Username
        </label>
        <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 @error('username') border-red-500 @enderror"
          placeholder="Choose a username">
        @error('username')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
          <i class="fas fa-envelope mr-1"></i>Email
        </label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 @error('email') border-red-500 @enderror"
          placeholder="Enter your email">
        @error('email')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
          <i class="fas fa-lock mr-1"></i>Password
        </label>
        <input type="password" id="password" name="password" required
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 @error('password') border-red-500 @enderror"
          placeholder="Create a password">
        @error('password')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
          <i class="fas fa-lock mr-1"></i>Confirm Password
        </label>
        <input type="password" id="password_confirmation" name="password_confirmation" required
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500"
          placeholder="Confirm your password">
      </div>

      <button type="submit"
        class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3 rounded-lg shadow-md transition duration-200">
        <i class="fas fa-user-plus mr-1"></i> Register
      </button>

      <hr class="my-6 border-gray-300" />

      <div class="text-center text-sm">
        <span class="text-gray-700">Already have an account?</span>
        <a href="/login" class="text-green-700 hover:underline font-medium ml-1">Login here</a>
      </div>
    </form>
  </div>
</body>
</html>

