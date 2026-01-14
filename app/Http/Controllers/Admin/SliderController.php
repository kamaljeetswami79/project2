<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;

class SliderController extends Controller
{
    public function index()
    {
        $data = Slider::orderBy('id', 'DESC')->get();
        return view('admin.slider.index', compact('data'));
    }

    public function create()
    {
        return view('admin.slider.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $slider = new Slider();
        $slider->sub_title = $request->sub_title;
        $slider->title = $request->title;
        $slider->description = $request->description;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/slider'), $filename);
            $slider->image = 'uploads/slider/' . $filename;
        }

        $slider->save();

        return redirect()->route('admin.slider')->with('success', 'Slider added successfully');
    }

    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return view('admin.slider.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $slider = Slider::findOrFail($id);
        $slider->sub_title = $request->sub_title;
        $slider->title = $request->title;
        $slider->description = $request->description;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if (file_exists(public_path($slider->image))) {
                @unlink(public_path($slider->image));
            }
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/slider'), $filename);
            $slider->image = 'uploads/slider/' . $filename;
        }

        $slider->save();

        return redirect()->route('admin.slider')->with('success', 'Slider updated successfully');
    }

    public function changeStatus(Request $request)
    {
        $slider = Slider::find($request->id);
        if ($slider) {
            $slider->status = $request->status;
            $slider->save();
            return response()->json([
                'success' => true,
                'message' => 'Status changed successfully.',
                'status' => $slider->status
            ]);
        }
        return response()->json(['success' => false, 'message' => 'Slider not found'], 404);
    }
}
