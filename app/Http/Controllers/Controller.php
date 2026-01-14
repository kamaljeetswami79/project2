<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Blog;
use App\Mail\UserMail;
use App\Models\Slider;
use App\Models\Instructor;
use App\Models\SelectedStudent;
use App\Models\Course;
use App\Models\Company;
use App\Models\ContactQuery;
use App\Models\Category;
use App\Models\Trips;
use App\Models\Gallery;
use App\Models\TripSection;
use App\Models\CmsContent;
use App\Models\StaticPage;
use App\Models\CustomSection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Exceptions\ThrottleRequestsException;



class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function home(){
        $company = Company::first();
        $sections = Cache::remember('home_custom_sections', 60, function () {
            return CustomSection::where('section_for', 'home')
                ->where('status', '1')
                ->select('content', 'key')
                ->orderBy('position', 'ASC')
                ->get();
        });
        $blogs = Blog::where('status','1')->orderBy('id','DESC')->limit(4)->get();
        $gallery = Gallery::orderBy('id', 'DESC')->where('type', 'photo')->where('status', '1')->limit(4)->get();
        $sliders = Slider::where('status', '1')->orderBy('id', 'DESC')->get();
        $instructors = Instructor::where('status', '1')->orderBy('id', 'DESC')->get();
        $selected_students = SelectedStudent::where('status', '1')->orderBy('id', 'DESC')->get();
        $courses = Course::where('status', '1')->orderBy('id', 'DESC')->get();

