<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\WhyUsController;
use App\Http\Controllers\Admin\ProcessController;

/*
|--------------------------------------------------------------------------
| PUBLIC FRONTEND ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontController::class, 'home'])->name('home');
Route::get('/about', [FrontController::class, 'about'])->name('about');
Route::get('/services', [FrontController::class, 'services'])->name('services');
Route::get('/work', [FrontController::class, 'work'])->name('work');
Route::get('/clients', [FrontController::class, 'clients'])->name('clients');
Route::get('/insights', [FrontController::class, 'insights'])->name('insights');
Route::get('/insights/{slug}', [FrontController::class, 'post'])->name('post');
Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontController::class, 'submitContact'])->name('contact.submit');

/*
|--------------------------------------------------------------------------
| ADMIN AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| ADMIN PANEL ROUTES (protected)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/admin/password', [SettingController::class, 'changePassword'])->name('settings.password');

    // Services
    Route::resource('services', ServiceController::class);
    

    // Deliverables (sub-resource)
    Route::post('services/{service}/deliverables', [ServiceController::class, 'addDeliverable'])->name('services.deliverables.add');
    Route::delete('deliverables/{deliverable}', [ServiceController::class, 'deleteDeliverable'])->name('deliverables.delete');
Route::post('services/{service}/toggle', [ServiceController::class, 'toggle'])->name('services.toggle');
    Route::post('services/reorder', [ServiceController::class, 'reorder'])->name('services.reorder');

    // Projects / Work
    Route::resource('projects', ProjectController::class);
    Route::post('projects/{project}/toggle', [ProjectController::class, 'toggle'])->name('projects.toggle');
    Route::post('projects/{project}/feature', [ProjectController::class, 'feature'])->name('projects.feature');
    Route::post('projects/reorder', [ProjectController::class, 'reorder'])->name('projects.reorder');
    Route::post('projects/{project}/tags', [ProjectController::class, 'addTag'])->name('projects.tags.add');
    Route::delete('tags/{tag}', [ProjectController::class, 'deleteTag'])->name('tags.delete');

    // Clients
    Route::resource('clients', ClientController::class);
    Route::post('clients/{client}/toggle', [ClientController::class, 'toggle'])->name('clients.toggle');
    Route::post('clients/reorder', [ClientController::class, 'reorder'])->name('clients.reorder');

    // Blog / Insights
    Route::resource('posts', PostController::class);
    Route::post('posts/{post}/toggle', [PostController::class, 'toggle'])->name('posts.toggle');
    Route::post('posts/{post}/feature', [PostController::class, 'feature'])->name('posts.feature');

    // Testimonials
    Route::resource('testimonials', TestimonialController::class);
    Route::post('testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggle'])->name('testimonials.toggle');

    // Enquiries
    Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
    Route::post('enquiries/{enquiry}/status', [EnquiryController::class, 'updateStatus'])->name('enquiries.status');
    Route::delete('enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

    // Team
    Route::resource('team', TeamController::class);
    Route::post('team/{member}/toggle', [TeamController::class, 'toggle'])->name('team.toggle');

    // Why Us
    Route::resource('why-us', WhyUsController::class);
    Route::post('why-us/{item}/toggle', [WhyUsController::class, 'toggle'])->name('why-us.toggle');

    // Process Steps
    Route::resource('process', ProcessController::class);
    Route::post('process/{step}/toggle', [ProcessController::class, 'toggle'])->name('process.toggle');
});
