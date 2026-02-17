@extends('layouts.guest')

@section('title', 'Axis Max Life - Photo Upload')

@section('content')
<div class="mb-4 text-center">
  <h2 class="text-2xl font-bold">Axis Max Life</h2>
  <p class="text-gray-600">Photo Upload Portal</p>
</div>

@if(session('error'))
<div class="mb-4 font-medium text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">
  {{ session('error') }}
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

<form method="POST" action="{{ route('upload.verify') }}">
  @csrf

  <div class="mb-4">
    <label for="branch_code" class="block font-medium text-sm text-gray-700 mb-1">Enter Branch Code</label>
    <input id="branch_code" type="text" name="branch_code" value="{{ old('branch_code') }}"
      class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2"
      required autofocus />
  </div>

  <div class="flex items-center justify-end mt-6">
    <button type="submit"
      class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full sm:w-auto">
      Verify & Continue
    </button>
  </div>
</form>

<div class="mt-6 text-center text-sm text-gray-600">
  <p>Please enter your branch code to start uploading photos</p>
  <p class="mt-2 font-medium text-indigo-600">Maximum 5 images per branch | Max 5MB per image</p>
</div>
@endsection