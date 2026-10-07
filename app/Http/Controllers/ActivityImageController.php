<?php

namespace App\Http\Controllers;

use App\Models\AboutUsContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ActivityImageController extends Controller
{
    /**
     * Upload one or more images for an activity page.
     * Stores files under storage/app/public/activity-images.
     */
    public function upload(Request $request)
    {
        $page = (string) $request->input('page');
        $section = (string) $request->input('section');

        // Video-enabled sections (e.g. the Video Gallery media page) also
        // accept short .mp4 clips; every other section stays image-only. The
        // flag lives in the page/section defaults so it is opt-in per page.
        $defaults = AboutUsContent::allPages()[$page]['sections'][$section]['defaults'] ?? [];
        $acceptsVideo = !empty($defaults['video']);

        $request->validate([
            'activity_images' => 'nullable|array|max:10',
            'activity_images.*' => $acceptsVideo
                ? 'file|mimes:png,jpg,jpeg,mp4|max:20480'
                : 'image|mimes:png,jpg,jpeg|max:100',
            'page' => 'required|string',
            'section' => 'required|string',
        ]);

        $images = [];
        if ($request->hasFile('activity_images')) {
            foreach ($request->file('activity_images') as $imageFile) {
                $images[] = $imageFile->store('activity-images', 'public');
            }
        }

        $existing = AboutUsContent::where('page', $page)
            ->where('section', $section)
            ->value('images');

        $existing = is_string($existing) ? json_decode($existing, true) : ($existing ?? []);

        $existing = is_array($existing) ? $existing : ([]);

        $merged = array_values(array_unique(array_merge($existing ?? [], $images)));

        AboutUsContent::updateOrCreate(
            ['page' => $page, 'section' => $section],
            ['images' => $merged]
        );

        return response()->json([
            'status' => 200,
            'message' => 'Image(s) uploaded successfully.',
            'images' => $merged,
        ]);
    }

    /**
     * Delete a single activity image by its storage path.
     * The path arrives in the request body (image_path) so the "/" inside
     * "activity-images/xxx.jpg" never has to survive URL-encoding.
     */
    public function delete(Request $request)
    {
        try {
            $path = (string) $request->input('image_path');
            if (!str_starts_with($path, 'activity-images/')) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Invalid image path.',
                ], 400);
            }

            Storage::disk('public')->delete($path);

            AboutUsContent::whereJsonContains('images', $path)
                ->get()
                ->each(function ($row) use ($path) {
                    $images = $row->images ?? [];
                    $images = array_values(array_filter($images, fn ($img) => $img !== $path));
                    $row->update(['images' => $images]);
                });

            return response()->json([
                'status' => 200,
                'message' => 'Image deleted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error deleting image: ' . $e->getMessage(),
            ], 500);
        }
    }
}
