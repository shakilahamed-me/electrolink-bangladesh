<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ServicesController;
use App\Http\Controllers\Admin\HomeFaqController;
use App\Http\Controllers\Admin\SiteInfoController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\KnowledgeController;
use App\Http\Controllers\Admin\NewsEventController;
use App\Http\Controllers\Admin\SystemLogController;
use App\Http\Controllers\Admin\FooterMenuController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\IndustriesController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\VisitorLogController;
use App\Http\Controllers\Admin\ProductStockController;
use App\Http\Controllers\Admin\SystemErrorLogController;
use App\Http\Controllers\Admin\KnowledgeCenterController;
use App\Http\Controllers\Admin\SolutionsController;
use App\Http\Controllers\Admin\OurBusinessController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\WhyItMatterController;
use App\Http\Controllers\Admin\HomeAboutController;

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

// Auth::routes();

Route::get('/max8483/layout', function () {
    return view('admins.layouts.sample');
});

Route::get('/', [LoginController::class, 'loginPage'])->name('adminLogin')->middleware('AuthCheck');
Route::get('login', [LoginController::class, 'loginPage'])->name('admin.login')->middleware('AuthCheck');
Route::post('login', [LoginController::class, 'loginAction'])->name('admin.loginAction')->middleware('AuthCheck');
Route::get('logout', [LoginController::class, 'logout'])->name('admin.logout');

Route::get('forgot-password', [\App\Http\Controllers\Admin\PasswordResetController::class, 'forgotForm'])->name('admin.password.forgot');
Route::post('forgot-password', [\App\Http\Controllers\Admin\PasswordResetController::class, 'sendLink'])->name('admin.password.forgot.send')->middleware('throttle:5,1');
Route::get('reset-password/{token}', [\App\Http\Controllers\Admin\PasswordResetController::class, 'resetForm'])->name('admin.password.reset.form');
Route::post('reset-password', [\App\Http\Controllers\Admin\PasswordResetController::class, 'reset'])->name('admin.password.reset.update')->middleware('throttle:10,1');

