<?php

namespace App\Http\Controllers;

use Carbon\Carbon;

use App\Models\Trips;
use App\Models\TripSection;

use Illuminate\Support\Str;

use Illuminate\Http\Request;

use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Cache;

class TripSectionController extends Controller
{
    public function index(Request $request,$id){

        $decode_id = base64_decode($id);

        $section = Trips::where('id',$decode_id)->first();

        if(!$section){
           return redirect()->back()->withErrors(['error'=>'Invalid trip selected!']);
        }

        if($request->ajax()){

            $data = TripSection::where('trip_id',$section->id)->orderBy('position','ASC')->get();

            return DataTables::of($data)

            ->addIndexColumn()

            ->setRowId('id')

            ->editColumn('created_at',function($data){

                return \Carbon\Carbon::parse($data->created_at)->format('d M, Y');

            })

            ->addColumn('status', function ($data) {

                $isChecked = $data->status ? 'checked' : '';

                $labelText = $data->status ? 'Active' : 'Inactive';



                return '

                    <div class="form-check form-switch">

                        <input class="form-check-input status-switch" type="checkbox" role="switch"

                            id="statusSwitch_' . $data->id . '"

                            data-id="' . $data->id . '" ' . $isChecked . '>

                        <label class="form-check-label" for="statusSwitch_' . $data->id . '">

                            ' . $labelText . '

                        </label>

                    </div>

                ';

            })

            ->addColumn('action', function ($data) {


                $editUrl = route('admin.trip-form',['trip'=>$data->trip_id,'key'=>$data->key]).'/'.base64_encode($data->id);

                return '

                <span>

                    <a href="'.$editUrl.'" class="text-secondary font-weight-bold text-xs btn"

                        data-bs-toggle="tooltip" data-bs-title="Edit user">

                        <svg width="14" height="14" viewBox="0 0 15 16"

                            fill="none" xmlns="http://www.w3.org/2000/svg">

                            <path

                                d="M11.2201 2.02495C10.8292 1.63482 10.196 1.63545 9.80585 2.02636C9.41572 2.41727 9.41635 3.05044 9.80726 3.44057L11.2201 2.02495ZM12.5572 6.18502C12.9481 6.57516 13.5813 6.57453 13.9714 6.18362C14.3615 5.79271 14.3609 5.15954 13.97 4.7694L12.5572 6.18502ZM11.6803 1.56839L12.3867 2.2762L12.3867 2.27619L11.6803 1.56839ZM14.4302 4.31284L15.1367 5.02065L15.1367 5.02064L14.4302 4.31284ZM3.72198 15V16C3.98686 16 4.24091 15.8949 4.42839 15.7078L3.72198 15ZM0.999756 15H-0.000244141C-0.000244141 15.5523 0.447471 16 0.999756 16L0.999756 15ZM0.999756 12.2279L0.293346 11.5201C0.105383 11.7077 -0.000244141 11.9624 -0.000244141 12.2279H0.999756ZM9.80726 3.44057L12.5572 6.18502L13.97 4.7694L11.2201 2.02495L9.80726 3.44057ZM12.3867 2.27619C12.7557 1.90794 13.3549 1.90794 13.7238 2.27619L15.1367 0.860593C13.9869 -0.286864 12.1236 -0.286864 10.9739 0.860593L12.3867 2.27619ZM13.7238 2.27619C14.0917 2.64337 14.0917 3.23787 13.7238 3.60504L15.1367 5.02064C16.2875 3.8721 16.2875 2.00913 15.1367 0.860593L13.7238 2.27619ZM13.7238 3.60504L3.01557 14.2922L4.42839 15.7078L15.1367 5.02065L13.7238 3.60504ZM3.72198 14H0.999756V16H3.72198V14ZM1.99976 15V12.2279H-0.000244141V15H1.99976ZM1.70617 12.9357L12.3867 2.2762L10.9739 0.86059L0.293346 11.5201L1.70617 12.9357Z"

                                fill="#64748B" />

                        </svg>

                    </a>

                </span>

                <span>

                    <button class="text-danger font-weight-bold text-xs ms-2 delete-button btn"

                        data-bs-toggle="tooltip" data-bs-title="Delete item" data-model="tripsection" data-id="'.$data->id .'">

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"

                            xmlns="http://www.w3.org/2000/svg">

                            <path d="M3 6h18" stroke="#DC3545" stroke-width="2" stroke-linecap="round"/>

                            <path d="M8 6v14c0 .55.45 1 1 1h6c.55 0 1-.45 1-1V6M10 11v6M14 11v6" 

                                stroke="#DC3545" stroke-width="2" stroke-linecap="round"/>

                            <path d="M9 6V4c0-.55.45-1 1-1h4c.55 0 1 .45 1 1v2" 

                                stroke="#DC3545" stroke-width="2" stroke-linecap="round"/>

                        </svg>

                    </button>

                </span>

                ';

            })

            ->rawColumns(['action','status'])

            ->make(true);

        }

        return view('trip_section.index',compact('section'));

    }