        $data = compact('sections','blogs', 'gallery', 'sliders', 'instructors', 'selected_students', 'courses');
        return view('front.index', $data, compact('company'));
    }

    // public function about(){
    //     $sections = Cache::remember('about_custom_sections', 60, function () {
    //         return CustomSection::where('section_for', 'about')
    //             ->where('status', '1')
    //             ->select('content', 'key')
    //             ->orderBy('position', 'ASC')
    //             ->get();
    //     });

    //     $data = compact('sections','data');
    //     return view('front.about',$data);
    // }

    public function home_old(){
        $hero = CmsContent::where('key','homepage_who_we_are')->select('content')->first();
        $about = CmsContent::where('key','homepage_what_we_do')->select('content')->first();
        $banner = CmsContent::where('key','homepage_banner')->select('content')->first();
        $experiences = CmsContent::where('key','homepage_experinces')->select('content')->first();

        $trips = Trips::orderBy('id','DESC')->limit(4)->get();


        $data = compact('hero','about','banner','trips','experiences');
        return view('front.index',$data);
    }

    public function blog(Request $request, $slug = null)
    {
        $courses = Course::where('status', '1')->orderBy('id', 'DESC')->get();

        // 👉 Blog detail page
        if ($slug) {

            $data = Blog::where('slug', $slug)
                ->where('status', 1)
                ->firstOrFail();

            $related = Blog::where('status', 1)
                ->where('id', '!=', $data->id)
                ->orderBy('id', 'DESC')
                ->limit(3)
                ->get();

            return view('front.blog-detail', compact('data', 'related', 'courses'));
        }

        // 👉 Blog listing page (simple pagination, no search)
        $blogs = Blog::where('status', 1)
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('front.blog', compact('blogs', 'courses'));
    }


    public function about()
    {
        $data = Company::first();
        $instructors = Instructor::where('status', '1')->orderBy('id', 'DESC')->get();
        $courses = Course::where('status', '1')->orderBy('id', 'DESC')->get();
        return view('front.about',compact('data','instructors', 'courses'));
    }

    public function courseDetail($slug)
    {
        $course = Course::where('slug', $slug)->where('status', '1')->firstOrFail();
        $data = Company::first();
        $courses = Course::where('status', '1')->orderBy('id', 'DESC')->get();
        return view('front.course-detail', compact('course', 'data', 'courses'));
    }

    public function contact()
    {
         $courses = Course::where('status', '1')->orderBy('id', 'DESC')->get();
         return view('front.contact', compact('courses'));
    }

    public function dashboard(){
        return redirect()->route('admin.admin-setting');
    }
    
    public function deleteItem($model, $id)
    {
        // Dynamically get the model class
        if($model =='customsection'){
            $modelClass = 'App\\Models\\' . 'CustomSection';
        }elseif($model == 'tripsection'){
            $modelClass = 'App\\Models\\' . 'TripSection';
        }
        else{
            $modelClass = 'App\\Models\\' . ucfirst($model);
        }
        // dd($modelClass);
        // Check if the model class exists
        if (!class_exists($modelClass)) {
            return response()->json(['message' => 'Invalid model'], 400);
        }

        // if($modelClass == 'App\\Models\\Trip'){
        //     $check = Trip::where('id',$id)->first();
        //     if($check){
        //         Agenda::where('event_id',$check->event_id)->where('date',$check->date)->delete();
        //         return response()->json(['message' => 'Item deleted successfully!']);
        //     }else{
        //         return response()->json(['message' => 'Item not found'], 404);
        //     }
        // }
        // Find the item by id
        $item = $modelClass::find($id);

        // If the item does not exist
        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        // Delete the item
        $item->delete();

        // Return success response
        return response()->json(['message' => 'Item deleted successfully!']);
    }

    public function categorySection($slug){
        // $check = Category::where('slug',$slug)->with('allTrips')->first();
        $check = Category::where('slug', $slug)
                ->withCount('subcategories')
                ->firstOrFail();
        // dd($check->allTrips);
        if(!$check){
            abort(404);
        }else{
            if ($check->subcategories_count > 0) {

                // 🔹 Category HAS subcategories → load ONLY subcategories with ACTIVE trips
                $check->load([
                    'subcategories' => function ($q) {
                        $q->whereHas('trips', function ($t) {
                            $t->where('status', 1);
                        })
                        ->with([
                            'trips' => function ($t) {
                                $t->where('status', 1);
                            }
                        ]);
                    }
                ]);

            } else {

                // 🔹 Category has NO subcategories → load ONLY ACTIVE category trips
                $check->load([
                    'trips' => function ($q) {
                        $q->where('status', 1);
                    }
                ]);
            }
        
            $sections = CustomSection::where('section_for', $check->slug)
                ->where('status', '1')
                ->select('content', 'key')
                ->orderBy('position', 'ASC')
                ->get();

            $courses = Course::where('status', '1')->orderBy('id', 'DESC')->get();
            $data = compact('sections','check', 'courses');

            return view('front.category-section',$data);
        }
    }

    public function querySubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'msg' => 'required|string',
            // 'privacy_consent'=> 'required'
        ]);

         $key = 'contact-query:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) { // 3 attempts
            $seconds = RateLimiter::availableIn($key);
            // dd($seconds);

            return redirect()->back()->withErrors([
                'msg' => "Try again after {$seconds} seconds."
            ]);
        }

        RateLimiter::hit($key, 60);

        $save = new ContactQuery();
        $save->name = $request->name;
        $save->email = $request->email;
        $save->msg = $request->msg;
        $save->subject = $request->subject;
        $save->mobile = $request->phone;
        $save->save();

        RateLimiter::clear($key);


        return response()->json([
            'status' => true,
            'captcha' => false,
            'message' => 'Thank you! Our team will contact you shortly'
        ]);
    }
    
    public function querySubmitCatcha(Request $request)
    {
         //  Validation
        $validated = validator($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'msg' => 'required|string',
            'g-recaptcha-response' => 'required',
        ], [
            'g-recaptcha-response.required' => 'Please verify captcha!',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validated->errors()
            ], 422);
        }

        //  Rate limit
        $key = 'contact-query:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);

            return response()->json([
                'status' => false,
                'message' => "Try again after {$seconds} seconds."
            ], 429);
        }

        RateLimiter::hit($key, 60);

        //  Google reCAPTCHA verify
        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret'   => env('RECAPTCHA_SECRET'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]
        );

        if (!data_get($response->json(), 'success')) {
            return response()->json([
                'status' => false,
                'message' => 'Captcha verification failed'
            ], 422);
        }

        $save = new ContactQuery();
        $save->name = $request->name;
        $save->email = $request->email;
        $save->msg = $request->msg;
        // $save->country = $request->country; <-- Removed assignment
        $save->save();

        RateLimiter::clear($key);


        return response()->json([
            'status' => true,
            'captcha' => true,
            'message' => 'Thank you! Our team will contact you shortly'
        ]);
    }

    public function tourSection($slug){
        $check = Trips::where('slug',$slug)->select('id')->first();

        if(!$check){
            return redirect()->back()->withErros(['msg'=>'Invalid tour selected']);
        }

        $sections = TripSection::where('trip_id',$check->id)->get();

        $courses = Course::where('status', '1')->orderBy('id', 'DESC')->get();
        return view('front.trip',compact('sections', 'courses'));
    }

    public function page($slug){
        $data  = StaticPage::where('slug',$slug)->first();
        if(!$data){
            abort(404);
        }

        $courses = Course::where('status', '1')->orderBy('id', 'DESC')->get();
        return view('front.page',compact('data', 'courses'));
    }

    public function photoGallery(){
        $data = Gallery::where('type', 'photo')->orderBy('id', 'DESC')->get();
        $courses = Course::where('status', '1')->orderBy('id', 'DESC')->get();
        return view('front.gallery.photo', compact('data', 'courses'));
    }

    public function videoGallery(){
        $data = Gallery::where('type', 'video')->orderBy('id', 'DESC')->get();
        $courses = Course::where('status', '1')->orderBy('id', 'DESC')->get();
        return view('front.gallery.video', compact('data', 'courses'));
    }

}