Route::group(['middleware' => 'AdminAuth', 'as' => 'admin.'], function () {

    Route::post('image-upload', [DashboardController::class, 'imgUpload'])->name('imageUpload');

    Route::group(['prefix' => 'dashboard', 'as' => 'dashboard'], function () {
        Route::get('/', [DashboardController::class, 'index']);
    });

    Route::match(['get', 'post'], '/change-password', [AdminController::class, 'changePassword'])->name('changepassword');

    // for comapany information
    Route::group(['prefix' => 'site-info', 'as' => 'siteInfo.'], function () {

        Route::get('/', [SiteInfoController::class, 'index'])->name('index');

        Route::post('/', [SiteInfoController::class, 'store'])->name('store');
    });

    // for role
    Route::group(['prefix' => 'role', 'as' => 'role.'], function () {

        Route::get('/', [RoleController::class, 'index'])->name('index');

        Route::get('/status/change', [RoleController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [RoleController::class, 'edit'])->name('edit');

        Route::post('/update', [RoleController::class, 'update'])->name('update');

        Route::post('/', [RoleController::class, 'store'])->name('store');

        Route::get('/create', [RoleController::class, 'create'])->name('create');

        Route::delete('/{id}', [RoleController::class, 'destroy'])->name('delete');
    });

    // for Module
    Route::group(['prefix' => 'module', 'as' => 'module.'], function () {

        Route::get('/', [ModuleController::class, 'index'])->name('index');

        Route::get('/status/change', [ModuleController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [ModuleController::class, 'edit'])->name('edit');

        Route::put('/update', [ModuleController::class, 'update'])->name('update');

        Route::post('/', [ModuleController::class, 'store'])->name('store');

        Route::get('/create', [ModuleController::class, 'create'])->name('create');

        Route::delete('/{id}', [ModuleController::class, 'destroy'])->name('delete');
    });



    // for permission entry
    Route::group(['prefix' => 'permission', 'as' => 'permission.'], function () {

        Route::get('/', [PermissionController::class, 'index'])->name('index');

        Route::get('/status/change', [PermissionController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [PermissionController::class, 'edit'])->name('edit');

        Route::post('/update', [PermissionController::class, 'update'])->name('update');

        Route::post('/', [PermissionController::class, 'store'])->name('store');

        Route::get('/create', [PermissionController::class, 'create'])->name('create');

        Route::delete('/{id}', [PermissionController::class, 'destroy'])->name('delete');
    });

    // for admins
    Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

        Route::get('/', [AdminController::class, 'index'])->name('index');

        Route::get('/status/change', [AdminController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [AdminController::class, 'edit'])->name('edit');

        Route::post('/update', [AdminController::class, 'update'])->name('update');

        Route::post('/', [AdminController::class, 'store'])->name('store');

        Route::get('/create', [AdminController::class, 'create'])->name('create');

        Route::delete('/{id}', [AdminController::class, 'destroy'])->name('delete');
    });


    // for Sliders
    Route::group(['prefix' => 'slider', 'as' => 'slider.'], function () {

        Route::get('/', [SliderController::class, 'index'])->name('index');

        Route::get('/status/change', [SliderController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [SliderController::class, 'edit'])->name('edit');

        Route::post('/update', [SliderController::class, 'update'])->name('update');

        Route::post('/', [SliderController::class, 'store'])->name('store');

        Route::get('/create', [SliderController::class, 'create'])->name('create');

        Route::delete('/{id}', [SliderController::class, 'destroy'])->name('delete');
    });

    // for Banners
    Route::group(['prefix' => 'banner', 'as' => 'banner.'], function () {

        Route::get('/', [BannerController::class, 'index'])->name('index');

        Route::get('/status/change', [BannerController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [BannerController::class, 'edit'])->name('edit');

        Route::put('/update', [BannerController::class, 'update'])->name('update');

        Route::post('/', [BannerController::class, 'store'])->name('store');

        Route::get('/create', [BannerController::class, 'create'])->name('create');

        Route::delete('/{id}', [BannerController::class, 'destroy'])->name('delete');
    });

    // for Brands
    Route::group(['prefix' => 'brand', 'as' => 'brand.'], function () {

        Route::get('/', [BrandController::class, 'index'])->name('index');

        Route::get('/status/change', [BrandController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [BrandController::class, 'edit'])->name('edit');

        Route::post('/update', [BrandController::class, 'update'])->name('update');

        Route::post('/', [BrandController::class, 'store'])->name('store');

        Route::get('/create', [BrandController::class, 'create'])->name('create');

        Route::delete('/{id}', [BrandController::class, 'destroy'])->name('delete');
    });

    // for Brands
    Route::group(['prefix' => 'gallery', 'as' => 'gallery.'], function () {

        Route::get('/', [GalleryController::class, 'index'])->name('index');
        Route::get('/status/change', [GalleryController::class, 'changeStatus'])->name('status.change');
        Route::get('/{id}/edit', [GalleryController::class, 'edit'])->name('edit');
        Route::post('/update', [GalleryController::class, 'update'])->name('update');
        Route::post('/', [GalleryController::class, 'store'])->name('store');
        Route::get('/create', [GalleryController::class, 'create'])->name('create');
        Route::delete('/{id}', [GalleryController::class, 'destroy'])->name('delete');
    });


    // for Unit
    Route::group(['prefix' => 'unit', 'as' => 'unit.'], function () {

        Route::get('/', [UnitController::class, 'index'])->name('index');

        Route::get('/status/change', [UnitController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [UnitController::class, 'edit'])->name('edit');

        Route::post('/update', [UnitController::class, 'update'])->name('update');

        Route::post('/', [UnitController::class, 'store'])->name('store');

        Route::get('/create', [UnitController::class, 'create'])->name('create');

        Route::delete('/{id}', [UnitController::class, 'destroy'])->name('delete');
    });


    // for faq
    Route::group(['prefix' => 'faq', 'as' => 'faq.'], function () {

        Route::get('/', [FaqController::class, 'index'])->name('index');

        Route::get('/status/change', [FaqController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [FaqController::class, 'edit'])->name('edit');

        Route::post('/update', [FaqController::class, 'update'])->name('update');

        Route::post('/', [FaqController::class, 'store'])->name('store');

        Route::get('/create', [FaqController::class, 'create'])->name('create');

        Route::delete('/{id}', [FaqController::class, 'destroy'])->name('delete');
    });


    // Main Category Routes
    Route::prefix('category/main')->name('category.main.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexMain'])->name('index');
        Route::get('/{id}/edit',[CategoryController::class,'editMain'])->name('edit');
        Route::get('/create', [CategoryController::class, 'createMain'])->name('create');
    });

    // Sub Category Routes
    Route::prefix('category/sub')->name('category.sub.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexSub'])->name('index');
        Route::get('/{id}/edit',[CategoryController::class,'editSub'])->name('edit');
        Route::get('/create', [CategoryController::class, 'createSub'])->name('create');
    });

    // Sub-sub Category Routes
    Route::prefix('category/child')->name('category.child.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexChild'])->name('index');
        Route::get('/create', [CategoryController::class, 'createChild'])->name('create');
        Route::get('/{id}/edit',[CategoryController::class,'editChilde'])->name('edit');
    });

    // Common Store / Update / Delete / Status
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::post('/category/update', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.delete');
    Route::get('/category/status/change', [CategoryController::class, 'changeStatus'])->name('category.status.change');
    Route::get('/category/load/child/category', [CategoryController::class, 'loadChildCategory'])->name('category.loadSubCategory');
    Route::get('/admin/category/get-subcategories', [CategoryController::class, 'getSubCategories'])->name('category.getSubCategories');
    Route::get('/admin/category/get-child-categories', [CategoryController::class, 'getChildCategories'])->name('category.getChildCategories');
    Route::get('/admin/category/get-main-categories-by-module', [CategoryController::class, 'getMainCategoriesByModule'])->name('category.getMainCategoriesByModule');



    // for footer Menu
    Route::group(['prefix' => 'footer-menu', 'as' => 'footerMenu.'], function () {

        Route::get('/', [FooterMenuController::class, 'index'])->name('index');

        Route::get('/status/change', [FooterMenuController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [FooterMenuController::class, 'edit'])->name('edit');

        Route::post('/update', [FooterMenuController::class, 'update'])->name('update');

        Route::post('/', [FooterMenuController::class, 'store'])->name('store');

        Route::get('/create', [FooterMenuController::class, 'create'])->name('create');

        Route::delete('/{id}', [FooterMenuController::class, 'destroy'])->name('delete');

        Route::get('/load/child/menu', [FooterMenuController::class, 'loadChildMenu'])->name('loadChildMenu');
    });

    // for footer Blog
    Route::group(['prefix' => 'blog', 'as' => 'blog.'], function () {

        Route::get('/', [BlogController::class, 'index'])->name('index');

        Route::get('/status/change', [BlogController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [BlogController::class, 'edit'])->name('edit');

        Route::post('/update', [BlogController::class, 'update'])->name('update');

        Route::post('/', [BlogController::class, 'store'])->name('store');

        Route::get('/create', [BlogController::class, 'create'])->name('create');

        Route::delete('/{id}', [BlogController::class, 'destroy'])->name('delete');

        Route::get('/load/child/menu', [BlogController::class, 'loadChildMenu'])->name('loadChildMenu');
    });

    // for footer Blog
    Route::group(['prefix' => 'legal_pages', 'as' => 'legal_pages.'], function () {

        Route::get('/', [ContentController::class, 'index'])->name('index');

        Route::get('/status/change', [ContentController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [ContentController::class, 'edit'])->name('edit');

        Route::post('/update', [ContentController::class, 'update'])->name('update');

        Route::post('/', [ContentController::class, 'store'])->name('store');

        Route::get('/create', [ContentController::class, 'create'])->name('create');

        Route::delete('/{id}', [ContentController::class, 'destroy'])->name('delete');

        Route::get('/load/child/menu', [ContentController::class, 'loadChildMenu'])->name('loadChildMenu');
    });

    // for newsevent
    Route::group(['prefix' => 'newsevent', 'as' => 'newsevent.'], function () {

        Route::get('/', [NewsEventController::class, 'index'])->name('index');

        Route::get('/status/change', [NewsEventController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [NewsEventController::class, 'edit'])->name('edit');

        Route::post('/update', [NewsEventController::class, 'update'])->name('update');

        Route::post('/', [NewsEventController::class, 'store'])->name('store');

        Route::get('/create', [NewsEventController::class, 'create'])->name('create');

        Route::delete('/{id}', [NewsEventController::class, 'destroy'])->name('delete');
    });

    // for feature
    Route::group(['prefix' => 'feature', 'as' => 'feature.'], function () {
        Route::get('/', [FeatureController::class, 'index'])->name('index');
        Route::get('/status/change', [FeatureController::class, 'changeStatus'])->name('status.change');
        Route::get('/{id}/edit', [FeatureController::class, 'edit'])->name('edit');
        Route::post('/update', [FeatureController::class, 'update'])->name('update');
        Route::post('/', [FeatureController::class, 'store'])->name('store');
        Route::get('/create', [FeatureController::class, 'create'])->name('create');
        Route::delete('/{id}', [FeatureController::class, 'destroy'])->name('delete');
    });

    // for why it matter
    Route::group(['prefix' => 'why-it-matter', 'as' => 'why-it-matter.'], function () {
        Route::get('/', [WhyItMatterController::class, 'index'])->name('index');
        Route::get('/status/change', [WhyItMatterController::class, 'changeStatus'])->name('status.change');
        Route::get('/{id}/edit', [WhyItMatterController::class, 'edit'])->name('edit');
        Route::post('/update', [WhyItMatterController::class, 'update'])->name('update');
        Route::post('/', [WhyItMatterController::class, 'store'])->name('store');
        Route::get('/create', [WhyItMatterController::class, 'create'])->name('create');
        Route::delete('/{id}', [WhyItMatterController::class, 'destroy'])->name('delete');
    });




    // route for services
    Route::group(['prefix' => 'service', 'as' => 'service.'], function () {

        Route::get('/', [ServicesController::class, 'index'])->name('index');

        Route::get('/status/change', [ServicesController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [ServicesController::class, 'edit'])->name('edit');

        Route::post('/update', [ServicesController::class, 'update'])->name('update');

        Route::post('/', [ServicesController::class, 'store'])->name('store');

        Route::get('/create', [ServicesController::class, 'create'])->name('create');

        Route::delete('/{id}', [ServicesController::class, 'destroy'])->name('delete');
    });

    // route for home faqs
    Route::group(['prefix' => 'homeFaq', 'as' => 'homeFaq.'], function () {
        Route::get('/', [HomeFaqController::class, 'index'])->name('index');
        Route::get('/create', [HomeFaqController::class, 'create'])->name('create');
        Route::post('/', [HomeFaqController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [HomeFaqController::class, 'edit'])->name('edit');
        Route::post('/update', [HomeFaqController::class, 'update'])->name('update');
        Route::delete('/{id}', [HomeFaqController::class, 'destroy'])->name('delete');
        Route::get('/status/change', [HomeFaqController::class, 'changeStatus'])->name('status.change');
    });

    // route for feedback
    Route::group(['prefix' => 'feedback', 'as' => 'feedback.'], function () {

        Route::get('/', [FeedbackController::class, 'index'])->name('index');

        Route::get('/status/change', [FeedbackController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [FeedbackController::class, 'edit'])->name('edit');

        Route::post('/update', [FeedbackController::class, 'update'])->name('update');

        Route::post('/', [FeedbackController::class, 'store'])->name('store');

        Route::get('/create', [FeedbackController::class, 'create'])->name('create');

        Route::delete('/{id}', [FeedbackController::class, 'destroy'])->name('delete');
    });

    // for Customer
    Route::group(['prefix' => 'customer', 'as' => 'customer.'], function () {

        Route::get('/', [CustomerController::class, 'index'])->name('index');

        Route::get('/status/change', [CustomerController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [CustomerController::class, 'edit'])->name('edit');

        Route::post('/update', [CustomerController::class, 'update'])->name('update');

        Route::post('/', [CustomerController::class, 'store'])->name('store');

        Route::get('/create', [CustomerController::class, 'create'])->name('create');

        Route::delete('/{id}', [CustomerController::class, 'destroy'])->name('delete');
    });


    // for Products
    Route::group(['prefix' => 'product', 'as' => 'product.'], function () {

        Route::get('/', [ProductController::class, 'index'])->name('index');

        Route::get('/status/change', [ProductController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');

        Route::post('/update', [ProductController::class, 'update'])->name('update');

        Route::post('/', [ProductController::class, 'store'])->name('store');

        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('delete');

        Route::get('/review', [ProductController::class, 'reviewList'])->name('reviewList');
        Route::get('/review/status/change', [ProductController::class, 'reviewStatusChange'])->name('status.change.review');
        Route::delete('/review/{id}', [ProductController::class, 'destroyReview'])->name('destroyReview');
    });
    Route::post('/admin/file-upload', [ProductController::class, 'upload'])->name('fileUpload');
    Route::delete('/product-image/delete/{id}', [ProductController::class, 'deleteImage']);



    // for System Log
    Route::group(['prefix' => 'system-log', 'as' => 'systemLog.'], function () {

        Route::get('/', [SystemLogController::class, 'index'])->name('index');
    });

    // for System Error Log
    Route::group(['prefix' => 'system-error-log', 'as' => 'systemErrorLog.'], function () {

        Route::get('/', [SystemErrorLogController::class, 'index'])->name('index');
    });

    // for Visitor Log
    Route::group(['prefix' => 'visitor-log', 'as' => 'visitorLog.'], function () {

        Route::get('/', [VisitorLogController::class, 'index'])->name('index');
    });

    // for Item Log


    //for About us
    Route::group(['prefix' => 'about-us', 'as' => 'aboutUs.'],function (){
        Route::get('/', [AboutUsController::class, 'index'])->name('index');
        Route::post('/', [AboutUsController::class, 'store'])->name('store');

        Route::get('/status/change', [AboutUsController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [AboutUsController::class, 'edit'])->name('edit');

        Route::post('/update', [AboutUsController::class, 'update'])->name('update');


        Route::get('/create', [AboutUsController::class, 'create'])->name('create');

        Route::delete('/{id}', [AboutUsController::class, 'destroy'])->name('delete');
    });

    //for Our business
    Route::group(['prefix' => 'our-business', 'as' => 'ourBusiness.'],function (){
        Route::get('/', [OurBusinessController::class, 'index'])->name('index');
        Route::post('/', [OurBusinessController::class, 'store'])->name('store');
    });

    //for Contact us
    Route::group(['prefix' => 'contact-us', 'as' => 'contactUs.'], function () {

        Route::get('/', [ContactUsController::class, 'index'])->name('index');

        Route::get('/status/change', [ContactUsController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [ContactUsController::class, 'edit'])->name('edit');

        Route::post('/update', [ContactUsController::class, 'update'])->name('update');

        Route::post('/', [ContactUsController::class, 'store'])->name('store');

        Route::get('/create', [ContactUsController::class, 'create'])->name('create');

        Route::delete('/{id}', [ContactUsController::class, 'destroy'])->name('delete');
    });

    // for Admin Profile
    Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
        Route::get('/', [AdminController::class, 'profileDetails'])->name('details');
        Route::post('/update', [AdminController::class, 'updateProfile'])->name('update');
        Route::post('/update/avater', [AdminController::class, 'updateAvater'])->name('update.avater');
        Route::get('/change-password', [AdminController::class, 'changePasswordForm'])->name('password.form');
        Route::post('/change-password', [AdminController::class, 'changePassword'])->name('password.update');
    });


    Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.'], function () {
        Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');
    });
    // Industry Category Routes
    Route::prefix('industry/category/main')->name('industry.category.main.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexIndustryMain'])->name('index');
        Route::get('/{id}/edit',[CategoryController::class,'editIndustryMain'])->name('edit');
        Route::get('/create', [CategoryController::class, 'createIndustryMain'])->name('create');
    });
    Route::prefix('industry/category/sub')->name('industry.category.sub.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexIndustrySub'])->name('index');
        Route::get('/{id}/edit',[CategoryController::class,'editIndustrySub'])->name('edit');
        Route::get('/create', [CategoryController::class, 'createIndustrySub'])->name('create');
    });
    Route::prefix('industry/category/child')->name('industry.category.child.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexIndustryChild'])->name('index');
        Route::get('/create', [CategoryController::class, 'createIndustryChild'])->name('create');
        Route::get('/{id}/edit',[CategoryController::class,'editIndustryChild'])->name('edit');
    });

    // Solution Category Routes
    Route::prefix('solution/category/main')->name('solution.category.main.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexSolutionMain'])->name('index');
        Route::get('/{id}/edit',[CategoryController::class,'editSolutionMain'])->name('edit');
        Route::get('/create', [CategoryController::class, 'createSolutionMain'])->name('create');
    });
    Route::prefix('solution/category/sub')->name('solution.category.sub.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexSolutionSub'])->name('index');
        Route::get('/{id}/edit',[CategoryController::class,'editSolutionSub'])->name('edit');
        Route::get('/create', [CategoryController::class, 'createSolutionSub'])->name('create');
    });
    Route::prefix('solution/category/child')->name('solution.category.child.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexSolutionChild'])->name('index');
        Route::get('/create', [CategoryController::class, 'createSolutionChild'])->name('create');
        Route::get('/{id}/edit',[CategoryController::class,'editSolutionChild'])->name('edit');
    });

    // Resource Category Routes
    Route::prefix('resource/category/main')->name('resource.category.main.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexResourceMain'])->name('index');
        Route::get('/{id}/edit',[CategoryController::class,'editResourceMain'])->name('edit');
        Route::get('/create', [CategoryController::class, 'createResourceMain'])->name('create');
    });
    Route::prefix('resource/category/sub')->name('resource.category.sub.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexResourceSub'])->name('index');
        Route::get('/{id}/edit',[CategoryController::class,'editResourceSub'])->name('edit');
        Route::get('/create', [CategoryController::class, 'createResourceSub'])->name('create');
    });
    Route::prefix('resource/category/child')->name('resource.category.child.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexResourceChild'])->name('index');
        Route::get('/create', [CategoryController::class, 'createResourceChild'])->name('create');
        Route::get('/{id}/edit',[CategoryController::class,'editResourceChild'])->name('edit');
    });

    // Industry Routes
    Route::group(['prefix' => 'industries', 'as' => 'industries.'], function () {
        Route::get('/', [IndustriesController::class, 'index'])->name('index');
        Route::get('/status/change', [IndustriesController::class, 'changeStatus'])->name('status.change');
        Route::get('/{id}/edit', [IndustriesController::class, 'edit'])->name('edit');
        Route::post('/update', [IndustriesController::class, 'update'])->name('update');
        Route::post('/', [IndustriesController::class, 'store'])->name('store');
        Route::get('/create', [IndustriesController::class, 'create'])->name('create');
        Route::delete('/{id}', [IndustriesController::class, 'destroy'])->name('delete');
    });

    // Solution Routes
    Route::group(['prefix' => 'solutions', 'as' => 'solutions.'], function () {
        Route::get('/', [SolutionsController::class, 'index'])->name('index');
        Route::get('/status/change', [SolutionsController::class, 'changeStatus'])->name('status.change');
        Route::get('/{id}/edit', [SolutionsController::class, 'edit'])->name('edit');
        Route::post('/update', [SolutionsController::class, 'update'])->name('update');
        Route::post('/', [SolutionsController::class, 'store'])->name('store');
        Route::get('/create', [SolutionsController::class, 'create'])->name('create');
        Route::delete('/{id}', [SolutionsController::class, 'destroy'])->name('delete');
    });

    // Partner Routes
    Route::group(['prefix' => 'partner', 'as' => 'partner.'], function () {
        Route::get('/', [PartnerController::class, 'index'])->name('index');
        Route::get('/status/change', [PartnerController::class, 'changeStatus'])->name('status.change');
        Route::get('/{id}/edit', [PartnerController::class, 'edit'])->name('edit');
        Route::put('/{id}/update', [PartnerController::class, 'update'])->name('update');
        Route::post('/', [PartnerController::class, 'store'])->name('store');
        Route::get('/create', [PartnerController::class, 'create'])->name('create');
        Route::delete('/{id}', [PartnerController::class, 'destroy'])->name('delete');
    });

    // for Home About
    Route::group(['prefix' => 'home-about', 'as' => 'homeAbout.'], function () {
        Route::get('/', [HomeAboutController::class, 'index'])->name('index');
        Route::post('/', [HomeAboutController::class, 'store'])->name('store');
        Route::delete('/delete-image/{id}', [HomeAboutController::class, 'deleteImage'])->name('deleteImage');
    });

});