    public function create($id){

        // $decode_id = base64_decode($id);

        return view('trip_section.add', compact('id'));

    }

    public function showForm($trip,$key,$id = null){

        $decode_id = base64_decode($id);

        $check = TripSection::where('id', $decode_id)
                    ->where('trip_id',$trip)
                    ->first();

        // if($check){
        //     $key = $check->key;
        // }

        $pagePath = 'trip_section.forms.'.$key;
        return view($pagePath,compact('check','trip','key'));
    }



    public function store(Request $request){
        // dd($request->all());

        if($request->key == 'hero'){
            $validated = $request->validate([
                'remember_name' => 'required|string|max:255',
                'title' => 'required|string|max:255',
                'sub_title' => 'required|string|max:255',
                'description' => 'required|string',
                'bg_image' => 'required|string|max:255',
            ]);
        }elseif($request->key == 'about'){
            $validated = $request->validate([
                'remember_name' => 'required|string|max:255',
                'title' => 'required|string|max:255',
                'sub_title' => 'required|string|max:255',
                'description' => 'required|string',
                'bg_image' => 'required|string|max:255',
            ]);
        }
        $lastPosition = TripSection::where('trip_id', $request->trip_id)
                        ->max('position');
        

        // $content = CmsContent::firstOrCreate(['key' => $key]);
        $section = $request->id ? TripSection::where('id',$request->id)->first() : new TripSection();

        $data = $request->except(['_token', 'remember_name','trip_id','key']);
        $section->key = $request->key;
        $section->trip_id = $request->trip_id;
        $section->remember_name = $request->remember_name;
        if ($request->id) {
            // EDIT case
            if (empty($section->position)) {
                $section->position = $lastPosition ? $lastPosition + 1 : 1;
            }
        } else {
            // CREATE case
            $section->position = $lastPosition ? $lastPosition + 1 : 1;
        }
        if($request->key == 'itenary' || $request->key == 'faq'){
            $data = [
                'sections' => array_values($request->sections ?? [])
            ];
        }
        // dd($data);
        $section->content =  $data;
        $section->save();
        // dd($section);
        Cache::forget('trip_sections');


        // Redirect or return success message

        return redirect()->route('admin.trip.section',['id'=>base64_encode($section->trip_id)])->with('success', 'CustomSection saved successfully!');
    }



    public function changeStatus(Request $request){

        $check = TripSection::where('id',$request->id)->first();



        if($check){

            $check->status = $check->status == 1 ? 0 : 1;

            $check->save();
            Cache::forget('trip_sections');

            return response()->json([

                'status'=>true,

                'message'=>'Status updated successfully',

                'new_status' => $check->status

            ],200);

        }else{

            return response()->json([

                'status'=>false,

                'message'=>'Invalid id',

            ],404);

        }

    }

    public function reorder(Request $request)
    {

        // dd($request->all());

        foreach ($request->order as $row) {

            // dd($row);

            
            TripSection::where('id', $row['id'])->where('trip_id',$request->section)->update(['position' => $row['position']]);

        }

        Cache::forget('trip_sections');




        return response()->json(['status' => true]);

    }
}
