<?php

namespace App\Http\Controllers;

use Carbon\Carbon;

use App\Models\ContactQuery;
use App\Models\Category;

use Illuminate\Support\Str;

use Illuminate\Http\Request;

use Yajra\DataTables\DataTables;

class QueryController extends Controller
{
    public function index(Request $request){

        if($request->ajax()){

            $data = ContactQuery::orderBy('id','DESC')->get();

            return DataTables::of($data)

            ->addIndexColumn()

            ->setRowId('id')
            ->editColumn('subject',function($data){

                return $data->subject ?? '-';

            })
            ->editColumn('country',function($data){

                return $data->country ?? '-';

            })

            ->editColumn('created_at',function($data){

                return \Carbon\Carbon::parse($data->created_at)->format('d M, Y');

            })

            // ->addColumn('action', function ($data) {

            //     return '
            //     <span>

            //         <button class="text-danger font-weight-bold text-xs ms-2 delete-button btn"

            //             data-bs-toggle="tooltip" data-bs-title="Delete item" data-model="trip" data-id="'.$data->id .'">

            //             <svg width="14" height="14" viewBox="0 0 24 24" fill="none"

            //                 xmlns="http://www.w3.org/2000/svg">

            //                 <path d="M3 6h18" stroke="#DC3545" stroke-width="2" stroke-linecap="round"/>

            //                 <path d="M8 6v14c0 .55.45 1 1 1h6c.55 0 1-.45 1-1V6M10 11v6M14 11v6" 

            //                     stroke="#DC3545" stroke-width="2" stroke-linecap="round"/>

            //                 <path d="M9 6V4c0-.55.45-1 1-1h4c.55 0 1 .45 1 1v2" 

            //                     stroke="#DC3545" stroke-width="2" stroke-linecap="round"/>

            //             </svg>

            //         </button>

            //     </span>

            //     ';

            // })

            ->rawColumns(['action','status'])

            ->make(true);

        }

        return view('query.index');

    }

}
