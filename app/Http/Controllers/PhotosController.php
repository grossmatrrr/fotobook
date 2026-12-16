<?php

namespace App\Http\Controllers;

use App\Models\Profiles;
use App\Models\Photos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;



class PhotosController extends Controller {
    public function profileImage(Request $request, int $id) {

        // get user
        $user = Profiles::find($id);


        // 1. validate request file
        $request->validate([
            'profile_picture' => [
                'required',
                'image', // Validates actual image MIME types (excludes SVG by default)
                'mimes:jpeg,png,jpg,webp', // Restricts to specific extensions
                'max:10240', // Max file size in kilobytes (2MB)
                Rule::dimensions()
                    ->minWidth(50)
                    ->minHeight(50)
                    /*->maxWidth(2000)
                    ->maxHeight(2000),*/
            ],
        ]);

        // 2. store file to disk
        $file = $request->file('profile_picture');
        $filename = 'profile' . '.' . $file->extension();
        $directory = 'users/' . $user->__get('username') . '/';
        $filePath = $directory . $filename;


        if (Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        } else {
            $file->storeAs($directory, $filename, 'public');
        }


        // 3. find existing profile_id in database or create one
        $profiles_id = Photos::firstOrCreate([
            'profiles_id' => $user->__get('id'),
        ]);


        // 4. update only profile picture only
        $profiles_id->update([
            'profile_photo_path' => $filePath
        ]);

        //5. redirect back to dashboard
        return back()->with('success', "Your profile picture is now looking good!");
    }


    public function coverImage(Request $request, int $id) {

        $user = Profiles::find($id);


        // 1. validate cover picture
        $request->validate([
            'cover_picture' => ['required', 'image'],
        ]);


        // 2. store file to disk (storage/public)
        $file = $request->file('cover_picture');
        $filename = 'cover' . '.' . $file->extension();
        $directory = 'users/' . $user->__get('username') . '/';
        $filePath = $directory . $filename;

        if(Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        } else {
            $file->storeAs($directory, $filename, 'public');
        }



        // 3. find existing profile_id or create one
        $profile_id = Photos::firstOrCreate([
            'profiles_id' => $id
        ]);


        // 4. update only cover picture column
        $profile_id->update([
            'cover_photo_path' => $filePath
        ]);


        // 5. redirect back to dashboard
        return back()->with('success', "Pheww... your cover photo is rock'n ");
    }
}
