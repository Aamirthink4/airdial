<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\HomepageSectionController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\HeaderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Artisan;





Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    
    return "Cache is cleared";
});

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return "Storage link created successfully ";
});
// new add by ajay
Route::get('/', [WebController::class,'homePage']);
Route::get('/contact-us', function () {
    return view('web.contact');
});
Route::get('/blogs', [FrontendController::class, 'blogs'])->name('web.blog');
Route::get('/blog/{slug}/search/{search}', [FrontendController::class, 'blogDetails'])->name('web.blog-details-search');
Route::get('/blog/{slug}', [FrontendController::class, 'blogDetails'])->name('web.blog-details');

 Route::post('enquiry', [FrontendController::class, 'createEnquery']);
// Route::get('/aboutus', function () {
//     return view('web.about');
// });
// Route::get('/industry', function () {
//     return view('web.serve');
// });
Route::post('/handleEnquiryForm', [FrontendController::class, 'handleEnquiryForm'])->name('handleEnquiryForm');
Route::get('/management-team',[WebController::class, 'managementTeam']);
Route::get('/team-detail', [WebController::class, 'teamDetail'])->name('member.detail');
Route::post('teams/{team}/toggle-active', [TeamController::class, 'toggleActive'])->name('teams.toggleActive');

Route::get('/industry', [WebController::class, 'industry']);
Route::get('/aboutus', [WebController::class, 'aboutus']);

Route::get('/industry-detail', function () {
    return view('web.serve-detail');
});

 Route::resource('admin/enquiry', EnquiryController::class);
Route::get('/services', function () {
    return view('web.service');
});

Route::get('/service-detail', function () {
    return view('web.service-detail');
});

// end


Route::get('/home-old', [FrontendController::class,'home']);


Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', [FrontendController::class, 'storeContact']);

Route::get('/mail', function () {
    $toEmail = 'rshankar2uci@gmail.com';
    $subject = 'Test Email from Laravel';
    $message = 'This is a simple test email sent directly from a function.';

    // Mail::raw($message, function ($msg) use ($toEmail, $subject) {
    //     $msg->to($toEmail)
    //         ->subject($subject);
    // });

    Mail::send('emails.eoe-2', [], function ($msg) use ($toEmail, $subject) {
        $msg->to($toEmail)
            ->subject($subject);
    });

    return 'Email Sent Successfully!';
});

Route::post('ckeditor-image', [PageController::class, 'imageStore'])->name('ckeditor-image');

Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login']);
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

Route::group(['prefix' => 'admin', 'middleware' => ['auth:web']], function(){
    Route::get('dashboard', function(){
        return view('admin.dashboard');
    });

    Route::get('contact/', [PageController::class, 'contact'])->name('contact');
    Route::get('export/enquiry', function(){
        $fileName = 'enquiries.csv';
        $enquiries = \App\Models\Enquiry::all();
        // foreach ($enquiries as $enquiry) {
        //         $data = [
        //             $enquiry->name,
        //             $enquiry->email,
        //             $enquiry->phone,
        //             $enquiry->message,
        //             $enquiry->created_at
        //         ];
        //         print_r($data);
        //     }
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];
        $callback = function () use ($enquiries) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Email', 'Phone', 'Message', 'Date']);
            foreach ($enquiries as $enquiry) {
                fputcsv($file, [
                    $enquiry->name,
                    $enquiry->email,
                    $enquiry->phone,
                    $enquiry->message,
                    $enquiry->created_at
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    })->name('enqueryExport');

    Route::resource('homepage_sections', HomepageSectionController::class);
    Route::post('homepage_sections/{homepageSection}/toggle-active', [HomepageSectionController::class, 'toggleActive'])->name('homepage_sections.toggleActive');

    Route::get('header/edit', [HeaderController::class, 'edit'])->name('header.edit');
    Route::put('header/update', [HeaderController::class, 'update'])->name('header.update');

    Route::resource('banners', BannerController::class);
    Route::post('banners/{banner}/toggle-active', [BannerController::class, 'toggleActive'])->name('banners.toggleActive');

    Route::resource('pages', PageController::class);
    Route::post('pages/{page}/toggleActive', [PageController::class, 'toggleActive'])->name('pages.toggleActive');

    Route::resource('blogs', BlogController::class);
    Route::post('blogs/{blog}/toggle-active', [BlogController::class, 'toggleActive'])->name('blogs.toggleActive');

    Route::resource('blog-categories', BlogCategoryController::class);
    Route::post('blog-categories/{blogCategory}/toggle-status', [BlogCategoryController::class, 'toggleStatus'])->name('blog-categories.toggleStatus');


    Route::resource('teams', TeamController::class);
    Route::post('banners/{team}/toggle-active', [TeamController::class, 'toggleActive'])->name('teams.toggleActive');

    Route::get('menus/', [PageController::class, 'mainMenu'])->name('menus.index');
    Route::get('menu/create', [PageController::class, 'createMenu'])->name('menu.create');
    Route::get('menu/edit/{id}', [PageController::class, 'editMenu'])->name('menu.edit');
    Route::post('menu/update/{id}', [PageController::class, 'updateMenu'])->name('menu.update');
    Route::delete('menu/delete/{id}', [PageController::class, 'deleteMenu'])->name('menu.delete');
    Route::post('menu/{page}/MenuToggleActive', [PageController::class, 'MenuToggleActive'])->name('menu.toggleActive');
    Route::post('menu/store', [PageController::class, 'storeMenu'])->name('menu.store');

    Route::get('home-management', function(){
        return view('admin.homepage_sections.home-management');
    });


    Route::get('home/section-management', [PageController::class, 'homeContent'])->name('home.section');
    Route::post('home/content-store', [PageController::class, 'homeContentStore'])->name('home.content.store');

    Route::post('/image-upload', [PageController::class, 'upload'])->name('image.upload');


});

Route::get('{slug}', [FrontendController::class, 'viewPage']);

//For Static Pages Nuenectarpure
Route::view('/about-us', 'about-us');