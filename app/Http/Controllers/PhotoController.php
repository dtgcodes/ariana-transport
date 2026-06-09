<?php

namespace App\Http\Controllers;

use App\Models\JobPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'photos.*'        => 'required|image|mimes:jpeg,png,jpg,webp|max:8192',
            'photoable_type'  => 'required|string',
            'photoable_id'    => 'required|integer',
            'photo_type'      => 'required|string|in:before,after,damage,container,delivery,general,vehicle',
            'caption'         => 'nullable|string|max:255',
        ]);

        $uploaded = 0;
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('photos/' . now()->format('Y/m'), 'public');
                JobPhoto::create([
                    'photoable_type' => $request->photoable_type,
                    'photoable_id'   => $request->photoable_id,
                    'photo_type'     => $request->photo_type,
                    'file_path'      => $path,
                    'file_name'      => $file->getClientOriginalName(),
                    'caption'        => $request->caption,
                    'uploaded_by'    => auth()->id(),
                ]);
                $uploaded++;
            }
        }

        return redirect()->back()->with('success', "$uploaded photo(s) uploaded successfully.");
    }

    public function destroy(JobPhoto $photo)
    {
        $photo->delete(); // boot() deletes the file
        return redirect()->back()->with('success', 'Photo deleted.');
    }
}
