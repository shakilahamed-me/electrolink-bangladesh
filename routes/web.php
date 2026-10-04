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

Route::get('/system-clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('clear-compiled');
    Artisan::call('optimize:clear');
    Artisan::call('storage:link');
    // Artisan::call('optimize');
    session()->flush('message', 'System Updated Successfully.');
    return redirect()->route('home');
});

Route::get('/optimize', function () {
    Artisan::call('optimize:clear');
    Artisan::call('config:cache');
    Artisan::call('route:cache');
    Artisan::call('view:cache');
    return "Application Optimized Successfully";
});

Route::get('/migrate', function () {
    try {
        Artisan::call('migrate', ['--force' => true]);
        $output = Artisan::output();
        return '<pre>Migration Successful!<br><br>' . $output . '</pre>';
    } catch (\Exception $e) {
        return '<pre>Migration Failed!<br><br>' . $e->getMessage() . '</pre>';
    }
});

Route::get('/debug-info', function () {
    $output = '<pre style="font-family:monospace; font-size:13px; background:#1a1a1a; color:#0f0; padding:20px;">';
    $output .= '<b style="color:#ff0;">== Server Debug Info ==</b>' . PHP_EOL . PHP_EOL;

    // PHP & Laravel version
    $output .= '<b>PHP:</b> ' . PHP_VERSION . PHP_EOL;
    $output .= '<b>Laravel:</b> ' . app()->version() . PHP_EOL;
    $output .= '<b>APP_ENV:</b> ' . env('APP_ENV') . PHP_EOL;
    $output .= '<b>APP_DEBUG:</b> ' . (env('APP_DEBUG') ? 'true' : 'false') . PHP_EOL . PHP_EOL;

    // DB Connection
    $output .= '<b>DB Connection Test:</b> ';
    try {
        \DB::connection()->getPdo();
        $output .= '<span style="color:#0f0;">✓ Connected (' . env('DB_DATABASE') . ')</span>' . PHP_EOL;
    } catch (\Exception $e) {
        $output .= '<span style="color:red;">✗ FAILED: ' . $e->getMessage() . '</span>' . PHP_EOL;
    }

    // Storage link
    $output .= '<b>Storage Link:</b> ' . (is_link(public_path('storage')) ? '<span style="color:#0f0;">✓ Exists</span>' : '<span style="color:red;">✗ Missing — run /system-clear</span>') . PHP_EOL;

    // Last 30 lines of log
    $logFile = storage_path('logs/laravel.log');
    $output .= PHP_EOL . '<b style="color:#ff0;">== Last Error Log ==</b>' . PHP_EOL;
    if (file_exists($logFile)) {
        $lines = array_slice(file($logFile), -40);
        $output .= htmlspecialchars(implode('', $lines));
    } else {
        $output .= 'No log file found.' . PHP_EOL;
    }

    $output .= '</pre>';
    return $output;
});

Route::get('/search', [WebsiteController::class, 'globalSearch'])->name('global.search');


// for websites end

Route::get('/', [WebsiteController::class, 'index'])->name('home');

Route::get('/contact', [ContactUsController::class, 'contactUs'])->name('contactUs');

Route::post('/contact-us/store', [ContactUsController::class, 'store'])->name('contactUs.store');
Route::post('/subscriptions/store', [ContactUsController::class, 'subscriptionStore'])->name('subscriptions.store');

Route::get('sitemap.xml', [WebsiteController::class, 'sitemap'])->name('sitemap');

Route::get('sitemap/{page}.xml', [WebsiteController::class, 'sitemapPage'])->name('sitemap.page');

Route::get('products', [WebsiteController::class, 'products'])->name('products');
Route::get('brands', [WebsiteController::class, 'brands'])->name('brands');
Route::get('brands/{slug}', [WebsiteController::class, 'brandDetails'])->name('brand.details');
// Route::get('products/{slug}', [WebsiteController::class, 'dynamicUrl'])->name('dynamicUrl');

Route::get('download', [WebsiteController::class, 'download'])->name('download');

Route::get('support', [WebsiteController::class, 'support'])->name('support');
Route::get('/support/{typeSlug}', [WebsiteController::class, 'supportService'])->name('support.service');
Route::get('/support/service/{slug}', [WebsiteController::class, 'supportServiceDetails'])->name('supportServiceDetails');
Route::get('/faqs', [WebsiteController::class, 'faq'])->name('support.faq');
Route::get('/faq/search', [WebsiteController::class, 'faq'])->name('faq.search');

Route::get('/sitemap.xml', function () {
    $urls = [
        url('/'),
        route('aboutUs'),
        route('contact.us'),
        route('products'),
        route('services'),
        route('projects'),
        route('gallery'),
    ];
    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($urls as $url) {
        $xml .= '<url><loc>' . $url . '</loc><lastmod>' . date('Y-m-d') . '</lastmod><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    }
    $xml .= '</urlset>';
    return response($xml)->header('Content-Type', 'text/xml');
});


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

Route::get('/resources', [WebsiteController::class, 'resources'])->name('resources');
// Redirect /resources/{slug} to /{slug} to avoid duplicate URLs (SEO fix)
Route::get('/resources/{slug}', function ($slug) {
    return redirect('/' . $slug, 301);
})->name('resource.details');

Route::get('/our-business', [WebsiteController::class, 'ourBusiness'])->name('ourBusiness');

Route::get('{slug}', [WebsiteController::class, 'handleDynamicSlug'])->name('dynamicUrl');

// Route::get('search/{search}', [WebsiteController::class, 'searchProduct'])->name('productSearch');



Route::post('/filter-products-by-category', [WebsiteController::class, 'productFilterByCategory'])->name('products.filter.by.category');

// for support and service request

// for background calls start

Route::group(['prefix' => 'ajax', 'as' => 'ajax.'], function () {

    Route::get('child/categories', [WebsiteController::class, 'getChildCategories'])->name('child.categories');

    Route::get('category/section', [WebsiteController::class, 'getCategorySection'])->name('category.section');

    Route::get('brand/section', [WebsiteController::class, 'getBrandSection'])->name('brand.section');

    Route::get('slider/section', [WebsiteController::class, 'getSliderSection'])->name('slider.section');

    Route::get('tending-product/section', [WebsiteController::class, 'getTendingProduct'])->name('tendingProduct.section');

    Route::get('random-product/section', [WebsiteController::class, 'getRandomProduct'])->name('randomProduct.section');

    Route::get('child/categories', [WebsiteController::class, 'getChildCategories'])->name('child.categories');

    Route::get('/load/child/category', [WebsiteController::class, 'loadChildCategory'])->name('loadSubCategory');

    Route::get('/add/to/white/list', [WebsiteController::class, 'addToWhiteList'])->name('addToWhiteList');

    Route::get('/load/white/list', [WebsiteController::class, 'loadFavoriteList'])->name('loadFavoriteList');

    Route::get('/store/visitor/log', [WebsiteController::class, 'storeVisitLog'])->name('storeVisitLog');

});


// compare routes
Route::get('/compare/products', [WebsiteController::class, 'comparePage'])->name('compare.page');
Route::post('/ajax/get-compare-products', [WebsiteController::class, 'getCompareProducts'])->name('ajax.getCompareProducts');
// for background calls end
