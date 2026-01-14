<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index()
    {
        $data = Course::orderBy('id', 'DESC')->get();
        return view('admin.course.index', compact('data'));
    }

    public function create()
    {
        return view('admin.course.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $course = new Course();
        $course->title = $request->title;
        $course->slug = Str::slug($request->title);
        $course->description = $request->description;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/course'), $filename);
            $course->image = 'uploads/course/' . $filename;
        }

        $course->save();

        return redirect()->route('admin.course')->with('success', 'Course added successfully');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('admin.course.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $course = Course::findOrFail($id);
        $course->title = $request->title;
        $course->slug = Str::slug($request->title);
        $course->description = $request->description;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($course->image && file_exists(public_path($course->image))) {
                @unlink(public_path($course->image));
            }
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/course'), $filename);
            $course->image = 'uploads/course/' . $filename;
        }

        $course->save();

        return redirect()->route('admin.course')->with('success', 'Course updated successfully');
    }

    public function changeStatus(Request $request)
    {
        $course = Course::find($request->id);
        if ($course) {
            $course->status = $request->status;
            $course->save();
            return response()->json([
                'success' => true,
                'message' => 'Status changed successfully.',
                'status' => $course->status
            ]);
        }
        return response()->json(['success' => false, 'message' => 'Course not found'], 404);
    }
}
