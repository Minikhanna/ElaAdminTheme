<?php


use App\Http\Controllers\CatagoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {return view('dashboard.index');});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';



Route::resource('category',CatagoryController::class);
Route::resource('products',ProductController::class);
Route::resource('customers',CustomerController::class);
Route::resource('units',UnitController::class);
Route::resource('persons',VendorController::class);
Route::resource('invoices',InvoiceController::class);

//Route::get('/', function () {return view('dashboard.index');});
//Route::get('/home', function () {return view('dashboard.index');});
//Route::get('/dashboard', function () {return view('dashboard.index');});


// Define a route for fetching products

//Route::get('/products/{id}', function ($id) {
    //$product = \App\Models\Product::find($id);
   // return response()->json($product);
//});
// routes/web.php
// Adjust the namespace as necessary

// Route to fetch product details
//Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Route to delete a product
//Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

// Route to store an invoice
