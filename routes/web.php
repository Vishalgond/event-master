<?php
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AuthCheck;


Route::controller(EventController::class)->group(function () {
    Route::get('/', 'indexEvent')->name('index');
    Route::get('about','about')->name('about');
    Route::get('cart','cart')->name('cart');
    Route::get('category','category')->name('category');
    Route::get('contact','contact')->name('contact');
    Route::get('decoration','decoration')->name('decoration');
    Route::get('detail','detail')->name('detail');
    Route::match(['GET','POST'],'login','login')->name('login');
    Route::get('profile','profile')->name('profile');
    Route::match(['GET','POST'],'signup','signupAuth')->name('signup');
});

Route::middleware(AuthCheck::class)->group(function(){
    Route::prefix('admin')->group(function(){
        Route::controller(AdminController::class)->group(function(){
            Route::get('/','AdminIndex')->name('adminIndex');
            Route::match(['GET','POST'],'add-user','addUser')->name('addUser');
            Route::get('view-user','viewUser')->name('viewUser');
            Route::match(['GET','POST'],'add-category','addCategory')->name('addCategory');
            Route::get('view-category','viewCategory')->name('viewCategory');
            Route::get('delete-category/{id}','deleteCategory')->name('deleteCategory');
            Route::match(['GET','POST'],'update-category/{id}','updateCategory')->name('updateCategory');
        });
    });
});

