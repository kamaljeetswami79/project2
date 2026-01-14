<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $data = Gallery::orderBy('id', 'DESC')->get();
        return view('admin.gallery.index', compact('data'));
    }

    public function create()
    {
        return view('admin.gallery.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'file' => 'required', // Validate file presence
        ]);

        $gallery = new Gallery();
        $gallery->type = $request->type;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/gallery'), $filename);
            $gallery->file = 'uploads/gallery/' . $filename;
        }

        $gallery->save();

        return redirect()->route('admin.gallery')->with('success', 'Gallery item added successfully');
    }

    public function changeStatus(Request $request)
    {
        $gallery = Gallery::find($request->id);
        if ($gallery) {
            $gallery->status = $request->status;
            $gallery->save();
            return response()->json([
                'success' => true,
                'message' => 'Status changed successfully.',
                'status' => $gallery->status
            ]);
        }
        return response()->json(['success' => false, 'message' => 'Gallery item not found'], 404);
    }

   
}
