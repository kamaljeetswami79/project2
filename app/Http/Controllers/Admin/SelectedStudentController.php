<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SelectedStudent;

class SelectedStudentController extends Controller
{
    public function index()
    {
        $data = SelectedStudent::orderBy('id', 'DESC')->get();
        return view('admin.selected_student.index', compact('data'));
    }

    public function create()
    {
        return view('admin.selected_student.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $student = new SelectedStudent();
        $student->name = $request->name;
        $student->fathers_name = $request->fathers_name;
        $student->location_name = $request->location_name;
        $student->selected_for = $request->selected_for;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/selected_student'), $filename);
            $student->image = 'uploads/selected_student/' . $filename;
        }

        $student->save();

        return redirect()->route('admin.selected-student')->with('success', 'Student added successfully');
    }

    public function edit($id)
    {
        $student = SelectedStudent::findOrFail($id);
        return view('admin.selected_student.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $student = SelectedStudent::findOrFail($id);
        $student->name = $request->name;
        $student->fathers_name = $request->fathers_name;
        $student->location_name = $request->location_name;
        $student->selected_for = $request->selected_for;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($student->image && file_exists(public_path($student->image))) {
                @unlink(public_path($student->image));
            }
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/selected_student'), $filename);
            $student->image = 'uploads/selected_student/' . $filename;
        }

        $student->save();

        return redirect()->route('admin.selected-student')->with('success', 'Student updated successfully');
    }

    public function changeStatus(Request $request)
    {
        $student = SelectedStudent::find($request->id);
        if ($student) {
            $student->status = $request->status;
            $student->save();
            return response()->json([
                'success' => true,
                'message' => 'Status changed successfully.',
                'status' => $student->status
            ]);
        }
        return response()->json(['success' => false, 'message' => 'Student not found'], 404);
    }
}
