<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\SelectedStudentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\TripsController;
use App\Http\Controllers\CustomController;
use App\Http\Controllers\TripSectionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\QueryController;
use App\Http\Controllers\PageController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/clear',function(){
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    // Artisan::call('storage:link');
    return "Cache cleared";
});
Route::get('link-str',function(){
    Artisan::call('storage:link');
    // Artisan::call('make:mail UserMail');
    
    // djoa ekmc avdu rhwh
    dd([
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size'),
        'memory_limit' => ini_get('memory_limit'),
    ]);

    return "Linked Successfully";
});

// Front route Start

Route::get('/', [Controller::class, 'home'])->name('home');
Route::get('/about', [Controller::class, 'about'])->name('about');
Route::get('/contact-us', [Controller::class, 'contact'])->name('contact');
Route::get('/blog/{slug?}', [Controller::class, 'blog'])->name('blog');
Route::get('/section/{slug}', [Controller::class, 'categorySection'])->name('section');
Route::get('/tour/{slug}', [Controller::class, 'tourSection'])->name('tour');
Route::post('/submit-query', [Controller::class, 'querySubmit'])->name('query.submit');
Route::post('/submitquery', [Controller::class, 'querySubmitCatcha'])->name('query.submit.captcha');
Route::get('/page/{slug}', [Controller::class, 'page'])->name('page');
Route::get('/course/{slug}', [Controller::class, 'courseDetail'])->name('course.show');

// Route::get('/courses', [HomeController::class,'courses'])->name('courses');
// Route::get('/team', [HomeController::class,'team'])->name('team');
// Route::get('/testimonial', [HomeController::class,'testimonial'])->name('testimonial');
// Route::get('/404', [HomeController::class,'not_found'])->name('404');
Route::get('/photo-gallery', [Controller::class, 'photoGallery'])->name('photo-gallery');
Route::get('/video-gallery', [Controller::class, 'videoGallery'])->name('video-gallery');




Route::get('/dashboard', [Controller::class, 'dashboard'])->name('dashboard')->middleware('auth');

Route::get('/tables', function () {
    return view('tables');
})->name('tables')->middleware('auth');



Route::get('/signin', [LoginController::class, 'create'])->middleware('guest')->name('signin');


Route::get('/sign-in', [LoginController::class, 'create'])
    ->middleware('guest')
    ->name('sign-in');

