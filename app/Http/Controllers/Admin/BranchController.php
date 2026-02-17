<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BranchController extends Controller
{
    /**
     * Display a listing of all branches.
     */
    public function index()
    {
        $branches = Branch::withCount('images')->with('images')->get();
        $totalUploads = BranchImage::count();

        return view('admin.branches.index', compact('branches', 'totalUploads'));
    }

    /**
     * Show the form for creating a new branch.
     */
    public function create()
    {
        return view('admin.branches.create');
    }

    /**
     * Store a newly created branch in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'branch_code' => 'required|string|unique:branches|max:50',
            'branch_name' => 'nullable|string|max:255'
        ]);

        Branch::create([
            'branch_code' => strtoupper($request->branch_code), // Store in uppercase
            'branch_name' => $request->branch_name
        ]);

        return redirect()->route('admin.branches.index')
            ->with('success', 'Branch added successfully.');
    }

    /**
     * Display the specified branch with its images.
     */
    public function show($id)
    {
        $branch = Branch::with('images')->findOrFail($id);
        return view('admin.branches.show', compact('branch'));
    }

    /**
     * Show the form for editing the specified branch.
     */
    public function edit($id)
    {
        $branch = Branch::findOrFail($id);
        return view('admin.branches.edit', compact('branch'));
    }

    /**
     * Update the specified branch in storage.
     */
    public function update(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);

        $request->validate([
            'branch_code' => 'required|string|max:50|unique:branches,branch_code,' . $id,
            'branch_name' => 'nullable|string|max:255'
        ]);

        $branch->update([
            'branch_code' => strtoupper($request->branch_code),
            'branch_name' => $request->branch_name
        ]);

        return redirect()->route('admin.branches.index')
            ->with('success', 'Branch updated successfully.');
    }

    /**
     * Remove the specified branch and all its images.
     */
    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);

        // Delete all images from storage
        foreach ($branch->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        // Delete branch (images will be deleted via cascade)
        $branch->delete();

        return redirect()->route('admin.branches.index')
            ->with('success', 'Branch deleted successfully.');
    }

    /**
     * Delete a single image from a branch.
     */
    public function deleteImage($id)
    {
        $image = BranchImage::findOrFail($id);

        // Delete file from storage
        Storage::disk('public')->delete($image->image_path);

        // Delete record
        $image->delete();

        return back()->with('success', 'Image deleted successfully.');
    }

    /**
     * Bulk delete images from a branch.
     */
    public function bulkDeleteImages(Request $request)
    {
        $request->validate([
            'image_ids' => 'required|array',
            'image_ids.*' => 'exists:branch_images,id'
        ]);

        $images = BranchImage::whereIn('id', $request->image_ids)->get();

        foreach ($images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        return back()->with('success', count($images) . ' images deleted successfully.');
    }

    /**
     * Get branch statistics.
     */
    public function statistics()
    {
        $stats = [
            'total_branches' => Branch::count(),
            'total_images' => BranchImage::count(),
            'branches_with_images' => Branch::has('images')->count(),
            'branches_without_images' => Branch::doesntHave('images')->count(),
            'max_uploaded_branches' => Branch::withCount('images')
                ->having('images_count', '=', 5)
                ->count(),
            'recent_uploads' => BranchImage::with('branch')
                ->latest()
                ->take(10)
                ->get()
        ];

        return view('admin.branches.statistics', compact('stats'));
    }

    /**
     * Export branches data.
     */
    public function export()
    {
        $branches = Branch::withCount('images')->get();

        $filename = "branches-export-" . date('Y-m-d') . ".csv";
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Add headers
        fputcsv($handle, ['Branch Code', 'Branch Name', 'Images Count', 'Created At']);

        // Add data
        foreach ($branches as $branch) {
            fputcsv($handle, [
                $branch->branch_code,
                $branch->branch_name ?? 'N/A',
                $branch->images_count,
                $branch->created_at->format('Y-m-d H:i:s')
            ]);
        }

        fclose($handle);
        exit;
    }
}
