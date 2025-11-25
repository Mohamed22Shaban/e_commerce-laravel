<?php

use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Middleware\Customauth;
use App\Models\Product;
use App\Models\Categery;
use App\Models\Customer_openin;
use PhpParser\Node\Expr\Variable;

Route::get('',[TestController::class,'index'])->name('index');
Route::get('/product/{catid}',[TestController::class,'categery'])->name('one_product');
Route::get('about',[TestController::class,'about'])->name('about');
Route::get('contact',[TestController::class,'contact'])->name('contact');
Route::get('shop',[TestController::class,'shop'])->name('shop');

Route::get('addproduct',[TestController::class,'add_product'])->name('add_product')->middleware('auth');
Route::post('post_store',[TestController::class,'post_store'])->name('post_store');

Route::get('review',[TestController::class,'review'])->name('review');
Route::post('addreview',[TestController::class,'add_review'])->name('add_review');

Route::delete('/delproduct/{catid}',[TestController::class,'destroy_product'])->name('destroy');
// Route::put('/editproduct/{id}',[TestController::class,'update_product'])->name('update');
Route::get('/editproduct/{id}',[TestController::class,'edit_product'])->name('edit');

Route::get('productTable' , [TestController::class,'productTable'])->name('productTable');

Route::get('cart' , [TestController::class,'cart'])->name('cart')->middleware('auth');
Route::get('addToCart/{id}' , [TestController::class,'addToCart'])->name('addToCart')->middleware('auth');
Route::get('deleteCart/{id}' , [TestController::class,'deleteCart'])->name('deleteCart')->middleware('auth');

Route::get('checkout' , [TestController::class,'checkout'])->name('checkout')->middleware('auth');
Route::post('order' , [TestController::class,'order'])->name('order')->middleware('auth');

Route::get('addProductImage/{id}' , [TestController::class,'addProductImage'])->name('addProductImage');
Route::get('deleteimage/{id}' , [TestController::class,'deleteimage'])->name('deleteimage');
Route::post('image_store/{id}',[TestController::class,'image_store'])->name('image_store');



// ---------------------------------------
// languages
Route::post('/lang' , function(){

    // put Variable in session 
    session()->put('locale',request()->locale);           // locale => name exist in the form
    return back();
})->name('changelang');





// -------------------------------------------------------------------------------
// search
Route::get('search',function(){
    $search_name = '%'. request()->fula_search . '%';    //  % => To Search From Two Letters Or More

    $products = Product::where('name', 'like' , $search_name)->get();
    $categeries = Categery::where('name' , 'like' , $search_name)->get();

    if($products->count()>0){
        return view('pages.single-product',['cat_products'=>$products]);   // cat_products  => Must Be The Same Array In categery Method
    }

    if($categeries->count()>0){
        return view('pages.index',[ 'categeries'=>$categeries]);   // categeries  => Must Be The Same Array In index Method
    }
    return back()->with('error' , 'No Resaults Found');    // If Did  Not Found Resualts
})->name('search');
//----------------------------------------------------------------------------------------------------

// Auth ----
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');





// ------------------------------------------------
// paypal
use App\Http\Controllers\PayPalController;

Route::get('/paypal/pay', [PayPalController::class, 'pay'])->name('paypal.pay');
Route::get('/paypal/success', [PayPalController::class, 'success'])->name('paypal.success');
Route::get('/paypal/cancel', [PayPalController::class, 'cancel'])->name('paypal.cancel');


// Route::get('admin',function(){
//     return "This Is Admin Pennal";
// })->middleware('CheckRoleMiddleware:admin');

// Route::middleware(['auth', 'CheckRoleMiddleware'])->group(function () {
//     // صفحات الأدمن فقط
//     Route::get('admin');
// });
