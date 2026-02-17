<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin Registration - Axis Max Life</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

  <!-- Styles -->
  @vite(['resources/css/app.css'])
</head>

<body class="font-sans text-gray-900 antialiased">
  <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
    <div class="mb-4">
      <a href="/">
        <h1 class="text-3xl font-bold text-indigo-600">Axis Max Life Admin</h1>
      </a>
    </div>

    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
      <h2 class="text-2xl font-bold text-center mb-6">Create Admin Account</h2>

      @if($errors->any())
      <div class="mb-4">
        <div class="font-medium text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">
          <strong>Whoops! Something went wrong.</strong>
          <ul class="mt-2 list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
      @endif

      <form method="POST" action="{{ route('admin.register.submit') }}">
        @csrf

        <div class="mb-4">
          <label for="name" class="block font-medium text-sm text-gray-700 mb-1">Name</label>
          <input id="name" type="text" name="name" value="{{ old('name') }}"
            class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2"
            required autofocus />
        </div>

        <div class="mb-4">
          <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email Address</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}"
            class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2"
            required />
        </div>

        <div class="mb-4">
          <label for="password" class="block font-medium text-sm text-gray-700 mb-1">Password</label>
          <input id="password" type="password" name="password"
            class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2"
            required />
        </div>

        <div class="mb-4">
          <label for="password_confirmation" class="block font-medium text-sm text-gray-700 mb-1">Confirm Password</label>
          <input id="password_confirmation" type="password" name="password_confirmation"
            class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2"
            required />
        </div>

        <div class="mt-6">
          <button type="submit"
            class="w-full inline-flex items-center justify-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            Register
          </button>
        </div>
      </form>

      <div class="text-center mt-4">
        <a href="{{ route('admin.login') }}" class="text-sm text-indigo-600 hover:underline">
          Already have an account? Login
        </a>
      </div>
    </div>
  </div>
</body>

</html>