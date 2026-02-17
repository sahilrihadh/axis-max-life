<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin Login - Axis Max Life</title>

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
      <h2 class="text-2xl font-bold text-center mb-6">Admin Login</h2>

      <!-- Session Status -->
      @if(session('status'))
      <div class="mb-4 font-medium text-sm text-green-600">
        {{ session('status') }}
      </div>
      @endif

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

      <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
          <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}"
            class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2"
            required autofocus />
        </div>

        <!-- Password -->
        <div class="mb-4">
          <label for="password" class="block font-medium text-sm text-gray-700 mb-1">Password</label>
          <input id="password" type="password" name="password"
            class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2"
            required />
        </div>

        <!-- Remember Me -->
        <div class="mb-4">
          <label for="remember" class="inline-flex items-center">
            <input id="remember" type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
            <span class="ml-2 text-sm text-gray-600">Remember me</span>
          </label>
        </div>

        <div class="flex items-center justify-end mt-4">
          <button type="submit"
            class="ml-3 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            Log in
          </button>
        </div>
      </form>

      <div class="text-center mt-4">
        <a href="{{ route('upload.index') }}" class="text-sm text-indigo-600 hover:underline">
          ← Back to Upload Portal
        </a>
      </div>
    </div>
  </div>
</body>

</html>