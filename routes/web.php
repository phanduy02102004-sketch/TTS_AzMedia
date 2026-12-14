<?php

use App\Models\User;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\AdminProfileController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\SubCategoryController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\CouponController;
use App\Http\Controllers\Backend\ShippingAreaController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\ReturnController;

use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\HomeBlogController;

use App\Http\Controllers\User\WishlistController;
use App\Http\Controllers\User\CartPageController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\StripeController;
use App\Http\Controllers\User\CashController;

use App\Http\Controllers\User\AllUserController;

use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\AZMedia\AZMediaCareersController;
use App\Http\Controllers\AZMedia\CandidatePortalController;
use App\Http\Controllers\AZMedia\AZMediaATSController;
use App\Http\Controllers\AZMedia\InternGraduationController;
use App\Http\Controllers\AZMedia\InternAttendanceController;
use App\Http\Controllers\AZMedia\InternAuthController;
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

Route::get('/auth/google/{type}', [\App\Http\Controllers\AZMedia\GoogleAuthController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback/complete', [\App\Http\Controllers\AZMedia\GoogleAuthController::class, 'callback'])->name('google.callback');

Route::group(['prefix'=> 'admin', 'middleware'=>['admin:admin']], function(){
    Route::get('/', [AdminController::class, 'loginForm'])->name('admin.login.form');
    Route::post('/login',[AdminController::class, 'store'])->name('admin.login');
});


Route::middleware(['auth:admin'])->group(function(){
    Route::middleware(['auth:sanctum,admin', 'verified'])->get('/admin/dashboard', function () {
        return view('admin.index');
    })->name('admin.dashboard')->middleware('auth:admin');

// Admin All Routes
    Route::get('/admin/logout', [AdminController::class, 'destroy'])->name('admin.logout');
    Route::get('/admin/profile', [AdminProfileController::class, 'AdminProfile'])->name('admin.profile');
    Route::get('/admin/profile/edit', [AdminProfileController::class, 'AdminProfileEdit'])->name('admin.profile.edit');
    Route::post('/admin/profile/store', [AdminProfileController::class, 'AdminProfileStore'])->name('admin.profile.store');
    Route::get('/admin/change/password', [AdminProfileController::class, 'AdminChangePassword'])->name('admin.change.password');
    Route::post('/update/change/password', [AdminProfileController::class, 'AdminUpdateChangePassword'])->name('update.change.password');
});  // end Middleware admin

// User ALL Routes

Route::middleware(['auth:sanctum,web', 'verified'])->get('/dashboard', function () {
    $id = Auth::user()->id;
    $user = User::find($id);
    return view('dashboard',compact('user'));
})->name('dashboard');
/*
|--------------------------------------------------------------------------
| HỆ THỐNG TUYỂN DỤNG THỰC TẬP SINH AZ MEDIA (CHI NHÁNH ĐÀ NẴNG)
| Dự án: Mô hình xây dựng Web Tuyển TTS AZMedia
| Bổ sung từ: Báo cáo thực tập AZ Media (SVTH: Nguyễn Nhật Linh Ân - 24CNTT1A - DNC, GVHD: Đặng Quý Linh)
|--------------------------------------------------------------------------
*/

// Phân hệ 1: Careers Landing Page & Nộp đơn
Route::get('/', [AZMediaCareersController::class, 'index'])->name('azmedia.home');
Route::get('/careers', [AZMediaCareersController::class, 'index'])->name('azmedia.careers.index');
Route::get('/careers/job/{slug}', [AZMediaCareersController::class, 'jobDetail'])->name('azmedia.job.detail');
Route::post('/careers/apply', [AZMediaCareersController::class, 'submitApply'])->name('azmedia.apply.submit');
Route::view('/careers/apply/success', 'azmedia.careers.apply_success')->name('azmedia.apply.success');

// Phân hệ 2: Candidate Portal & Online Test
Route::get('/candidate/track', [CandidatePortalController::class, 'trackPage'])->name('azmedia.candidate.track');
Route::post('/candidate/track', [CandidatePortalController::class, 'trackSubmit'])->name('azmedia.candidate.track.post');
Route::get('/candidate/test/{code}', [CandidatePortalController::class, 'takeTest'])->middleware('intern.auth')->name('azmedia.candidate.test');
Route::post('/candidate/test/{code}/autosave', [CandidatePortalController::class, 'autosaveTest'])->middleware('intern.auth')->name('azmedia.candidate.test.autosave');
Route::post('/candidate/test/{code}/submit', [CandidatePortalController::class, 'submitTest'])->middleware('intern.auth')->name('azmedia.candidate.test.submit');
Route::get('/candidate/test/{code}/pdf', [CandidatePortalController::class, 'downloadTestPDF'])->middleware('intern.auth')->name('azmedia.candidate.test.pdf');

// Phân hệ 2.2: Tài Khoản Thực Tập Sinh (Đăng ký / Đăng nhập TTS)
Route::get('/intern/login', [InternAuthController::class, 'loginPage'])->name('azmedia.intern.login');
Route::post('/intern/login', [InternAuthController::class, 'processLogin'])->name('azmedia.intern.login.submit');
Route::get('/intern/register', [InternAuthController::class, 'registerPage'])->name('azmedia.intern.register');
Route::post('/intern/register', [InternAuthController::class, 'processRegister'])->name('azmedia.intern.register.submit');
Route::get('/intern/logout', [InternAuthController::class, 'logout'])->name('azmedia.intern.logout');
Route::post('/intern/applications/{id}/attendance', [InternAttendanceController::class, 'store'])->middleware('intern.auth')->name('azmedia.intern.attendance');
Route::post('/intern/applications/{id}/attendance/location', [InternAttendanceController::class, 'verifyLocation'])->middleware('intern.auth')->name('azmedia.intern.attendance.location');
Route::get('/intern/dashboard', [InternAuthController::class, 'dashboard'])->name('azmedia.intern.dashboard')->middleware('intern.auth');
Route::get('/intern/profile', [InternAuthController::class, 'profile'])->name('azmedia.intern.profile')->middleware('intern.auth');
Route::put('/intern/profile', [InternAuthController::class, 'updateProfile'])->name('azmedia.intern.profile.update')->middleware('intern.auth');

// Phân hệ 2.5: Chuẩn Đầu Ra TTS AZ Media (Graduation / Exit Criteria & AZ SUPPORT)
Route::get('/chuan-dau-ra', [InternGraduationController::class, 'index'])->middleware('intern.auth')->name('azmedia.graduation.index');
Route::post('/chuan-dau-ra/tra-cuu', [InternGraduationController::class, 'search'])->middleware('intern.auth')->name('azmedia.graduation.search');
Route::post('/chuan-dau-ra/dang-ky', [InternGraduationController::class, 'register'])->middleware('intern.auth')->name('azmedia.graduation.register');
Route::post('/chuan-dau-ra/dat-lich-hen', [InternGraduationController::class, 'bookAppointment'])->middleware('intern.auth')->name('azmedia.graduation.appointment');
Route::post('/chuan-dau-ra/gioi-thieu-1-1', [InternGraduationController::class, 'submitReferral'])->middleware('intern.auth')->name('azmedia.graduation.referral');
Route::post('/chuan-dau-ra/cap-nhat-tien-do', [InternGraduationController::class, 'updateChecklist'])->middleware('intern.auth')->name('azmedia.graduation.update');
Route::post('/chuan-dau-ra/{code}/test-dau-ra', [InternGraduationController::class, 'submitExitTest'])->middleware('intern.auth')->name('azmedia.graduation.exit-test');
Route::post('/chuan-dau-ra/{code}/xac-nhan-ket-thuc', [InternGraduationController::class, 'confirmCompletion'])->middleware('intern.auth')->name('azmedia.graduation.confirm-completion');

// Download báo cáo công việc tuần (tạo mới mỗi lần tải)
Route::get('/portal/download-report', [AZMediaATSController::class, 'downloadWeeklyReport'])->middleware('portal.auth')->name('azmedia.portal.download.report');

// Phân hệ 3: Internal Mini-ATS (Admin, HR, Mentor)
Route::redirect('/portal', '/portal/dashboard');
Route::get('/portal/login', [AZMediaATSController::class, 'loginPage'])->name('azmedia.login');
Route::post('/portal/login', [AZMediaATSController::class, 'processLogin'])->name('azmedia.login.submit');
Route::get('/portal/logout', [AZMediaATSController::class, 'logout'])->name('azmedia.logout');

Route::prefix('portal')->middleware('portal.auth')->group(function () {
    Route::get('/application-notifications', [\App\Http\Controllers\AZMedia\ApplicationNotificationController::class, 'index'])->middleware('portal.auth:admin')->name('azmedia.portal.application-notifications');
    Route::post('/application-notifications', [\App\Http\Controllers\AZMedia\ApplicationNotificationController::class, 'update'])->middleware('portal.auth:admin')->name('azmedia.portal.application-notifications.update');
    Route::get('/dashboard', [AZMediaATSController::class, 'dashboard'])->name('azmedia.portal.dashboard');
    Route::get('/kanban', [AZMediaATSController::class, 'kanban'])->name('azmedia.portal.kanban');
    Route::post('/candidates/auto-approve-all', [AZMediaATSController::class, 'autoApproveAll'])->middleware('portal.auth:admin')->name('azmedia.portal.candidates.auto.approve');
    Route::get('/applications', [AZMediaATSController::class, 'applications'])->name('azmedia.portal.applications');
    Route::get('/candidate/{id}', [AZMediaATSController::class, 'candidateDetail'])->name('azmedia.portal.candidate.detail');
    Route::get('/candidate/{id}/cv', [AZMediaATSController::class, 'viewCV'])->name('azmedia.portal.candidate.cv');
    Route::get('/candidate/{id}/test-pdf', [AZMediaATSController::class, 'viewTestPDF'])->name('azmedia.portal.candidate.test.pdf');
    Route::post('/candidate/{id}/reset-test', [AZMediaATSController::class, 'resetCandidateTest'])->middleware('portal.auth:admin')->name('azmedia.portal.candidate.reset-test');
    Route::get('/candidate/{id}/status', [AZMediaATSController::class, 'statusUpdatePage'])->name('azmedia.portal.candidate.status.page');
    Route::post('/candidate/{id}/response', [AZMediaATSController::class, 'sendCandidateResponse'])->middleware('portal.auth:admin')->name('azmedia.portal.candidate.response');
    Route::post('/candidate/{id}/status', [AZMediaATSController::class, 'updateStatus'])->middleware('portal.auth:admin')->name('azmedia.portal.candidate.status');
    Route::post('/candidate/{id}/intern-access', [AZMediaATSController::class, 'updateInternAccess'])->middleware('portal.auth:admin')->name('azmedia.portal.candidate.intern-access');
    Route::post('/candidate/{id}/resend-email', [AZMediaATSController::class, 'resendEmail'])->middleware('portal.auth:admin')->name('azmedia.portal.candidate.resend.email');
    Route::post('/candidate/{id}/interview', [AZMediaATSController::class, 'scheduleInterview'])->name('azmedia.portal.candidate.interview');
    Route::post('/candidate/{id}/scorecard', [AZMediaATSController::class, 'submitScorecard'])->name('azmedia.portal.candidate.scorecard');

    Route::get('/positions', [AZMediaATSController::class, 'positions'])->name('azmedia.portal.positions');
    Route::post('/positions/create', [AZMediaATSController::class, 'createPosition'])->name('azmedia.portal.positions.create');
    Route::post('/positions/{id}/update', [AZMediaATSController::class, 'updatePosition'])->name('azmedia.portal.positions.update');
    Route::delete('/positions/{id}/delete', [AZMediaATSController::class, 'deletePosition'])->name('azmedia.portal.positions.delete');
    Route::get('/positions/{id}/toggle', [AZMediaATSController::class, 'togglePositionStatus'])->name('azmedia.portal.positions.toggle');

    Route::get('/questions', [AZMediaATSController::class, 'questions'])->name('azmedia.portal.questions');
    Route::post('/questions/create', [AZMediaATSController::class, 'createQuestion'])->name('azmedia.portal.questions.create');
    Route::post('/questions/{id}/update', [AZMediaATSController::class, 'updateQuestion'])->name('azmedia.portal.questions.update');
    Route::delete('/questions/{id}/delete', [AZMediaATSController::class, 'deleteQuestion'])->name('azmedia.portal.questions.delete');

    // Quản lý Chuẩn đầu ra TTS (Admin / BĐH)
    Route::get('/attendance', [InternAttendanceController::class, 'index'])->middleware('portal.auth:admin')->name('azmedia.portal.attendance');
    Route::get('/attendance/{id}', [InternAttendanceController::class, 'show'])->middleware('portal.auth:admin')->name('azmedia.portal.attendance.history');
    Route::get('/graduations', [InternGraduationController::class, 'adminIndex'])->name('azmedia.portal.graduations.index');
    Route::get('/graduations/{id}', [InternGraduationController::class, 'adminDetail'])->name('azmedia.portal.graduations.detail');
    Route::post('/graduations/{id}/status', [InternGraduationController::class, 'adminUpdateStatus'])->middleware('portal.auth:admin')->name('azmedia.portal.graduations.status');
    Route::post('/graduations/{id}/toggle-item', [InternGraduationController::class, 'adminToggleItem'])->middleware('portal.auth:admin')->name('azmedia.portal.graduations.toggle');
    Route::get('/graduations/{id}/referral-cv', [InternGraduationController::class, 'adminDownloadCV'])->name('azmedia.portal.graduations.cv');
});

// Giữ lại trang thời trang cũ tại /fashion
Route::get('/fashion', [IndexController::class, 'index'])->name('fashion.home');
Route::get('/user/logout', [IndexController::class, 'UserLogout'])->name('user.logout');
Route::get('/user/profile', [IndexController::class, 'UserProfile'])->name('user.profile');
Route::post('/user/profile/store', [IndexController::class, 'UserProfileStore'])->name('user.profile.store');
Route::get('/user/change/password', [IndexController::class, 'UserChangePassword'])->name('change.password');
Route::post('/user/password/update', [IndexController::class, 'UserPasswordUpdate'])->name('user.password.update');


// All Routes thương hiệu Admin
Route::prefix('brand')->group(function(){
    Route::get('/view', [BrandController::class, 'BrandView'])->name('all.brand');
    Route::post('/store', [BrandController::class, 'BrandStore'])->name('brand.store');
    Route::get('/edit/{id}', [BrandController::class, 'BrandEdit'])->name('brand.edit');
    Route::post('/update', [BrandController::class, 'BrandUpdate'])->name('brand.update');
    Route::get('/delete/{id}', [BrandController::class, 'BrandDelete'])->name('brand.delete');
});

// Admin Category
Route::prefix('category')->group(function(){
    Route::get('/view', [CategoryController::class, 'CategoryView'])->name('all.category');
    Route::post('/store', [CategoryController::class, 'CategoryStore'])->name('category.store');
    Route::get('/edit/{id}', [CategoryController::class, 'CategoryEdit'])->name('category.edit');
    Route::post('/update/{id}', [CategoryController::class, 'CategoryUpdate'])->name('category.update');
    Route::get('/delete/{id}', [CategoryController::class, 'CategoryDelete'])->name('category.delete');

// Admin Sub Category
    Route::get('/sub/view', [SubCategoryController::class, 'SubCategoryView'])->name('all.subcategory');
    Route::post('/sub/store', [SubCategoryController::class, 'SubCategoryStore'])->name('subcategory.store');
    Route::get('/sub/edit/{id}', [SubCategoryController::class, 'SubCategoryEdit'])->name('subcategory.edit');
    Route::post('/update', [SubCategoryController::class, 'SubCategoryUpdate'])->name('subcategory.update');
    Route::get('/sub/delete/{id}', [SubCategoryController::class, 'SubCategoryDelete'])->name('subcategory.delete');


// Admin Sub->Sub Category
    Route::get('/sub/sub/view', [SubCategoryController::class, 'SubSubCategoryView'])->name('all.subsubcategory');
    Route::get('/subcategory/ajax/{category_id}', [SubCategoryController::class, 'GetSubCategory']);
    Route::get('/sub-subcategory/ajax/{subcategory_id}', [SubCategoryController::class, 'GetSubSubCategory']);
    Route::post('/sub/sub/store', [SubCategoryController::class, 'SubSubCategoryStore'])->name('subsubcategory.store');
    Route::get('/sub/sub/edit/{id}', [SubCategoryController::class, 'SubSubCategoryEdit'])->name('subsubcategory.edit');
    Route::post('/sub/update', [SubCategoryController::class, 'SubSubCategoryUpdate'])->name('subsubcategory.update');
    Route::get('/sub/sub/delete/{id}', [SubCategoryController::class, 'SubSubCategoryDelete'])->name('subsubcategory.delete');

});

// Routes sản phẩm Admin
Route::prefix('product')->group(function(){
    Route::get('/add', [ProductController::class, 'AddProduct'])->name('add-product');
    Route::post('/store', [ProductController::class, 'StoreProduct'])->name('product-store');
    Route::get('/manage', [ProductController::class, 'ManageProduct'])->name('manage-product');
    Route::get('/edit/{id}', [ProductController::class, 'EditProduct'])->name('product.edit');
    Route::post('/data/update', [ProductController::class, 'ProductDataUpdate'])->name('product-update');
    Route::post('/image/update', [ProductController::class, 'MultiImageUpdate'])->name('update-product-image');
    Route::post('/thambnail/update', [ProductController::class, 'ThambnailImageUpdate'])->name('update-product-thambnail');
    Route::get('/multiimg/delete/{id}', [ProductController::class, 'MultiImageDelete'])->name('product.multiimg.delete');
    Route::get('/inactive/{id}', [ProductController::class, 'ProductInactive'])->name('product.inactive');
    Route::get('/active/{id}', [ProductController::class, 'ProductActive'])->name('product.active');
    Route::get('/delete/{id}', [ProductController::class, 'ProductDelete'])->name('product.delete');

});


//  Slider của Admin
Route::prefix('slider')->group(function(){
    Route::get('/view', [SliderController::class, 'SliderView'])->name('manage-slider');
    Route::post('/store', [SliderController::class, 'SliderStore'])->name('slider.store');
    Route::get('/edit/{id}', [SliderController::class, 'SliderEdit'])->name('slider.edit');
    Route::post('/update', [SliderController::class, 'SliderUpdate'])->name('slider.update');
    Route::get('/delete/{id}', [SliderController::class, 'SliderDelete'])->name('slider.delete');
    Route::get('/inactive/{id}', [SliderController::class, 'SliderInactive'])->name('slider.inactive');
    Route::get('/active/{id}', [SliderController::class, 'SliderActive'])->name('slider.active');

});



//// tất cả route phần Frontend /////

// Frontend chi tiết sản phẩm
Route::get('/product/details/{id}/{slug}', [IndexController::class, 'ProductDetails']);


Route::get('/contact', [IndexController::class, 'contact'])->name('contact');


// Frontend Product Tags Page
Route::get('/product/tag/{tag}', [IndexController::class, 'TagWiseProduct']);

// Frontend Category wise Data
Route::get('/category/product/{cat_id}/{slug}', [IndexController::class, 'CatWiseProduct'])->name('category.product');

// Frontend SubCategory wise Data
Route::get('/subcategory/product/{subcat_id}/{slug}', [IndexController::class, 'SubCatWiseProduct']);

// Frontend Sub-SubCategory wise Data
Route::get('/subsubcategory/product/{subsubcat_id}/{slug}', [IndexController::class, 'SubSubCatWiseProduct']);

// Product View Modal with Ajax
Route::get('/product/view/modal/{id}', [IndexController::class, 'ProductViewAjax']);


// Add to Cart Store Data
Route::post('/cart/data/store/{id}', [CartController::class, 'AddToCart'])->name("cart");

// Get Data from mini cart
Route::get('/product/mini/cart/', [CartController::class, 'AddMiniCart']);

// Remove mini cart
Route::get('/minicart/product-remove/{rowId}', [CartController::class, 'RemoveMiniCart']);

// Add to Wishlist
Route::post('/add-to-wishlist/{product_id}', [CartController::class, 'AddToWishlist']);

Route::get('/wishlist', [WishlistController::class, 'ViewWishlist'])->name('wishlist');

///////////////////  User phải đăng nhập mới thực hiện  ////
Route::group(['prefix'=>'user','middleware' => ['user','auth'],'namespace'=>'User'],function(){
// Wishlist page
    
    Route::get('/get-wishlist-product', [WishlistController::class, 'GetWishlistProduct']);
    Route::get('/wishlist-remove/{id}', [WishlistController::class, 'RemoveWishlistProduct']);
    Route::post('/stripe/order', [StripeController::class, 'StripeOrder'])->name('stripe.order');
    Route::post('/cash/order', [CashController::class, 'CashOrder'])->name('cash.order');
    Route::get('/my/orders', [AllUserController::class, 'MyOrders'])->name('my.orders');
    Route::get('/order_details/{order_id}', [AllUserController::class, 'OrderDetails']);
    Route::get('/invoice_download/{order_id}', [AllUserController::class, 'InvoiceDownload']);
    Route::post('/return/order/{order_id}', [AllUserController::class, 'ReturnOrder'])->name('return.order');
    Route::get('/return/order/list', [AllUserController::class, 'ReturnOrderList'])->name('return.order.list');
    Route::get('/cancel/orders', [AllUserController::class, 'CancelOrders'])->name('cancel.orders');

});



//  Frontend Blog Show Routes 

Route::get('/blog', [HomeBlogController::class, 'AddBlogPost'])->name('home.blog');
Route::get('/post/details/{id}', [HomeBlogController::class, 'DetailsBlogPost'])->name('post.details');
Route::get('/blog/category/post/{category_id}', [HomeBlogController::class, 'HomeBlogCatPost']);



// My Cart Page All Routes
Route::get('/mycart', [CartPageController::class, 'MyCart'])->name('mycart');
Route::get('/user/get-cart-product', [CartPageController::class, 'GetCartProduct']);
Route::get('/user/cart-remove/{rowId}', [CartPageController::class, 'RemoveCartProduct']);
Route::get('/cart-increment/{rowId}', [CartPageController::class, 'CartIncrement']);
Route::get('/cart-decrement/{rowId}', [CartPageController::class, 'CartDecrement']);


// Admin Coupons All Routes
Route::prefix('coupons')->group(function(){
    Route::get('/view', [CouponController::class, 'CouponView'])->name('manage-coupon');
    Route::post('/store', [CouponController::class, 'CouponStore'])->name('coupon.store');
    Route::get('/edit/{id}', [CouponController::class, 'CouponEdit'])->name('coupon.edit');
    Route::post('/update/{id}', [CouponController::class, 'CouponUpdate'])->name('coupon.update');
    Route::get('/delete/{id}', [CouponController::class, 'CouponDelete'])->name('coupon.delete');

});



// Frontend Coupon Option

Route::post('/coupon-apply', [CartController::class, 'CouponApply']);
Route::get('/coupon-calculation', [CartController::class, 'CouponCalculation']);
Route::get('/coupon-remove', [CartController::class, 'CouponRemove']);

// Checkout Routes
Route::get('/checkout', [CartController::class, 'CheckoutCreate'])->name('checkout');
Route::post('/checkout/store', [CheckoutController::class, 'CheckoutStore'])->name('checkout.store');



// Admin Order All Routes

Route::prefix('orders')->group(function(){
    Route::get('/pending/orders', [OrderController::class, 'PendingOrders'])->name('pending-orders');
    Route::get('/pending/orders/details/{order_id}', [OrderController::class, 'PendingOrdersDetails'])->name('pending.order.details');
    Route::get('/confirmed/orders', [OrderController::class, 'ConfirmedOrders'])->name('confirmed-orders');
    Route::get('/processing/orders', [OrderController::class, 'ProcessingOrders'])->name('processing-orders');
    Route::get('/shipped/orders', [OrderController::class, 'ShippedOrders'])->name('shipped-orders');
    Route::get('/delivered/orders', [OrderController::class, 'DeliveredOrders'])->name('delivered-orders');
    Route::get('/cancel/orders', [OrderController::class, 'CancelOrders'])->name('cancel-orders');

// cập nhật trạng thái đơn hàng
    Route::get('/pending/confirm/{order_id}', [OrderController::class, 'PendingToConfirm'])->name('pending-confirm');
    Route::get('/pending/cancel/{order_id}', [OrderController::class, 'PendingToCancel'])->name('pending-cancel');
    Route::get('/confirm/processing/{order_id}', [OrderController::class, 'ConfirmToProcessing'])->name('confirm.processing');
    Route::get('/processing/shipped/{order_id}', [OrderController::class, 'ProcessingToShipped'])->name('processing.shipped');
    Route::get('/shipped/delivered/{order_id}', [OrderController::class, 'ShippedToDelivered'])->name('shipped.delivered');
    Route::get('/invoice/download/{order_id}', [OrderController::class, 'AdminInvoiceDownload'])->name('invoice.download');
    Route::get('/delete/{order_id}', [OrderController::class, 'AdminOrderDelete'])->name('order.delete');

});

// Admin thống kê Routes
Route::prefix('reports')->group(function(){
    Route::get('/view', [ReportController::class, 'ReportView'])->name('all-reports');
    Route::post('/search/by/date', [ReportController::class, 'ReportByDate'])->name('search-by-date');
    Route::post('/search/by/month', [ReportController::class, 'ReportByMonth'])->name('search-by-month');
    Route::post('/search/by/year', [ReportController::class, 'ReportByYear'])->name('search-by-year');

});



// Admin Get All User Routes
Route::prefix('alluser')->group(function(){
    Route::get('/view', [AdminProfileController::class, 'AllUsers'])->name('all-users');
    Route::get('/delete/{id}', [AdminProfileController::class, 'UserDelete'])->name('user.delete');
});


// Admin Blog  Routes
Route::prefix('blog')->group(function(){
    Route::get('/category', [BlogController::class, 'BlogCategory'])->name('blog.category');
    Route::post('/store', [BlogController::class, 'BlogCategoryStore'])->name('blogcategory.store');
    Route::get('/category/edit/{id}', [BlogController::class, 'BlogCategoryEdit'])->name('blog.category.edit');
    Route::post('/update', [BlogController::class, 'BlogCategoryUpdate'])->name('blogcategory.update');

// Admin View Blog Post Routes
    Route::get('/list/post', [BlogController::class, 'ListBlogPost'])->name('list.post');
    Route::get('/add/post', [BlogController::class, 'AddBlogPost'])->name('add.post');
    Route::post('/post/store', [BlogController::class, 'BlogPostStore'])->name('post-store');

});





// Admin đơn hàng hoàn trả Routes
Route::prefix('return')->group(function(){
    Route::get('/admin/request', [ReturnController::class, 'ReturnRequest'])->name('return.request');
    Route::get('/admin/return/approve/{order_id}', [ReturnController::class, 'ReturnRequestApprove'])->name('return.approve');
    Route::get('/admin/all/request', [ReturnController::class, 'ReturnAllRequest'])->name('all.request');

});




// Admin quản lý kho hàng Routes
Route::prefix('stock')->group(function(){
    Route::get('/product', [ProductController::class, 'ProductStock'])->name('product.stock');
});




/// Search sản phẩm Route
Route::post('/search', [IndexController::class, 'ProductSearch'])->name('product.search');

Route::post('search-product', [IndexController::class, 'SearchProduct']);
