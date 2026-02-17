<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class BranchUploadController extends Controller
{
    public function index()
    {
        return view('upload.index');
    }

    public function verifyBranch(Request $request)
    {
        $request->validate([
            'branch_code' => 'required|string'
        ]);

        $branch = Branch::where('branch_code', $request->branch_code)->first();

        if (!$branch) {
            return back()->with('error', 'Invalid branch code. Please check and try again.');
        }

        return redirect()->route('upload.form', $branch->branch_code);
    }

    public function showUploadForm($branchCode)
    {
        $branch = Branch::where('branch_code', $branchCode)->firstOrFail();

        if (!$branch->canUploadMore()) {
            return redirect()->route('upload.index')
                ->with('error', 'This branch has already uploaded maximum 5 images.');
        }

        return view('upload.form', compact('branch'));
    }

    public function uploadImages(Request $request, $branchCode)
    {
        $branch = Branch::where('branch_code', $branchCode)->firstOrFail();

        $request->validate([
            'images' => 'required|array|max:' . $branch->remaining_slots,
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $uploadedCount = 0;

        foreach ($request->file('images') as $image) {
            if ($branch->canUploadMore()) {
                // Store original image
                $originalPath = $image->store('branch-images/' . $branchCode, 'public');

                // Create thumbnail directory if it doesn't exist
                $thumbnailDir = 'branch-images/' . $branchCode . '/thumbnails';
                if (!Storage::disk('public')->exists($thumbnailDir)) {
                    Storage::disk('public')->makeDirectory($thumbnailDir);
                }

                // Create thumbnail
                $thumbnailPath = $thumbnailDir . '/' . $image->hashName();

                try {
                    // Create thumbnail using Intervention Image
                    $thumbnail = Image::read($image->getRealPath());
                    $thumbnail->scaleDown(width: 150, height: 150);

                    // Save thumbnail
                    Storage::disk('public')->put($thumbnailPath, (string) $thumbnail->encode());

                    BranchImage::create([
                        'branch_id' => $branch->id,
                        'image_path' => $originalPath,
                        'thumbnail_path' => $thumbnailPath,
                        'original_name' => $image->getClientOriginalName(),
                        'file_size' => $image->getSize(),
                    ]);

                    $uploadedCount++;
                } catch (\Exception $e) {
                    // If thumbnail creation fails, still save the image but without thumbnail
                    BranchImage::create([
                        'branch_id' => $branch->id,
                        'image_path' => $originalPath,
                        'thumbnail_path' => null,
                        'original_name' => $image->getClientOriginalName(),
                        'file_size' => $image->getSize(),
                    ]);

                    $uploadedCount++;

                    // Log the error
                    \Log::error('Thumbnail creation failed: ' . $e->getMessage());
                }
            }
        }

        return redirect()->route('upload.success', $branchCode)
            ->with('success', "Successfully uploaded {$uploadedCount} images.");
    }

    public function success($branchCode)
    {
        $branch = Branch::where('branch_code', $branchCode)->firstOrFail();
        return view('upload.success', compact('branch'));
    }
}
