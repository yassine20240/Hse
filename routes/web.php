<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\ProductController;

use App\Http\Controllers\CategoryController; 
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminSubcategoriesController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\OrderController;
   
// ======================
//  (User)
// ======================

Route::get('/', [CategoryController::class, 'index'])->name('app');


Route::get('/subcategory/{id}', [SubcategoryController::class, 'show'])->name('subcategory.show');


 Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// ======================
//     (Admin)
// ======================






 



Route::middleware('web','admin.password')->prefix('admin')->name('admin.')->group(function () {

 Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
    ->name('orders.destroy');

 
Route::get('/', [AdminCategoryController::class, 'show'])->name('dashboard');
 
Route::post('/categories/store', [AdminCategoryController::class, 'store'])
        ->name('categories.store');

Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])
        ->name('categories.update');

Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])
        ->name('categories.destroy');





Route::post('/subcategories/store', [AdminSubcategoriesController::class, 'store'])
    ->name('subcategories.store');

Route::get('/subcategories', [AdminSubcategoriesController::class, 'show'])
        ->name('subcategories');
  
Route::delete('/subcategories/{sub}', [AdminSubcategoriesController::class, 'destroy'])
 ->name('subcategories.destroy');

Route::put('/subcategories/{sub}', [AdminSubcategoriesController::class, 'update'])
        ->name('subcategories.update');





 
 
 
 Route::get('/product', [AdminProductController::class, 'show'])->name('product');

Route::get('/product', [AdminProductController::class, 'index'])
        ->name('product');

Route::post('/products/store', [AdminProductController::class, 'store'])
        ->name('products.store');

  
//  Route::put('/products/{product}', [AdminProductController::class, 'update'])
//         ->name('products.update');


// Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])
//         ->name('products.destroy');



// ====================


    
 Route::get('/orders', [OrderController::class, 'index'])
    ->name('orders.index');





}
);



Route::post('/orders', [OrderController::class, 'store'])
    ->name('orders.store');

Route::get('/admin/login', function () {
    return view('admin.login'); // <-- create this view
})->name('admin.login.form');




// use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

Route::post('/admin/login', function (Request $request) {

    if (
        $request->username === env('ADMIN_USERNAME') &&
        $request->password === env('ADMIN_PASSWORD')
    ) {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('admin_authenticated', true);

        return redirect('/admin');
    }

    return back()->withErrors(['login' => 'incorrect credentials ... ']);
})->name('admin.login.post')->middleware('throttle:5,1');







Route::post('/change-language', function (\Illuminate\Http\Request $request) {

    $available = ['en','fr'];

    if (in_array($request->language, $available)) {
        session(['locale' => $request->language]);
    }

    return back();
})->name('change.language');


use App\Models\Product;
use Stichoza\GoogleTranslate\GoogleTranslate;
Route::get('/translate-products', function () {
    ini_set('max_execution_time', 0);

    $products = Product::all();

    foreach ($products as $p) {
        $tr = new \Stichoza\GoogleTranslate\GoogleTranslate('fr');
        $tr->setSource('en');

        if (!$p->name_fr) {
            $p->name_fr = $tr->translate($p->name);
        }

        if (!$p->description_fr) {
            $p->description_fr = $tr->translate($p->description);
        }

        if (!$p->recommendedfor_fr && $p->recommendedfor) {
            $p->recommendedfor_fr = $tr->translate($p->recommendedfor);
        }

        if (!$p->technicalinfo_fr && $p->technicalinfo) {
            $p->technicalinfo_fr = $tr->translate($p->technicalinfo);
        }

        if (!$p->code_fr && $p->code) {
            $p->code_fr = $tr->translate($p->code);
        }

        $p->save();
    }

    return "Done translating all products!";
});



//  /services/QSE/QSE-Management-Training
             

Route::view('/services/QSE/Formation-QSSE', 'services.QSE.Formation-QSSE');
Route::view('services/QSE/QSE-Management-Training', 'services.QSE.QSE-Management-Training');
Route::view('services/QSE/Formation-Securite-Incendie', 'services.QSE.Formation-Securite-Incendie');
Route::view('services/QSE/Formation-de-Secours', 'services.QSE.Formation-de-Secours');
Route::view('services/QSE/Formation-au-Risque-electrique', 'services.QSE.Formation-au-Risque-electrique');
Route::view('services/QSE/Formation-au-Risque-electrique', 'services.QSE.Formation-au-Risque-electrique');
Route::view('/services/QSE/Formation-au-Risque-Chimique', 'services.QSE.Formation-au-Risque-Chimique');

Route::view('/services/Travaux/Travaux-dacces-difficile', 'services.Travaux.Travaux-dacces-difficile');
Route::view('/services/Travaux/Services-dacces-par-cordes', 'services.Travaux.Services-dacces-par-cordes');
Route::view('/services/Travaux/Travaux-en-espace-confine', 'services.Travaux.Travaux-en-espace-confine');
Route::view('/services/Travaux/Services-dinspection-industrielle', 'services.Travaux.Services-dinspection-industrielle');
//  fix the error of route in delete and in showProducts
  
Route::view('/services/Conseil/Conseil-et-support-QSSE', 'services.Conseil.Conseil-et-support-QSSE');
Route::view('/services/Conseil/Planification-de-la-reponse-aux-urgences', 'services.Conseil.Planification-de-la-reponse-aux-urgences');
Route::view('/services/Conseil/Evaluation-et-gestion-des-risques', 'services.Conseil.Evaluation-et-gestion-des-risques');
Route::view('/services/Conseil/Services-daudit-de-conformite', 'services.Conseil.Services-daudit-de-conformite');
Route::view('/services/Conseil/Developpement-de-la-culture-de-securite', 'services.Conseil.Developpement-de-la-culture-de-securite');



Route::view('/services/VR/Vr', 'services.VR.Vr');
Route::view('/services/VR/Hazard-Recognition', 'services.VR.Hazard-Recognition');
Route::view('/services/VR/Premiers-intervenants', 'services.VR.Premiers-intervenants');
Route::view('/services/VR/Industrie-manufacturiere', 'services.VR.Industrie-manufacturiere');
Route::view('/services/VR/Energie-et-services-publics', 'services.VR.Energie-et-services-publics');
Route::view('/services/VR/Construction', 'services.VR.Construction');
Route::view('/services/VR/Formation-aux-situations-durgence', 'services.VR.Formation-aux-situations-durgence');
Route::view('/services/VR/Diversite-equite-et-inclusion', 'services.VR.Diversite-equite-et-inclusion');
Route::view('/services/VR/Prevention-du-harcelement-et-de-lintimidation', 'services.VR.Prevention-du-harcelement-et-de-lintimidation');
Route::view('/services/VR/Communication-et-resolution-des-conflits', 'services.VR.Communication-et-resolution-des-conflits');
Route::view('/services/VR/Meditation-et-pleine-conscience', 'services.VR.Meditation-et-pleine-conscience');
Route::view('/services/VR/Restaurant', 'services.VR.Restaurant');

 
//  ==================




