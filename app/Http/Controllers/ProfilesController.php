<?php

namespace App\Http\Controllers;

use App\Models\Profiles;
use Illuminate\Http\Request;

class ProfilesController extends Controller {
    public function dashboard(Request $request) {
        $user = Profiles::findOrFail($request->cookie('profile_id'));
        $photo = $user->photos()->whereNotNull('profile_photo_path')->latest()->first();
        $cover = $user->photos()->whereNotNull('cover_photo_path')->latest()->first();
        $media = $user->grids;

        // count total posts for each user
        $count = $user->grids()->count('path_to_file');

        // get image/video counts for each user
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'bmp', 'tif', 'tiff', 'svg'];
        $videoExtensions = ['mp4', 'mov', 'webm', 'mkv', 'avi', 'm4v', '3gp', 'ogv', 'mpeg', 'mpg'];

        $mediaCounts = [
            'image_count' => $media->filter(fn ($item) => in_array(
                strtolower(pathinfo((string) $item->path_to_file, PATHINFO_EXTENSION)),
                $imageExtensions,
                true,
            ))->count(),
            'video_count' => $media->filter(fn ($item) => in_array(
                strtolower(pathinfo((string) $item->path_to_file, PATHINFO_EXTENSION)),
                $videoExtensions,
                true,
            ))->count(),
        ];

        return view('dashboard', compact('user', 'photo', 'cover', 'media', 'mediaCounts'))->with('count', $count);
    }
}
