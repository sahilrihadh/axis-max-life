@extends('layouts.app')

@section('title', 'Dashboard - Axis Max Life Admin')

@section('content')
<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Welcome to Admin Dashboard</h2>
        <p class="text-gray-600 mb-6">Manage branches and view uploads from the Branches section.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="bg-indigo-50 p-6 rounded-lg border border-indigo-100">
            <h3 class="text-lg font-semibold text-indigo-800 mb-3">Quick Links</h3>
            <ul class="space-y-2">
              <li>
                <a href="{{ route('admin.branches.index') }}"
                  class="text-indigo-600 hover:text-indigo-900 hover:underline flex items-center">
                  <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                  </svg>
                  View All Branches
                </a>
              </li>
              <li>
                <a href="{{ route('admin.branches.create') }}"
                  class="text-indigo-600 hover:text-indigo-900 hover:underline flex items-center">
                  <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                  </svg>
                  Add New Branch
                </a>
              </li>
            </ul>
          </div>

          <div class="bg-green-50 p-6 rounded-lg border border-green-100">
            <h3 class="text-lg font-semibold text-green-800 mb-2">Total Uploads</h3>
            <p class="text-4xl font-bold text-green-600">{{ App\Models\BranchImage::count() }}</p>
            <p class="text-sm text-green-600 mt-1">Images uploaded across all branches</p>
          </div>

          <div class="bg-blue-50 p-6 rounded-lg border border-blue-100">
            <h3 class="text-lg font-semibold text-blue-800 mb-2">Active Branches</h3>
            <p class="text-4xl font-bold text-blue-600">{{ App\Models\Branch::count() }}</p>
            <p class="text-sm text-blue-600 mt-1">Total registered branches</p>
          </div>
        </div>

        <!-- Recent Activity (Optional) -->
        <div class="mt-8">
          <h3 class="text-lg font-semibold text-gray-700 mb-4">Recent Uploads</h3>
          @php
          $recentUploads = App\Models\BranchImage::with('branch')
          ->latest()
          ->take(5)
          ->get();
          @endphp

          @if($recentUploads->isNotEmpty())
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Branch</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Uploaded</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                @foreach($recentUploads as $upload)
                <tr>
                  <td class="px-6 py-4 whitespace-nowrap">{{ $upload->branch->branch_code }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">{{ $upload->original_name }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">{{ $upload->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @else
          <p class="text-gray-500">No uploads yet.</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection