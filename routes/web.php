<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\GetquoteController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\DashboardController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[HomeController::class, 'index'])->name('home');

// About
Route::get('/about',[HomeController::class, 'about'])->name('about');
Route::get('/about/Certifications',[HomeController::class, 'certifications'])->name('about.certifications');

// Our Works
Route::get('/our-works/PMFMS',[HomeController::class, 'pmfms'])->name('our-works.pmfms');
Route::get('/our-works/PMKSY',[HomeController::class, 'pmksy'])->name('our-works.pmksy');
Route::get('/our-works/livelihood',[HomeController::class, 'livelihood'])->name('our-works.livelihood');
Route::get('/our-works/gem-supply',[HomeController::class, 'gemSupply'])->name('our-works.gem-supply');

//our products
Route::get('/our-products/Tractors-Tractor-Solutions',[ProductController::class, 'tractorSolutions'])->name('our-products.tractor-solutions');
Route::get('/our-products/Tractor-Attached-Equipment',[ProductController::class, 'tractorAttachedEquipment'])->name('our-products.tractor-attached-equipment');
Route::get('/our-products/Sanitation-Utility-Vehicles',[ProductController::class, 'sanitationUtilityVehicles'])->name('our-products.sanitation-utility-vehicles');
Route::get('/our-products/Agricultural-Machinery-Tools',[ProductController::class, 'agriculturalMachineryTools'])->name('our-products.agricultural-machinery-tools');
Route::get('/our-products/Micro-Irrigation-Systems',[ProductController::class, 'microIrrigationSystems'])->name('our-products.micro-irrigation-systems');
Route::get('/our-products/Rural-Utility-Mobility-Equipment',[ProductController::class, 'ruralUtilityMobilityEquipment'])->name('our-products.rural-utility-mobility-equipment');
Route::get('/our-products/Food-Processing-Machines-Equipment',[ProductController::class, 'foodProcessingMachinesAndEquipment'])->name('our-products.food-processing-machines-and-equipment');




Route::get('/contact',[GetquoteController::class, 'contact'])->name('contact');
Route::post('/contact',[GetquoteController::class, 'contactStore'])->name('contact-store');
Route::get('/get-quote',[GetquoteController::class, 'getQuote'])->name('get-quote');
Route::post('/get-quote',[GetquoteController::class, 'getQuoteStore'])->name('get-quote-store');



Route::get('/blog',[HomeController::class, 'blog'])->name('blog');
Route::get('/gallery/photo',[HomeController::class, 'photo'])->name('gallery.photo');
Route::get('/gallery/media',[HomeController::class, 'media'])->name('gallery.media');
Route::get('/gallery/video',[HomeController::class, 'video'])->name('gallery.video');


// Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('verified')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.edit.password');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/enquiry-get-quote',[DashboardController::class, 'getQuoteData'])->name('get-quote-data');
    Route::get('/enquiry-get-quote-view/{id}',[DashboardController::class, 'getQuoteView'])->name('get-quote-view');

    
    Route::get('/contact-messages',[DashboardController::class, 'contactMessages'])->name('contact-messages');
    Route::get('/contact-message-view/{id}',[DashboardController::class, 'contactMessagesView'])->name('contact-message-view');


});

require __DIR__.'/auth.php';


route::any('/{any}', function () {
    return view('404');
})->where('any', '.*');

