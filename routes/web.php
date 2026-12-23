<?php


use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Website\AboutUsController;
use App\Http\Controllers\Website\WebsiteController;
use App\Http\Controllers\Website\ContactUsController;
use App\Http\Controllers\Website\ServiceRequestController;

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

// for system clear

Route::middleware('AdminAuth')->group(function () {
    Route::get('/system-clear', function () {
        Artisan::call('cache:clear');
        Artisan::call('route:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        Artisan::call('clear-compiled');
        Artisan::call('optimize:clear');
        Artisan::call('storage:link');
        session()->flush('message', 'System Updated Successfully.');
        return redirect()->route('home')->header('X-LiteSpeed-Purge', '*');
    });

    Route::get('/optimize', function () {
        Artisan::call('optimize:clear');
        Artisan::call('config:cache');
        Artisan::call('route:cache');
        Artisan::call('view:cache');
        return "Application Optimized Successfully";
    });
});

Route::get('/search', [WebsiteController::class, 'globalSearch'])->name('global.search')->middleware('throttle:60,1');


// for websites end

Route::get('/', [WebsiteController::class, 'index'])->name('home');

Route::get('/contact', [ContactUsController::class, 'contactUs'])->name('contactUs');

Route::post('/contact-us/store', [ContactUsController::class, 'store'])->name('contactUs.store')->middleware('throttle:5,1');
Route::post('/subscriptions/store', [ContactUsController::class, 'subscriptionStore'])->name('subscriptions.store')->middleware('throttle:10,1');

Route::get('sitemap.xml', [WebsiteController::class, 'sitemap'])->name('sitemap');

Route::get('sitemap/{page}.xml', [WebsiteController::class, 'sitemapPage'])->name('sitemap.page');

Route::get('products', [WebsiteController::class, 'products'])->name('products');
Route::get('products/catalog', [WebsiteController::class, 'productCatalog'])->name('products.catalog');
Route::get('brands', [WebsiteController::class, 'brands'])->name('brands');
Route::get('brands/{slug}', [WebsiteController::class, 'brandDetails'])->name('brand.details');

Route::get('download', [WebsiteController::class, 'download'])->name('download');

Route::get('support', [WebsiteController::class, 'support'])->name('support');
Route::get('/support/{typeSlug}', [WebsiteController::class, 'supportService'])->name('support.service');
Route::get('/support/service/{slug}', [WebsiteController::class, 'supportServiceDetails'])->name('supportServiceDetails');
Route::get('/faqs', [WebsiteController::class, 'faq'])->name('support.faq');
Route::get('/faq/search', [WebsiteController::class, 'faq'])->name('faq.search');




Route::get('/news', [WebsiteController::class, 'news'])->name('news');
Route::get('/news/detail/{slug}', [WebsiteController::class, 'newsDetails'])->name('news.details');

Route::get('/services', [WebsiteController::class, 'services'])->name('services');
Route::get('/services/{slug}', [WebsiteController::class, 'serviceDetails'])->name('services.details');

Route::get('/projects', [WebsiteController::class, 'projects'])->name('projects');
Route::get('/projects/{slug}', [WebsiteController::class, 'projectsDetails'])->name('projects.details');

Route::get('/news/events', [WebsiteController::class, 'events'])->name('events');
Route::get('/news/events/detail/{slug}', [WebsiteController::class, 'eventsDetails'])->name('events.details');

Route::get('/gallery', [WebsiteController::class, 'gallery'])->name('gallery');

Route::get('/about-us', [AboutUsController::class, 'aboutUs'])->name('aboutUs');

Route::get('/industries', [WebsiteController::class, 'industries'])->name('industries');
Route::get('/activities', [WebsiteController::class, 'activities'])->name('activities');
// Redirect /activities/{slug} to /{slug} to avoid duplicate URLs (SEO fix)
Route::get('activities/{slug}', function ($slug) {
    return redirect('/' . $slug, 301);
})->name('activitesDetails');

Route::get('/solutions', [WebsiteController::class, 'solutions'])->name('solutions');
// Route::get('/projects/{slug}', [WebsiteController::class, 'projectsDetails'])->name('projects.details');

Route::get('/blog', [WebsiteController::class, 'resources'])->name('resources');
Route::get('/resources', function () {
    return redirect()->route('resources', [], 301);
});
// Redirect /resources/{slug} to /{slug} to avoid duplicate URLs (SEO fix)
Route::get('/resources/{slug}', function ($slug) {
    return redirect('/' . $slug, 301);
})->name('resource.details');

// for support and service request
Route::get('/request-service', [ServiceRequestController::class, 'requestForServices'])->name('requestForServices');
Route::post('/request-service', [ServiceRequestController::class, 'store'])->name('requestForServices.store')->middleware('throttle:5,1');

Route::get('{slug}', [WebsiteController::class, 'handleDynamicSlug'])->name('dynamicUrl');

Route::post('/filter-products-by-category', [WebsiteController::class, 'productFilterByCategory'])->name('products.filter.by.category');

// for background calls start

Route::group(['prefix' => 'ajax', 'as' => 'ajax.'], function () {

    Route::get('child/categories', [WebsiteController::class, 'getChildCategories'])->name('child.categories');

    Route::get('category/section', [WebsiteController::class, 'getCategorySection'])->name('category.section');

    Route::get('slider/section', [WebsiteController::class, 'getSliderSection'])->name('slider.section');

    Route::get('random-product/section', [WebsiteController::class, 'getRandomProduct'])->name('randomProduct.section');

    Route::get('/load/child/category', [WebsiteController::class, 'loadChildCategory'])->name('loadSubCategory');

    Route::get('/store/visitor/log', [WebsiteController::class, 'storeVisitLog'])->name('storeVisitLog')->middleware('throttle:60,1');

});


// compare routes
Route::get('/compare/products', [WebsiteController::class, 'comparePage'])->name('compare.page');
Route::post('/ajax/get-compare-products', [WebsiteController::class, 'getCompareProducts'])->name('ajax.getCompareProducts');
// for background calls end

// 404 Fallback Redirect to Home
Route::fallback(function () {
    return redirect()->route('home');
});
