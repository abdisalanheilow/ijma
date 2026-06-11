<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Slider;
use App\Models\Project;
use App\Models\News;
use App\Models\Report;
use App\Models\Reach;
use App\Models\Partner;
use App\Models\Setting;
use App\Http\Controllers\Frontend\ProjectController;

Route::get('/', function () {
    return view('welcome', [
        'sliders'     => Slider::all(),
        'projects'    => Project::all(),
        'navProjects' => Project::all(),
        'newsList'    => News::orderBy('created_at', 'desc')->get(),
        'reports'     => Report::all(),
        'reaches'     => Reach::all(),
        'partners'    => Partner::all(),
        'settings'    => Setting::pluck('value', 'key')->toArray(),
    ]);
});

Route::get('/about', function () {
    return view('pages.about', [
        'projects'    => Project::all(),
        'navProjects' => Project::all(),
        'reaches'     => Reach::all(),
        'partners'    => Partner::all(),
        'team_members' => \App\Models\TeamMember::orderBy('order_column')->get(),
        'settings'    => Setting::pluck('value', 'key')->toArray(),
    ]);
})->name('about');

Route::get('/news', function () {
    return view('pages.news', [
        'newsList'    => News::orderBy('created_at', 'desc')->get(),
        'navProjects' => Project::all(),
        'settings'    => Setting::pluck('value', 'key')->toArray(),
    ]);
})->name('news');

Route::get('/news/{id}', function ($id) {
    $article = News::findOrFail($id);
    $related = News::where('id', '!=', $id)->orderBy('created_at', 'desc')->take(3)->get();
    return view('pages.news-single', [
        'article'     => $article,
        'related'     => $related,
        'navProjects' => Project::all(),
        'settings'    => Setting::pluck('value', 'key')->toArray(),
    ]);
})->name('news.show');

Route::get('/projects', function () {
    return view('pages.projects', [
        'projects'    => Project::all(),
        'navProjects' => Project::all(),
        'settings'    => Setting::pluck('value', 'key')->toArray(),
    ]);
})->name('projects');

Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/reports', function () {
    return view('pages.reports', [
        'reports'     => Report::all(),
        'navProjects' => Project::all(),
        'settings'    => Setting::pluck('value', 'key')->toArray(),
    ]);
})->name('reports');

Route::get('/gallery', function () {
    $images = \App\Models\Gallery::orderBy('order_column')->get()->map(function($img) {
        return ['url' => '/storage/' . $img->image, 'title' => $img->title_ar, 'title_en' => $img->title_en];
    })->toArray();

    return view('pages.gallery', [
        'images'      => $images,
        'navProjects' => Project::all(),
        'settings'    => Setting::pluck('value', 'key')->toArray(),
    ]);
})->name('gallery');

Route::get('/contact', function () {
    return view('pages.contact', [
        'navProjects' => Project::all(),
        'settings'    => Setting::pluck('value', 'key')->toArray(),
    ]);
})->name('contact');

Route::middleware(['auth', 'verified', 'role:super-admin|manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class);
    Route::resource('news', \App\Http\Controllers\Admin\NewsController::class);
    Route::resource('sliders', \App\Http\Controllers\Admin\SliderController::class);
    Route::resource('partners', \App\Http\Controllers\Admin\PartnerController::class);
    Route::resource('reaches', \App\Http\Controllers\Admin\ReachController::class);
    Route::resource('reports', \App\Http\Controllers\Admin\ReportController::class);
    Route::resource('team-members', \App\Http\Controllers\Admin\TeamMemberController::class);
    Route::resource('gallery', \App\Http\Controllers\Admin\GalleryController::class);
    
    // Only Super Admin can manage users, roles, and settings
    Route::middleware(['role:super-admin'])->group(function () {
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
        Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    });
});

// Update the main dashboard route to redirect or point to admin.dashboard
Route::get('/dashboard', function() {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class , 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class , 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class , 'destroy'])->name('profile.destroy');
});

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

require __DIR__ . '/auth.php';

