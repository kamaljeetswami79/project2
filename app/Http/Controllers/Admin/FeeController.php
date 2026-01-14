<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Fee;
use App\Models\Student;
class FeeController extends Controller
{
    public function index()
    {
        $data = Fee::with('student')->orderBy('id', 'DESC')->get();
        return view('admin.fee.index', compact('data'));
    }

    public function create()
    {
        $students = Student::where('status', '1')->orderBy('name', 'ASC')->get();
        return view('admin.fee.add', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
        ]);

        $fee = new \App\Models\Fee();
        $fee->student_id = $request->student_id;
        $fee->amount = $request->amount;
        $fee->payment_date = $request->payment_date;
        $fee->remarks = $request->remarks;
        $fee->save();

        if ($request->has('print')) {
             return view('admin.fee.receipt', compact('fee'));
        }

        return redirect()->route('admin.fee')->with('success', 'Fee added successfully');
    }

    public function getStudentFees(Request $request)
    {
        $student_id = $request->student_id;
        $fees = Fee::where('student_id', $student_id)->orderBy('payment_date', 'DESC')->get();
        
        $html = '<table class="table table-bordered table-striped mt-3">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Remarks</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        if($fees->count() > 0){
            foreach ($fees as $fee) {
                $html .= '<tr>
                            <td>' . \Carbon\Carbon::parse($fee->payment_date)->format('d M, Y') . '</td>
                            <td>₹' . number_format($fee->amount, 2) . '</td>
                            <td>' . $fee->remarks . '</td>
                            <td><a href="'.route('admin.print.fee', $fee->id).'" target="_blank" class="btn btn-sm btn-dark"><i class="fa fa-print"></i> Print</a></td>
                          </tr>';
            }
        } else {
             $html .= '<tr><td colspan="4" class="text-center">No fee history found</td></tr>';
        }
        
        $html .= '</tbody></table>';

        return response()->json(['html' => $html]);
    }

    public function printReceipt($id)
    {
        $fee = Fee::findOrFail($id);
        return view('admin.fee.receipt', compact('fee'));
    }

    public function destroy(Request $request)
    {
        $fee = Fee::find($request->id);
        if ($fee) {
            $fee->delete();
            return response()->json(['status' => true, 'message' => 'Fee record deleted successfully']);
        }
        return response()->json(['status' => false, 'message' => 'Fee record not found']);
    }
}
