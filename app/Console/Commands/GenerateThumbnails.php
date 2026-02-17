<?php

namespace App\Console\Commands;

use App\Models\BranchImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class GenerateThumbnails extends Command
{
    protected $signature = 'images:generate-thumbnails';
    protected $description = 'Generate thumbnails for existing images';

    public function handle()
    {
        $images = BranchImage::whereNull('thumbnail_path')->get();

        $this->info("Found {$images->count()} images without thumbnails");

        $bar = $this->output->createProgressBar($images->count());

        foreach ($images as $image) {
            try {
                $fullPath = Storage::disk('public')->path($image->image_path);

                if (file_exists($fullPath)) {
                    // Generate thumbnail path
                    $pathInfo = pathinfo($image->image_path);
                    $thumbnailPath = $pathInfo['dirname'] . '/thumbnails/' . $pathInfo['basename'];

                    // Create thumbnail
                    $thumbnail = Image::read($fullPath);
                    $thumbnail->scaleDown(width: 150, height: 150);

                    // Save thumbnail
                    Storage::disk('public')->put($thumbnailPath, (string) $thumbnail->encode());

                    // Update database
                    $image->update(['thumbnail_path' => $thumbnailPath]);
                }
            } catch (\Exception $e) {
                $this->error("Failed to process image ID {$image->id}: " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Thumbnail generation completed!');
    }
}