Route::post('/sign-in', [LoginController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/laravel-examples/user-profile', [ProfileController::class, 'index'])->name('users.profile')->middleware('auth');
Route::put('/laravel-examples/user-profile/update', [ProfileController::class, 'update'])->name('users.update')->middleware('auth');
Route::get('/laravel-examples/users-management', [UserController::class, 'index'])->name('users-management')->middleware('auth');

Route::group(['prefix'=>'admin','middleware'=>'auth', 'as' => 'admin.'],function(){

    Route::get('/trips',[TripsController::class,'index'])->name('trips');
    Route::get('/add-trips/{id?}',[TripsController::class,'create'])->name('add-trips');
    Route::post('/add-trips',[TripsController::class,'store'])->name('add-trips');
    Route::post('/change-trips-status',[TripsController::class,'changeStatus'])->name('trips.status');
    // Route::get('/add-trip-section/{id?}',[TripsController::class,'tripSection'])->name('add-trip-section');

    Route::get('/custom/{section}',[CustomController::class,'index'])->name('custom');
    Route::get('/add-custom/{section}',[CustomController::class,'create'])->name('add-custom');
    Route::get('/custom-form/{section}/{key}/{id?}',[CustomController::class,'showForm'])->name('custom-form');
    Route::post('/store-custom',[CustomController::class,'store'])->name('store-custom');
    Route::post('/change-custom-status',[CustomController::class,'changeStatus'])->name('homepage.custom');
    Route::post('/custom-reorder',[CustomController::class,'reorder'])->name('custom.reorder');

    Route::get('/trip-section/{id}',[TripSectionController::class,'index'])->name('trip.section');
    Route::get('/add-trip-section/{id}',[TripSectionController::class,'create'])->name('add-trip');
    Route::get('/trip-form/{trip?}/{key}/{id?}',[TripSectionController::class,'showForm'])->name('trip-form');
    Route::post('/store-trip-section',[TripSectionController::class,'store'])->name('store-trip-section');
    Route::post('/change-trip-section-status',[TripSectionController::class,'changeStatus'])->name('trip.section-status');
    Route::post('/trip-section-reorder',[TripSectionController::class,'reorder'])->name('trip.section.reorder');


    Route::get('/blogs',[BlogController::class,'index'])->name('blogs');
    Route::get('/add-blog/{id?}',[BlogController::class,'create'])->name('add-blog');
    Route::post('/add-blog',[BlogController::class,'store'])->name('add-blog');
    Route::post('/change-blog-status',[BlogController::class,'changeStatus'])->name('blog.status');

    Route::get('/category',[CategoryController::class,'index'])->name('category');
    Route::get('/add-category/{id?}',[CategoryController::class,'create'])->name('add-category');
    Route::post('/add-category',[CategoryController::class,'store'])->name('add-category');
    Route::post('/change-category-status',[CategoryController::class,'changeStatus'])->name('category.status');
    Route::get('/get-sub-category',[CategoryController::class,'getSubcat'])->name('get-sub-category');
    
    // CMS ROUTES
    Route::prefix('/cms/edit')->group(function() {

        Route::get('/homepage/edit', function () {
            return redirect()->route('admin.cms.homepage.who-we-are');
        })->name('cms.homepage.edit');
        Route::get('/homepage/who-we-are/edit', [CmsController::class, 'edit'])->name('cms.homepage.who-we-are');
        Route::get('/homepage/what-we-do/edit', [CmsController::class, 'edit'])->name('cms.homepage.what-we-do');
        Route::get('/homepage/banner/edit', [CmsController::class, 'edit'])->name('cms.homepage.banner');
        Route::get('/homepage/experinces/edit', [CmsController::class, 'edit'])->name('cms.homepage.experinces');
        Route::post('/homepage/{section}/update', [CmsController::class, 'update_new'])->name('cms.homepage.update');
    });

    Route::get('/queries',[QueryController::class,'index'])->name('queries');


    Route::get('/admin-setting',[UserController::class,'settings'])->name('admin-setting');
    Route::post('/settings-store', [UserController::class, 'storeSettings'])->name('settings.store');
    
    Route::get('/links',[UserController::class,'links'])->name('links');
    Route::post('/links-store',[UserController::class,'storeLinks'])->name('links.store');
    
    Route::post('/security-update', [UserController::class, 'updateSecurity'])->name('security.update');

    Route::get('/pages',[PageController::class,'index'])->name('pages');
    Route::get('/add-page/{id?}',[PageController::class,'create'])->name('add-page');
    Route::post('/add-page',[PageController::class,'store'])->name('add-page');

    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
    Route::get('/add-gallery', [GalleryController::class, 'create'])->name('add-gallery');
    Route::post('/store-gallery', [GalleryController::class, 'store'])->name('store-gallery');
    Route::post('/change-gallery-status', [GalleryController::class, 'changeStatus'])->name('gallery.status');

    Route::get('/slider', [SliderController::class, 'index'])->name('slider');
    Route::get('/add-slider', [SliderController::class, 'create'])->name('add-slider');
    Route::post('/store-slider', [SliderController::class, 'store'])->name('store-slider');
    Route::get('/edit-slider/{id}', [SliderController::class, 'edit'])->name('edit-slider');
    Route::post('/update-slider/{id}', [SliderController::class, 'update'])->name('update-slider');
    Route::post('/change-slider-status', [SliderController::class, 'changeStatus'])->name('slider.status');

    Route::get('/instructor', [InstructorController::class, 'index'])->name('instructor');
    Route::get('/add-instructor', [InstructorController::class, 'create'])->name('add-instructor');
    Route::post('/store-instructor', [InstructorController::class, 'store'])->name('store-instructor');
    Route::get('/edit-instructor/{id}', [InstructorController::class, 'edit'])->name('edit-instructor');
    Route::post('/update-instructor/{id}', [InstructorController::class, 'update'])->name('update-instructor');
    Route::post('/change-instructor-status', [InstructorController::class, 'changeStatus'])->name('instructor.status');

    Route::get('/selected-student', [SelectedStudentController::class, 'index'])->name('selected-student');
    Route::get('/add-selected-student', [SelectedStudentController::class, 'create'])->name('add-selected-student');
    Route::post('/store-selected-student', [SelectedStudentController::class, 'store'])->name('store-selected-student');
    Route::get('/edit-selected-student/{id}', [SelectedStudentController::class, 'edit'])->name('edit-selected-student');
    Route::post('/update-selected-student/{id}', [SelectedStudentController::class, 'update'])->name('update-selected-student');
    Route::post('/change-selected-student-status', [SelectedStudentController::class, 'changeStatus'])->name('selected-student.status');

    Route::get('/course', [CourseController::class, 'index'])->name('course');
    Route::get('/add-course', [CourseController::class, 'create'])->name('add-course');
    Route::post('/store-course', [CourseController::class, 'store'])->name('store-course');
    Route::get('/edit-course/{id}', [CourseController::class, 'edit'])->name('edit-course');
    Route::post('/update-course/{id}', [CourseController::class, 'update'])->name('update-course');
    Route::post('/change-course-status', [CourseController::class, 'changeStatus'])->name('course.status');

    // Student Routes
    Route::get('/student', [StudentController::class, 'index'])->name('student');
    Route::get('/add-student/{id?}', [StudentController::class, 'create'])->name('add-student');
    Route::post('/store-student', [StudentController::class, 'store'])->name('store-student');
    Route::post('/change-student-status', [StudentController::class, 'changeStatus'])->name('student.status');
    Route::post('/delete-student', [StudentController::class, 'destroy'])->name('delete-student');

    // Fee Routes
    Route::get('/fee', [FeeController::class, 'index'])->name('fee');
    Route::get('/add-fee', [FeeController::class, 'create'])->name('add-fee');
    Route::post('/store-fee', [FeeController::class, 'store'])->name('store-fee');
    Route::post('/delete-fee', [FeeController::class, 'destroy'])->name('delete-fee');
    Route::post('/get-student-fees', [FeeController::class, 'getStudentFees'])->name('get-student-fees');
    Route::get('/print-fee/{id}', [FeeController::class, 'printReceipt'])->name('print.fee');

});

Route::group(['prefix' => 'filemanager', 'middleware' => ['auth']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
});

// DELETE
Route::delete('/delete/{model}/{id}', [Controller::class, 'deleteItem'])->name('delete.item')->middleware('auth');
