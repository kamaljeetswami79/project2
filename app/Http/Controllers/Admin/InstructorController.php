<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Instructor;

class InstructorController extends Controller
{
    public function index()
    {
        $data = Instructor::orderBy('id', 'DESC')->get();
        return view('admin.instructor.index', compact('data'));
    }

    public function create()
    {
        return view('admin.instructor.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $instructor = new Instructor();
        $instructor->name = $request->name;
        $instructor->designation = $request->designation;
        $instructor->experience = $request->experience;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/instructor'), $filename);
            $instructor->image = 'uploads/instructor/' . $filename;
        }

        $instructor->save();

        return redirect()->route('admin.instructor')->with('success', 'Instructor added successfully');
    }

    public function edit($id)
    {
        $instructor = Instructor::findOrFail($id);
        return view('admin.instructor.edit', compact('instructor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $instructor = Instructor::findOrFail($id);
        $instructor->name = $request->name;
        $instructor->designation = $request->designation;
        $instructor->experience = $request->experience;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($instructor->image && file_exists(public_path($instructor->image))) {
                @unlink(public_path($instructor->image));
            }
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/instructor'), $filename);
            $instructor->image = 'uploads/instructor/' . $filename;
        }

        $instructor->save();

        return redirect()->route('admin.instructor')->with('success', 'Instructor updated successfully');
    }

    public function changeStatus(Request $request)
    {
        $instructor = Instructor::find($request->id);
        if ($instructor) {
            $instructor->status = $request->status;
            $instructor->save();
            return response()->json([
                'success' => true,
                'message' => 'Status changed successfully.',
                'status' => $instructor->status
            ]);
        }
        return response()->json(['success' => false, 'message' => 'Instructor not found'], 404);
    }
}
