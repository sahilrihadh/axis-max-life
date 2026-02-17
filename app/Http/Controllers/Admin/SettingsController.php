<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Show settings page.
     */
    public function index()
    {
        $settings = [
            'max_images_per_branch' => config('app.max_images_per_branch', 5),
            'max_file_size' => config('app.max_file_size', 5120), // 5MB in KB
            'allowed_file_types' => config('app.allowed_file_types', 'jpeg,png,jpg,gif'),
            'storage_path' => config('filesystems.disks.public.root'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'max_images_per_branch' => 'required|integer|min:1|max:20',
            'max_file_size' => 'required|integer|min:1024|max:10240',
        ]);

        // Update .env or config file
        // This is simplified - in production you might want to store in database
        $this->updateEnvironmentFile([
            'MAX_IMAGES_PER_BRANCH' => $request->max_images_per_branch,
            'MAX_FILE_SIZE' => $request->max_file_size,
        ]);

        return back()->with('success', 'Settings updated successfully.');
    }

    /**
     * Clear all uploads.
     */
    public function clearAllUploads(Request $request)
    {
        if ($request->has('confirm') && $request->confirm === 'DELETE') {
            // Delete all images from storage
            $images = BranchImage::all();
            foreach ($images as $image) {
                Storage::disk('public')->delete($image->image_path);
            }

            // Delete all image records
            BranchImage::truncate();

            return redirect()->route('admin.settings')
                ->with('success', 'All uploads have been cleared.');
        }

        return back()->with('error', 'Please type DELETE to confirm.');
    }

    /**
     * Update environment file.
     */
    private function updateEnvironmentFile($data)
    {
        $envFile = base_path('.env');
        $content = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            if (strpos($content, $key) !== false) {
                $content = preg_replace("/{$key}=.*/", "{$key}={$value}", $content);
            } else {
                $content .= "\n{$key}={$value}";
            }
        }

        file_put_contents($envFile, $content);
    }
}
