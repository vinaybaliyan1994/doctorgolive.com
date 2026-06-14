<?php


use App\Models\Module;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\MediaIconController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\admin\DoctorController;
use App\Http\Controllers\admin\ModuleController;
use App\Http\Controllers\admin\SliderController;
use App\Http\Controllers\frontend\HomePageController;
use App\Http\Controllers\admin\ModuleManagementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// command
Route::get('/solvefilemanagerError', function () {
    // delete directory
    if (file_exists(public_path('storage'))) {
        // $delete = File::deleteDirectory(public_path('storage'));
        return ('storage file already created manualy delete Storage folder first');
    } else {
        // create directory
        Artisan::call('storage:link');
        return "New Storage Creted Successfully..! Error Solved ";
    }
});

Route::get('/clear-cache-all', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    Artisan::call('optimize:clear');
    return ("All Cache Cleared ");
});

Auth::routes(['register' => false]);
Route::get('captcha/{config}', [CaptchaController::class, 'showCaptcha'])->name('captcha');

Route::post('get-otp', [LoginController::class, 'getOTP'])->name('get-otp');
Route::post('resendOTP', [LoginController::class, 'resendOTP'])->name('resendOTP');


/*
 * For : Auth Management
 * Created  date : 30:05:2023
 * Author : Munna Patel
 */
Route::controller(HomePageController::class)->group(function () {
    // GET routes
    Route::name('home.')->group(function () {
        Route::get('/', 'index')->name('index');
    });
    Route::name('doctor.')->group(function () {
        Route::get('doctors', 'doctors')->name('index');
        Route::get('doctor-details/{slug}', 'getDetails')->name('details');
        //Route::get('doctor/{cateegory}/{slug}', 'doctordetails')->name('cateegory');
        Route::get('/search-doctors', 'getLocations')->name('location');
        Route::get('/search-speciality', 'getLocalities')->name('speciality');
    });

    Route::get('why-doctor-golive', 'whyDoctorGolive')->name('why-doctor-golive');
    Route::get('about-us', 'aboutUs')->name('about-us');
    Route::get('contact-us', 'cantactUs')->name('contact-us');
    Route::get('thanks/{uuid}', 'thanks')->name('thanks');
    Route::get('post/{slug}', 'getBlogData')->name('blog.details');
    // POST routes
    Route::post('enquiry', 'enquiry')->name('enquiry');
});
Route::post('/book-appointment', [AppointmentController::class, 'bookAppointment'])->name('book.appointment');
Route::view('blogs', 'frontend.blogs')->name('blogs');

Route::get('/admin', [LoginController::class, "showLoginForm"]);
Route::get('/admin/login', [LoginController::class, "showLoginForm"]);
Route::post('/admin/auth/login', [LoginController::class, "showLoginForm"]);
Route::get('/logout', [LoginController::class, "logout"]);

