<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $data = \App\Models\Student::with('course')->orderBy('id', 'DESC')->get();
        return view('admin.student.index', compact('data'));
    }

    public function create($id = null)
    {
        $check = null;
        if ($id) {
            $decode_id = base64_decode($id);
            $check = \App\Models\Student::find($decode_id);
        }
        $courses = \App\Models\Course::where('status', '1')->get();
        return view('admin.student.add', compact('check', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'course_id' => 'required|exists:courses,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'nullable|email|max:255',
        ]);

        $student = $request->id ? \App\Models\Student::find($request->id) : new \App\Models\Student();

        $student->name = $request->name;
        $student->email = $request->email;
        $student->mobile = $request->mobile;
        $student->address = $request->address;
        $student->course_id = $request->course_id;
        $student->dob = $request->dob;
        $student->father_name = $request->father_name;
        $student->mother_name = $request->mother_name;
        $student->adhar_number = $request->adhar_number;

        if ($request->hasFile('image')) {
            if ($student->image && file_exists(public_path($student->image))) {
                @unlink(public_path($student->image));
            }
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/student'), $filename);
            $student->image = 'uploads/student/' . $filename;
        }

        $student->save();

        return redirect()->route('admin.student')->with('success', 'Student saved successfully');
    }

    public function changeStatus(Request $request)
    {
        $student = \App\Models\Student::find($request->id);
        if ($student) {
            $student->status = $student->status == 1 ? 0 : 1;
            $student->save();
            return response()->json(['status' => true, 'message' => 'Status changed', 'new_status' => $student->status]);
        }
        return response()->json(['status' => false, 'message' => 'Student not found']);
    }

    public function destroy(Request $request)
    {
        $student = \App\Models\Student::find($request->id);
        if ($student) {
            if ($student->image && file_exists(public_path($student->image))) {
                @unlink(public_path($student->image));
            }
            $student->delete();
            return response()->json(['status' => true, 'message' => 'Student deleted successfully']);
        }
        return response()->json(['status' => false, 'message' => 'Student not found']);
    }
}
