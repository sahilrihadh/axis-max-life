<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchImage;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_branches' => Branch::count(),
            'total_images' => BranchImage::count(),
            'active_branches' => Branch::has('images')->count(),
            'total_uploads_today' => BranchImage::whereDate('created_at', today())->count(),
        ];

        $recentUploads = BranchImage::with('branch')
            ->latest()
            ->take(15) // Increased to 15
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUploads'));
    }

    /**
     * Get chart data for dashboard.
     */
    public function getChartData()
    {
        $days = 7;
        $data = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = BranchImage::whereDate('created_at', $date)->count();

            $data['labels'][] = $date->format('D');
            $data['values'][] = $count;
        }

        return response()->json($data);
    }

    /**
     * Search branches.
     */
    public function search(Request $request)
    {
        $query = $request->get('query');

        $branches = Branch::where('branch_code', 'LIKE', "%{$query}%")
            ->orWhere('branch_name', 'LIKE', "%{$query}%")
            ->withCount('images')
            ->limit(10)
            ->get();

        return response()->json($branches);
    }
}
