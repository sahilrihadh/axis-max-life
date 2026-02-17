<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::withCount('images')->with('images')->get();
        $totalUploads = BranchImage::count();

        return view('admin.branches.index', compact('branches', 'totalUploads'));
    }

    public function create()
    {
        return view('admin.branches.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_code' => 'required|string|unique:branches',
            'branch_name' => 'nullable|string|max:255'
        ]);

        Branch::create($request->all());

        return redirect()->route('admin.branches.index')
            ->with('success', 'Branch added successfully.');
    }

    public function show($id)
    {
        $branch = Branch::with('images')->findOrFail($id);
        return view('admin.branches.show', compact('branch'));
    }

    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);

        // Delete all images from storage
        foreach ($branch->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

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

        // Delete original image from storage
        Storage::disk('public')->delete($image->image_path);

        // Delete thumbnail if exists
        if ($image->thumbnail_path) {
            Storage::disk('public')->delete($image->thumbnail_path);
        }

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
            // Delete original image
            Storage::disk('public')->delete($image->image_path);

            // Delete thumbnail if exists
            if ($image->thumbnail_path) {
                Storage::disk('public')->delete($image->thumbnail_path);
            }

            $image->delete();
        }

        return back()->with('success', count($images) . ' images deleted successfully.');
    }

    public function statistics()
    {
        $stats = [
            'total_branches' => Branch::count(),
            'total_images' => BranchImage::count(),
            'branches_with_images' => Branch::has('images')->count(),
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
}