Auth::routes();
// Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth']], function () {
//     \UniSharp\LaravelFilemanager\Lfm::routes();
// });
Route::group(['prefix' => 'admin', 'namespace' => 'admin', 'middleware' => ['auth', 'Checksession']], function () {
    //force change password
    Route::any('/profiles/edit/change-security/{uuid}', [UserController::class, "changePassword"])->name('user.changePassword');
    Route::group(['middleware' => ['check.password.age']], function () {
        // Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        Route::get('dashboard', [HomeController::class, 'index'])->name('dashboard');
        /*
         * For :  manage role through rolecontroller
         * Created  date : 30:05:2023
         * Author : Munna Patel
         */
        // RoleController::class;
        Route::get('/roles/list', [RoleController::class, "index"]);
        Route::any('/roles/permissions/{role_id}', [RoleController::class, "permissions"]);
        Route::any('/roles/status/{id}/{status}', [RoleController::class, "updateStatus"]);
        Route::any('/roles/edit/{role_id}', [RoleController::class, "edit"]);
        Route::any('/roles/add', [RoleController::class, "add"]);
        /* * User Management
         */

        Route::get('/', 'UserController@index');
        Route::get('/users/list', [UserController::class, "index"])->name('users.index');
        Route::any('/users/add', [UserController::class, "addUser"])->name('users.addUser');
        Route::any('/users/edit/{uuid}', [UserController::class, "editUser"])->name('users.editUser');
        Route::any('/profiles/edit/{uuid}', [UserController::class, "editProfile"])->name('user.profile');
        Route::any('/users/delete/{uuid}', [UserController::class, "delete"])->name('users.delete');
        Route::any('/users/update-status', [UserController::class, "updateStatus"])->name('users.updateStatus');

        /**
         * doctors
         */
        Route::get('/doctors/list', [DoctorController::class, 'index'])->name('doctors.index');
        Route::match(['GET', 'POST'], '/doctors/add', [DoctorController::class, 'add'])->name('doctors.add');
        Route::match(['GET', 'POST'], '/doctors/edit/{uuid}', [DoctorController::class, 'edit'])->name('doctors.edit');
        Route::delete('/doctors/delete/{uuid}', [DoctorController::class, 'delete'])->name('doctors.delete');
        Route::post('/doctors/update-status', [DoctorController::class, 'updateStatus'])->name('doctors.updateStatus');
        Route::post('doctors/import', [DoctorController::class, 'import'])->name('doctors.import');
        Route::get('doctors/download-sample', [DoctorController::class, 'downloadSample'])->name('doctors.downloadSample');
        /**
         * posts
         */
        // Dynamic Module Routes
        // Route::prefix('{module}')->where(['module' => 'blogs|pages|blog-categories|doctor-categories|blog-tags|locations'])->group(function () {
        //     Route::get('/list', [ModuleController::class, 'index'])->name('module.index');
        //     Route::match(['GET', 'POST'], '/add', [ModuleController::class, 'add'])->name('module.add');
        //     Route::match(['GET', 'POST'], '/edit/{uuid}', [ModuleController::class, 'edit'])->name('module.edit');
        //     Route::post('/delete/{uuid}', [ModuleController::class, 'delete'])->name('module.delete'); // POST fallback
        //     Route::post('/update-status', [ModuleController::class, 'updateStatus'])->name('module.updateStatus');
        //     Route::post('/ajax-update/{uuid}', [ModuleController::class, 'ajaxUpdate'])->name('module.ajaxUpdate');
        // });


        // Fetch active module names
        $activeModules = [];
        if (Schema::hasTable('modules')) {
            $activeModules = Module::where('is_active', 1)->pluck('name')->implode('|');
        }
        Route::prefix('{module}')->middleware('validate.module')->where(['module' => $activeModules ?: 'blogs'])->group(function () {
            Route::get('/list', [ModuleController::class, 'index'])->name('module.index');
            Route::match(['GET', 'POST'], '/add', [ModuleController::class, 'add'])->name('module.add');
            Route::match(['GET', 'POST'], '/edit/{uuid}', [ModuleController::class, 'edit'])->name('module.edit');
            Route::post('/delete/{uuid}', [ModuleController::class, 'delete'])->name('module.delete');
            Route::post('/update-status', [ModuleController::class, 'updateStatus'])->name('module.updateStatus');
            Route::post('/ajax-update/{uuid}', [ModuleController::class, 'ajaxUpdate'])->name('module.ajaxUpdate');
        });

        Route::prefix('modules')->group(function () {
            Route::get('/list', [ModuleManagementController::class, 'index'])->name('modules.index');
            Route::get('/create', [ModuleManagementController::class, 'create'])->name('modules.create');
            Route::post('/store', [ModuleManagementController::class, 'store'])->name('modules.store');
            Route::get('/edit/{id}', [ModuleManagementController::class, 'edit'])->name('modules.edit');
            Route::post('/update/{id}', [ModuleManagementController::class, 'update'])->name('modules.update');
            Route::post('/delete/{id}', [ModuleManagementController::class, 'destroy'])->name('modules.destroy');
        });


        // enquiry details
        Route::get('enquiries/list/doctor', [EnquiryController::class, 'DoctorEnquiryIndex'])->name('DoctorEnquiryIndex');
        Route::get('enquiries/list/contact', [EnquiryController::class, 'ContactEnquiryIndex'])->name('ContactEnquiryIndex');
        // Blog





        //add Slider
        Route::get('sliders/list', [SliderController::class, 'index'])->name('sliders.index');
        Route::get('sliders/add', [SliderController::class, 'create'])->name('sliders.create');
        Route::post('sliders/add', [SliderController::class, 'store'])->name('sliders.store');
        Route::get('sliders/edit/{id}', [SliderController::class, 'edit'])->name('sliders.edit');
        Route::put('sliders/update/{id}', [SliderController::class, 'update'])->name('sliders.update');
        Route::delete('sliders/delete/{id}', [SliderController::class, 'destroy'])->name('sliders.destroy');
        Route::post('sliders/status', [SliderController::class, 'activeSlide'])->name('sliders.status');

        // media-&-icons
        Route::get('media/list', [MediaIconController::class, 'index']);
        Route::post('media/add/activeIcon', [MediaIconController::class, 'activeIcon'])->name('activeIcon');
        Route::post('media/add/updateIcon', [MediaIconController::class, 'updateIcon'])->name('updateIcon');
        Route::post('media/add/uloadLogo', [MediaIconController::class, 'uloadLogo'])->name('uloadLogo');


    });
});
