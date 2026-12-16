<?php

namespace App\Http\Controllers;

use App\Models\Grids;
use App\Models\Profiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GridsController extends Controller {
    public function upload(Request $request, int $id) {

        $user = Profiles::find($id);


        // 1. validate media requests
        $validated = $request->validate([
            'media' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,gif,webp,bmp,mp4,mov,avi,mkv,webm,m4v,3gp',
                'max:51200'
            ],
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
        ]);

        // 2. save media to disk
        $file = $request->file('media');
        $filename = $validated['title'] . '.' . $file->extension();
        $directory = 'users/' . $user->__get('username') . '/grid/';
        $filePath = $directory . $filename;
        $file->storeAs($directory, $filename, 'public');

        // 3. store media/title/description in database
        Grids::create([
            'profiles_id' => $id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'path_to_file' => $filePath,
        ]);

        // 4. return back to dasboard
        return back()->with('success', 'Media uploaded successfully');
    }

    public function destroy(Grids $grids, int $id)
    {
        // find the image id from table
        $media = $grids->find($id);

        // delete image from storage disk
        $filename = $media->__get('path_to_file');
        Storage::disk('public')->delete($filename);

        // delete image from database
        $media->delete();
        return back();
    }
}
