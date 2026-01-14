<?php



namespace App\Http\Controllers\Admin;



use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Blog;

use Yajra\DataTables\DataTables;

use Carbon\Carbon;

use Illuminate\Support\Str;



class BlogController extends Controller

{

    public function index(Request $request){

        if($request->ajax()){

            $rooms = Blog::orderBy('id','DESC')->get();

            return DataTables::of($rooms)

            ->addIndexColumn()

            ->editColumn('category',function($room){

                return strtoupper($room->category);

            })

            ->addColumn('latest', function ($room) {

                $isChecked = $room->latest ? 'checked' : '';

                $labelText = $room->latest ? 'Hide' : 'Show';



                return '

                    <div class="form-check form-switch">

                        <input class="form-check-input latest-switch" type="checkbox" role="switch"

                            id="latestSwitch_' . $room->id . '"

                            data-id="' . $room->id . '" ' . $isChecked . '>

                        <label class="form-check-label" for="latestSwitch_' . $room->id . '">

                            ' . $labelText . '

                        </label>

                    </div>

                ';

            })

            ->addColumn('ground', function ($room) {

                $isChecked = $room->ground ? 'checked' : '';

                $labelText = $room->ground ? 'Hide' : 'Show';



                return '

                    <div class="form-check form-switch">

                        <input class="form-check-input ground-switch" type="checkbox" role="switch"

                            id="groundSwitch_' . $room->id . '"

                            data-id="' . $room->id . '" ' . $isChecked . '>

                        <label class="form-check-label" for="groundSwitch_' . $room->id . '">

                            ' . $labelText . '

                        </label>

                    </div>

                ';

            })

            ->addColumn('status', function ($room) {

                $isChecked = $room->status ? 'checked' : '';

                $labelText = $room->status ? 'Active' : 'Inactive';



                return '

                    <div class="form-check form-switch">

                        <input class="form-check-input status-switch" type="checkbox" role="switch"

                            id="statusSwitch_' . $room->id . '"

                            data-id="' . $room->id . '" ' . $isChecked . '>

                        <label class="form-check-label" for="statusSwitch_' . $room->id . '">

                            ' . $labelText . '

                        </label>

                    </div>

                ';

            })

            ->editColumn('created_at',function($room){

                return $room->created_at ? \Carbon\Carbon::parse($room->created_at)->format('d M, Y') : 'N/A';

            })

            ->editColumn('published_at',function($room){

                return $room->published_at ? \Carbon\Carbon::parse($room->published_at)->format('d M, Y') : 'N/A';

            })

            ->addColumn('action', function ($room) {



                $editUrl = route('admin.add-blog').'/'.base64_encode($room->id);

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

                        data-bs-toggle="tooltip" data-bs-title="Delete item" data-model="blog" data-id="'.$room->id .'">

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

            ->rawColumns(['action','status','latest','ground'])

            ->make(true);

        }

        return view('blog.index');

    }



    public function create($id = null){

        $decode_id = base64_decode($id);

        $check = Blog::where('id', $decode_id)->first();



        return view('blog.add', compact('check'));

    }



    public function store(Request $request){

        $request->all();

        // Validate incoming request

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => $request->id ? 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' : 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
        ]);

        // Create or Update Blog instance
        $blog = $request->id ? Blog::where('id', $request->id)->first() : new Blog();

        // Assign validated data to the blog object
        $blog->title = $validated['title'];
        $blog->slug = $validated['slug'];
        $blog->content = $validated['content'];
        $blog->author = $validated['author'] ?? null;
        $blog->meta_title = $validated['meta_title'] ?? null;
        $blog->meta_description = $validated['meta_description'] ?? null;
        $blog->meta_keywords = $validated['meta_keywords'] ?? null;
        $blog->published_at = $validated['published_at'] ? Carbon::parse($validated['published_at']) : null;

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($blog->image && file_exists(public_path($blog->image))) {
                @unlink(public_path($blog->image));
            }

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/blog'), $filename);
            $blog->image = 'uploads/blog/' . $filename;
        }

        // Save blog
        $blog->save();

        // Redirect or return success message
        return redirect()->route('admin.blogs')->with('success', 'Blog saved successfully!');



    }



    public function changeStatus(Request $request){

        $check = Blog::where('id',$request->id)->first();



        if($check){

            $check->status = $check->status == 1 ? 0 : 1;

            $check->save();

            return response()->json([

                'status'=>true,

                'message'=>'Invalid blog id',

                'new_status' => $check->status

            ],200);

        }else{

            return response()->json([

                'status'=>false,

                'message'=>'Invalid blog id',

            ],404);

        }

    }



    public function changeLatest(Request $request){

        $check = Blog::where('id',$request->id)->first();



        if($check->latest == '0'){

            $count = Blog::where('latest','1')->select('id')->count('id');

            if($count >= 3){

                return response()->json([

                    'status'=>false,

                    'message'=>"Latest blogs can't be more than three, please disable one of them",

                ],200);

            };

        }

        if($check){

            $check->latest = $check->latest == 1 ? 0 : 1;

            $check->save();

            return response()->json([

                'status'=>true,

                'message'=>'Invalid blog id',

                'new_status' => $check->latest

            ],200);

        }else{

            return response()->json([

                'status'=>false,

                'message'=>'Invalid blog id',

            ],404);

        }

    }



    public function changeGround(Request $request){

        $check = Blog::where('id',$request->id)->first();



        if($check->ground == '0'){

            $count = Blog::where('ground','1')->select('id')->count('id');

            if($count >= 3){

                return response()->json([

                    'status'=>false,

                    'message'=>"Ground blogs can't be more than three, please disable one of them",

                ],200);

            };

        }

        if($check){

            $check->ground = $check->ground == 1 ? 0 : 1;

            $check->save();

            return response()->json([

                'status'=>true,

                'message'=>'Invalid blog id',

                'new_status' => $check->ground

            ],200);

        }else{

            return response()->json([

                'status'=>false,

                'message'=>'Invalid blog id',

            ],404);

        }

    }

}

