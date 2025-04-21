<?php

use App\Mail\MyTestEmail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TwoFactorAuthController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;


Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/subcategories', action: [AdminController::class, 'fetchSubCategories'])->name('admin.subcategories');
    Route::get('/user/dashboard', [AdminController::class, 'userDashboard'])->name('user.dashboard');
    Route::resource('category', CategoryController::class);
    Route::resource('subcategory', CategoryController::class);
    Route::resource('taskcategory', CategoryController::class);
    Route::get('/categories', [CategoryController::class, 'index'])->name('category.index');

});


Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

//Multi login system
Route::get('/', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/', [AuthenticatedSessionController::class, 'store']);


//Multi Auth logout
Route::get('/get-customer-data', [UserController::class, 'getCustomerDataByMonth']);
Route::post('/logout', [UserController::class, 'logout'])->name('logout')->middleware('auth');

//Verify OTP login system
Route::get('/2fa-verify', [TwoFactorAuthController::class, 'showVerifyForm'])->name('2fa.verify');
Route::post('/2fa-verify', [TwoFactorAuthController::class, 'verify']);

// admin dashboard pages controller
Route::get('/admin/category', [AdminController::class, 'admincategory'])->name('admin.category');
Route::post('/admin/category', [AdminController::class, 'storecategory'])->name('store.admincategory');
Route::get('/admin/category/edit/{id}', [AdminController::class, 'editCategory'])->name('adminedit.category');
Route::post('/admin/category/update/{id}', [AdminController::class, 'updateCategory'])->name('adminupdate.category');
Route::get('/admin/category/delete/{id}', [AdminController::class, 'deleteCategory'])->name('admindelete.category');
// Route::get('/categories', [CategoryController::class, 'index'])->name('category.index');


//  admin sub category routes
Route::get('/admin/category/subcategory/{id}', [AdminController::class, 'subCategory'])->name('admin.adminsubcategory');
Route::post('/admin/category/subcategory', [AdminController::class, 'storeSubCategory'])->name('store.adminsubcategory');
Route::get('/admin/category/subcategory/edit/{id}', [AdminController::class, 'editSubCategory'])->name('adminedit.subcategory');
Route::post('/admin/category/subcategory/update/{id}', [AdminController::class, 'updateSubCategory'])->name('adminupdate.subcategory');
// Route::put('admin/category/subcategory/update/{id}', [AdminController::class, 'updateSubcategory'])->name('adminupdate.subcategory');
Route::get('/admin/category/subcategory/delete/{id}', [AdminController::class, 'deleteSubCategory'])->name('admindelete.subcategory');
// Route::get('/admin/category/subcategory/view_files', [AdminController::class, 'viewFileCategory'])->name('adminview.filecategory');
Route::get('admin/subcategory/{id}/images', [AdminController::class, 'viewFileCategory'])->name('adminview.filecategory');


// Admin Uplorded file routes
Route::get('/admin/subcategory/{id}/add_image', [AdminController::class, 'showAddImageForm'])->name('adminadd.filecategory');
Route::post('/admin/upload_files/{id}', [AdminController::class, 'uploadImage'])->name('adminstore.filecategory');
Route::delete('/admin/delete_image/{id}', [AdminController::class, 'deleteImage'])->name('admindelete.filecategory');
Route::get('/admin/subcategory/{id}/index', [AdminController::class, 'showAddImageForm'])->name('adminadd.filecategory');


//Admin inventory system routes
Route::get('/admin/inventory', [AdminController::class, 'admininventory'])->name('admin.inventory');
Route::post('/admin/inventory', [AdminController::class, 'storeinventory'])->name('store.admininventory');
// Route::get('/admin/inventory/edit', [AdminController::class, 'editInventory'])->name('admininventory.edit.latest');
Route::get('/admin/inventory/edit/{id}', [AdminController::class, 'editInventory'])->name('admininventory.edit.latest');
Route::post('/admin/inventory{id}', [AdminController::class, 'updateInventory'])->name('adminupdate.inventory');


// //User dashboard pages controllers
// Route::get('/user/category', [AdminController::class, 'usercategory'])->name('user.category');
// Route::post('/user/category', [AdminController::class, 'userstorecategory'])->name('store.category');
// Route::get('/user/category/edit/{id}', [AdminController::class, 'usereditCategory'])->name('edit.category');
// Route::post('/user/category/update/{id}', action: [AdminController::class, 'userupdateCategory'])->name('update.category');
// Route::get('/user/category/delete/{id}', [AdminController::class, 'userdeleteCategory'])->name('delete.category');
// // Route::get('/categories', [CategoryController::class, 'index'])->name('category.index');

// //  user sub category routes
// Route::get('/user/category/subcategory/{id}', [AdminController::class, 'usersubCategory'])->name('user.subcategory');
// Route::post('/user/category/subcategory', [AdminController::class, 'userstoreSubCategory'])->name('store.subcategory');
// Route::get('/user/category/subcategory/edit/{id}', [AdminController::class, 'usereditSubCategory'])->name('edit.subcategory');
// Route::post('/user/category/subcategory/update/{id}', [AdminController::class, 'userupdateSubCategory'])->name('update.subcategory');
// Route::get('/user/category/subcategory/delete/{id}', [AdminController::class, 'userdeleteSubCategory'])->name('delete.subcategory');
// Route::get('user/subcategory/{id}/images', [AdminController::class, 'userviewFileCategory'])->name('view.filecategory');
// //    Route::get('/fullBlog/view',[UserViewController::class,'fullBlogView'])->name('fullBlog.view');use App\Http\Controllers\UserViewController;

// // User Uplorded file routes
// Route::get('/user/subcategory/{id}/add_image', [AdminController::class, 'usershowAddImageForm'])->name('add.filecategory');
// Route::post('/user/upload_files/{id}', [AdminController::class, 'useruploadImage'])->name('store.filecategory');
// Route::delete('/user/delete_image/{id}', [AdminController::class, 'userdeleteImage'])->name('delete.filecategory');
// Route::get('/user/subcategory/{id}/index', [AdminController::class, 'usershowAddImageForm'])->name('add.filecategory');


//send mail routes
Route::get('/testroute', function () {
    $name = "funny code";
    Mail::to("mailtrap.club@gmail.com")->send(new MyTestEmail(['name' => $name]));
});