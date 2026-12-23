<?php

namespace App\Http\Controllers\Website;

use Exception;
use Carbon\Carbon;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Service;
use App\Models\Category;
use Illuminate\View\View;
use App\Models\FooterMenu;
// use App\Repositories\ProductRepository;
use App\Models\VisitorLog;
use App\Traits\SystemTrait;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProductVariation;
use App\Repositories\BannerRepository;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Repositories\BlogRepository;
use App\Repositories\BrandRepository;
use Illuminate\Http\RedirectResponse;
use App\Repositories\SliderRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\FaqRepository;
use App\Repositories\FeatureRepository;
use App\Repositories\FeedbackRepository;
use App\Repositories\GalleryRepository;
use App\Repositories\ServicesRepository;;

use App\Repositories\NewsEventRepository;
use App\Repositories\PartnerRepository;
use Illuminate\Routing\Controller as BaseController;

class WebsiteController extends BaseController
{
    /**
     * Homepage data for website
     *
     * @return void
     */
    use SystemTrait;

    protected $productService,
        $categoryRepository,
        // $productRepository,
        $brandRepository,
        $sliderRepository,
        $blogRepository,
        $bannerRepository,
        $newseventRepository,
        $feedbackRepository,
        $faqRepository,
        $homeFaqRepository,
        $galleryRepository,
        $featureRepository,
        $partnerRepository,
        $serviceRepository;

    public function __construct(
        CategoryRepository $categoryRepository,
        // ProductRepository $productRepository,
        BrandRepository $brandRepository,
        SliderRepository $sliderRepository,
        ProductService $productService,
        BlogRepository $blogRepository,
        NewsEventRepository $newseventRepository,
        ServicesRepository $serviceRepository,
        FeedbackRepository $feedbackRepository,
        BannerRepository $bannerRepository,
        GalleryRepository $galleryRepository,
        FeatureRepository $featureRepository,
        FaqRepository $faqRepository,
        \App\Repositories\HomeFaqRepository $homeFaqRepository,
        PartnerRepository $partnerRepository,
    ) {
        $this->categoryRepository = $categoryRepository;
        // $this->productRepository = $productRepository;
        $this->brandRepository = $brandRepository;
        $this->sliderRepository = $sliderRepository;
        $this->productService = $productService;
        $this->blogRepository = $blogRepository;
        $this->newseventRepository = $newseventRepository;
        $this->serviceRepository = $serviceRepository;
        $this->feedbackRepository = $feedbackRepository;
        $this->bannerRepository = $bannerRepository;
        $this->galleryRepository = $galleryRepository;
        $this->featureRepository = $featureRepository;
        $this->faqRepository = $faqRepository;
        $this->homeFaqRepository = $homeFaqRepository;
        $this->partnerRepository = $partnerRepository;
    }
    public function index(): View
    {
        $sliderList = $this->sliderRepository->activeList();
        // $faqList = $this->faqRepository->activeList();
        $faqList = $this->homeFaqRepository->activeList(); // Use HomeFaqRepository
        $categoryList = $this->categoryRepository->mainCategories();
        $bannerList = $this->bannerRepository->activeList();
        $focuslist = $this->serviceRepository->activeList();
        $gallerylist = $this->galleryRepository->activeList()->take(8);

        $feedbackList = $this->feedbackRepository->activeList();
        $projectsList = $this->blogRepository->blogList()->where('type', 'Projects')->take(6);
        $activitesList = $this->blogRepository->blogList()->where('is_activity', 1)->take(6);

        $featureList = $this->featureRepository->activeList()->where('type', 'Feature')->take(4);
        $matterList = $this->featureRepository->activeList()->where('type', 'Matters')->take(4);
        $homeIndustryList = \App\Models\HomeIndustry::where('status', 'Active')->latest()->get();
        $homeStatList = \App\Models\HomeStat::where('status', 'Active')->latest()->get();

        $brandList = $this->brandRepository->activeList();
        $partnerList = $this->partnerRepository->activeList();
        $servicesList = $this->serviceRepository->activeList()->take(6);

        return view('website.pages.home', compact('sliderList', 'projectsList', 'featureList', 'matterList', 'homeIndustryList', 'homeStatList', 'gallerylist', 'activitesList', 'servicesList', 'feedbackList', 'bannerList', 'categoryList', 'brandList', 'faqList', 'partnerList'));
    }



    public function products()
    {
        $productList = $this->productService->latestProduct();
        [$categoryList] = $this->filterCategoriesWithProducts(
            $this->categoryRepository->mainCategories(),
            $this->categoryRepository->subCategories()
        );
        // Fetch FAQs for Product Module (Type Only)
        $faqs = \App\Models\Faq::where('module', 'Product')
                    ->whereNull('category_id') // Ensure it's not linked to a specific category
                    ->where('status', 'Active')
                    ->orderBy('sorting')
                    ->get();
        $banner = $this->bannerRepository->findByTarget('products');
        
        $brands = \App\Models\Brand::where('status', 'Active')->orderBy('sorting')->get();

        return view('website.pages.products', compact('categoryList', 'productList', 'banner', 'faqs', 'brands'));
    }

    public function brands()
    {
        $brands = \App\Models\Brand::where('status', 'Active')->orderBy('sorting')->get();
        return view('website.pages.brands', compact('brands'));
    }



    private function getCatalogSidebarData(): array
    {
        $activeProducts = Product::where('status', 'Active')
            ->get(['category_id', 'sub_category_id', 'brand_id']);

        $catCounts = [];
        $brandCounts = [];

        foreach ($activeProducts as $prod) {
            if ($prod->category_id) {
                $catCounts[$prod->category_id] = ($catCounts[$prod->category_id] ?? 0) + 1;
            }
            if ($prod->brand_id) {
                $brandCounts[$prod->brand_id] = ($brandCounts[$prod->brand_id] ?? 0) + 1;
            }
        }

        $filterCategories = Category::whereNull('deleted_at')
            ->where('module', 'Product')
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($cat) use ($catCounts) {
                $cat->product_count = $catCounts[$cat->id] ?? 0;
                return $cat;
            })
            ->filter(fn($cat) => $cat->product_count > 0)
            ->values();

        $filterBrands = Brand::where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($brand) use ($brandCounts) {
                $brand->product_count = $brandCounts[$brand->id] ?? 0;
                return $brand;
            })
            ->filter(fn($brand) => $brand->product_count > 0)
            ->values();

        return [$filterCategories, $filterBrands];
    }

    public function productCatalog(Request $request): View
    {
        $selectedCategoryIds = array_values(array_filter(array_map('intval', (array) $request->input('categories', []))));
        $selectedBrandIds = array_values(array_filter(array_map('intval', (array) $request->input('brands', []))));

        $query = Product::where('status', 'Active')->latest('id');

        if (!empty($selectedCategoryIds)) {
            $query->where(function ($q) use ($selectedCategoryIds) {
                $q->whereIn('category_id', $selectedCategoryIds)
                  ->orWhereIn('sub_category_id', $selectedCategoryIds)
                  ->orWhereIn('normal_category_id', $selectedCategoryIds);
            });
        }

        if (!empty($selectedBrandIds)) {
            $query->whereIn('brand_id', $selectedBrandIds);
        }

        $items = $query->paginate(12)->withQueryString();
        [$filterCategories, $filterBrands] = $this->getCatalogSidebarData();

        return view('website.pages.product_catalog', compact(
            'items',
            'filterCategories',
            'filterBrands',
            'selectedCategoryIds',
            'selectedBrandIds'
        ));
    }

    public function brandDetails($slug)
    {
        $brand = \App\Models\Brand::where('slug', $slug)->firstOrFail();
        $products = \App\Models\Product::where('brand_id', $brand->id)
                                    ->where('status', 'Active')
                                    ->latest('id')
                                    ->paginate(12);
        $faqs = \App\Models\Faq::where('brand_id', $brand->id)->orderBy('sorting')->get();
        [$filterCategories, $filterBrands] = $this->getCatalogSidebarData();
        $selectedCategoryIds = [];
        $selectedBrandIds = [$brand->id];

        return view('website.pages.brand_details', compact(
            'brand',
            'products',
            'faqs',
            'filterCategories',
            'filterBrands',
            'selectedCategoryIds',
            'selectedBrandIds'
        ));
    }

    public function productDetails(): View
    {
        try {

            $productInfo = $this->productService->getProductDetails(request()->slug);
            $productInfo->relatedProducts = $this->productService->relatedProductsByProdyct($productInfo);
            $productInfo->mostVisitedProducts = $this->productService->mostViewProducts();
            $productInfo->productImages = $this->productService->getProductImages($productInfo->id);
            return view('website.pages.product_details', compact('productInfo'));
        } catch (Exception $err) {
            $this->storeSystemError('Website', 'WebsiteController', 'productDetails', $err->getMessage());
            abort(404);
        }
    }

    public function getChildCategories(): JsonResponse
    {

        try {
            $categoryInfo = $this->categoryRepository->findBySlugWithChilds(request()->slug);
            return response()->json($categoryInfo);
        } catch (Exception $err) {
            $this->storeSystemError('Website', 'WebsiteController', 'getChildCategories', $err->getMessage());
            abort(404);
        }
    }

    public function getCategorySection(): View
    {
        $categoryList = $this->categoryRepository->mainActiveList();
        return view('website.sections.category', compact('categoryList'));
    }

    public function getSliderSection(): View
    {
        $sliderList = $this->sliderRepository->activeList();
        return view('website.sections.slider', compact('sliderList'));
    }

    public function getRandomProduct(): View
    {
        $randomProducts = $this->productService->randomProducts();
        return view('website.sections.random_product', compact('randomProducts'));
    }

    function loadChildCategory(): JsonResponse
    {

        $dataList = $this->categoryRepository->getChildCategories(request()->dataId);
        return response()->json($dataList);
    }


    // for product details api
    public function show($id)
    {
        $product = Product::where('id', (int) $id)
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->first();

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    public function storeVisitLog()
    {
        if (VisitorLog::create($this->getVisitorInfo(request())))
            return response()->json(['flag' => true, 'message' => 'Visitor Info Stored.'], 200);
        else
            return response()->json(['flag' => false, 'warningMessage' => 'Failed To Store Visitor Log.'], 200);
    }

    public function sitemap()
    {
        $pages = [
            route('sitemap.page', ['page' => 'static']),
            route('sitemap.page', ['page' => 'category']),
            route('sitemap.page', ['page' => 'product']),
            route('sitemap.page', ['page' => 'brand']),
            route('sitemap.page', ['page' => 'industry']),
            route('sitemap.page', ['page' => 'solution']),
            route('sitemap.page', ['page' => 'resource']),
            route('sitemap.page', ['page' => 'service']),
        ];
        return response()->view('sitemaps.sitemap', compact('pages'))->header('Content-Type', 'text/xml');
    }

    public function sitemapPage()
    {
        $pages = [];

        if (isset(request()->page)) {
            if (request()->page == 'static') {
                // Static pages
                $staticPages = [
                    ['url' => url('/'), 'changefreq' => 'daily', 'priority' => 1.0],
                    ['url' => route('aboutUs'), 'changefreq' => 'monthly', 'priority' => 0.8],
                    ['url' => route('contactUs'), 'changefreq' => 'monthly', 'priority' => 0.7],
                    ['url' => route('products'), 'changefreq' => 'weekly', 'priority' => 0.9],
                    ['url' => route('industries'), 'changefreq' => 'weekly', 'priority' => 0.9],
                    ['url' => route('solutions'), 'changefreq' => 'weekly', 'priority' => 0.9],
                    ['url' => route('resources'), 'changefreq' => 'weekly', 'priority' => 0.8],
                    ['url' => route('activities'), 'changefreq' => 'weekly', 'priority' => 0.7],
                ];

                $pages = collect($staticPages)->map(function ($item) {
                    $obj = new \stdClass();
                    $obj->page = $item['url'];
                    $obj->lastmod = now()->tz('UTC')->toAtomString();
                    $obj->changefreq = $item['changefreq'];
                    $obj->priority = $item['priority'];
                    return $obj;
                });
            }

            if (request()->page == 'category') {
                $categories = $this->categoryRepository->all();
                $pages = $categories->map(function ($data) {
                    $data->page = url($data->slug);
                    $data->lastmod = (!is_null($data->updated_at)) ? $data->updated_at->tz('UTC')->toAtomString() : $data->created_at->tz('UTC')->toAtomString();
                    $data->changefreq = 'weekly';
                    $data->priority = 0.8;

                    return $data;
                });
            }

            if (request()->page == 'product') {
                $products = Product::whereNull('deleted_at')
                    ->where('status', 'Active')
                    ->whereNotNull('slug')->orderBy('sorting', 'asc')->get();

                $pages = $products->map(function ($data) {
                    $data->page = url($data->slug);
                    $data->lastmod = (!is_null($data->updated_at)) ? $data->updated_at->tz('UTC')->toAtomString() : $data->created_at->tz('UTC')->toAtomString();
                    $data->changefreq = 'daily';
                    $data->priority = 0.9;

                    return $data;
                });
            }

            if (request()->page == 'brand') {
                $brandList = $this->brandRepository->activeList();

                $pages = $brandList->map(function ($data) {
                    $data->page = route('brand.details', ['slug' => $data->slug]);
                    $data->lastmod = (!is_null($data->updated_at)) ? $data->updated_at->tz('UTC')->toAtomString() : $data->created_at->tz('UTC')->toAtomString();
                    $data->changefreq = 'weekly';
                    $data->priority = 0.7;

                    return $data;
                });
            }

            if (request()->page == 'industry') {
                $industries = \App\Models\Industry::whereNull('deleted_at')
                    ->where('status', 'Active')
                    ->whereNotNull('slug')->orderBy('sorting', 'asc')->get();

                $pages = $industries->map(function ($data) {
                    $data->page = url($data->slug);
                    $data->lastmod = (!is_null($data->updated_at)) ? $data->updated_at->tz('UTC')->toAtomString() : $data->created_at->tz('UTC')->toAtomString();
                    $data->changefreq = 'weekly';
                    $data->priority = 0.8;

                    return $data;
                });
            }

            if (request()->page == 'solution') {
                $solutions = \App\Models\Solution::whereNull('deleted_at')
                    ->where('status', 'Active')
                    ->whereNotNull('slug')->orderBy('sorting', 'asc')->get();

                $pages = $solutions->map(function ($data) {
                    $data->page = url($data->slug);
                    $data->lastmod = (!is_null($data->updated_at)) ? $data->updated_at->tz('UTC')->toAtomString() : $data->created_at->tz('UTC')->toAtomString();
                    $data->changefreq = 'weekly';
                    $data->priority = 0.8;

                    return $data;
                });
            }

            if (request()->page == 'resource') {
                $blogs = Blog::whereNull('deleted_at')
                    ->where('status', 'Active')
                    ->where('type', 'Blog')
                    ->whereNotNull('slug')->orderBy('sorting', 'asc')->get();

                $pages = $blogs->map(function ($data) {
                    $data->page = url($data->slug);
                    $data->lastmod = (!is_null($data->updated_at)) ? $data->updated_at->tz('UTC')->toAtomString() : $data->created_at->tz('UTC')->toAtomString();
                    $data->changefreq = 'weekly';
                    $data->priority = 0.7;

                    return $data;
                });
            }

            if (request()->page == 'service') {
                $services = Service::whereNull('deleted_at')
                    ->where('status', 'Active')
                    ->whereNotNull('slug')->orderBy('sorting', 'asc')->get();

                $pages = $services->map(function ($data) {
                    $data->page = route('services.details', ['slug' => $data->slug]);
                    $data->lastmod = (!is_null($data->updated_at)) ? $data->updated_at->tz('UTC')->toAtomString() : $data->created_at->tz('UTC')->toAtomString();
                    $data->changefreq = 'monthly';
                    $data->priority = 0.6;

                    return $data;
                });
            }
        }
        return response()->view('sitemaps.pages', compact('pages'))->header('Content-Type', 'text/xml');
    }

    private function filterCategoriesWithProducts($mainCategories, $subCategories): array
    {
        $activeProducts = Product::where('status', 'Active')
            ->get(['id', 'category_id', 'sub_category_id']);

        $activeCategoryIds = $activeProducts->pluck('category_id')->filter()->unique();
        $activeSubCategoryIds = $activeProducts->pluck('sub_category_id')->filter()->unique();

        $subProductSets = [];
        foreach ($activeProducts as $prod) {
            if ($prod->sub_category_id) {
                $subProductSets[$prod->sub_category_id][$prod->id] = true;
            }
        }

        $filteredSubCategories = $subCategories->filter(function ($subCat) use ($activeSubCategoryIds) {
            return $activeSubCategoryIds->contains($subCat->id);
        })->map(function ($subCat) use ($subProductSets) {
            $subCat->products_count = isset($subProductSets[$subCat->id]) ? count($subProductSets[$subCat->id]) : 0;
            return $subCat;
        })->values();

        $subParentMap = $filteredSubCategories->pluck('parent_id', 'id');
        $mainProductSets = [];
        foreach ($activeProducts as $prod) {
            if ($prod->category_id) {
                $mainProductSets[$prod->category_id][$prod->id] = true;
            }
            if ($prod->sub_category_id && isset($subParentMap[$prod->sub_category_id])) {
                $parentId = $subParentMap[$prod->sub_category_id];
                if ($parentId) {
                    $mainProductSets[$parentId][$prod->id] = true;
                }
            }
        }

        $parentIdsWithProducts = $filteredSubCategories->pluck('parent_id')
            ->merge($activeCategoryIds)
            ->filter()
            ->unique();

        $filteredMainCategories = $mainCategories->filter(function ($mainCat) use ($parentIdsWithProducts) {
            return $parentIdsWithProducts->contains($mainCat->id);
        })->map(function ($mainCat) use ($mainProductSets) {
            $mainCat->products_count = isset($mainProductSets[$mainCat->id]) ? count($mainProductSets[$mainCat->id]) : 0;
            return $mainCat;
        })->values();

        return [$filteredMainCategories, $filteredSubCategories];
    }

    public function searchProduct()
    {
        try {

            $products = $this->productService->searchProduct(request()->search);
            [$mainCategories, $subCategories] = $this->filterCategoriesWithProducts(
                $this->categoryRepository->mainCategories(),
                $this->categoryRepository->subCategories()
            );
            return view('website.pages.product_search', compact('products', 'mainCategories', 'subCategories'));
        } catch (Exception $err) {

            $this->storeSystemError('Website', 'WebsiteController', 'getChildCategories', $err->getMessage());

            abort(404);
        }
    }

    public function productFilterByCategory(Request $request)
    {
        $childCategoryIds = array_values(array_filter(array_map('intval', (array) $request->input('normal_category_id', []))));

        $products = Product::with('productImage')
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->when(!empty($childCategoryIds), function ($q) use ($childCategoryIds) {
                $q->whereIn('products.normal_category_id', $childCategoryIds);
            })
            ->latest()
            ->get();

        return response()->json(['data' => $products]);
    }


    // privacy policy page


    public function download()
    {
        $subCategories = $this->categoryRepository->subCategories(); // returns list

        foreach ($subCategories as $cat) {
            $cat->products = $this->productService->productsByCategory($cat)
                ->filter(function ($p) {
                    return $p->catalog || $p->manual;
                });
        }

        return view('website.pages.download', compact('subCategories'));
    }



    private function attachCategoryShortText($categories, string $relation)
    {
        return $categories->map(function ($cat) use ($relation) {
            $firstItem = $cat->{$relation}->first();
            $raw = $cat->description ?: ($cat->meta_description ?: ($cat->tagline ?: ($firstItem->description ?? ($firstItem->meta_description ?? ''))));
            $clean = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $raw))));
            $cat->short_text = \Illuminate\Support\Str::limit($clean, 90);
            return $cat;
        });
    }

    public function industries(Request $request)
    {
        $banner = $this->bannerRepository->findByTarget('industries');
        $categoryList = Category::where('module', 'Industry')
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->with(['industries' => function ($q) {
                $q->where('status', 'Active')->orderBy('sorting')->orderBy('id');
            }])
            ->orderBy('sorting')
            ->get();
        $categoryList = $this->attachCategoryShortText($categoryList, 'industries');

        $faqs = \App\Models\Faq::where('module', 'Industry')
                    ->whereNull('category_id')
                    ->where('status', 'Active')
                    ->orderBy('sorting')
                    ->get();

        return view('website.pages.industries', compact('categoryList', 'banner', 'faqs'));
    }

    public function solutions(Request $request)
    {
        $banner = $this->bannerRepository->findByTarget('solutions');

        $categoryList = Category::where('module', 'Solution')
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->with(['solutions' => function ($q) {
                $q->where('status', 'Active')->orderBy('sorting')->orderBy('id');
            }])
            ->orderBy('sorting')
            ->get();
        $categoryList = $this->attachCategoryShortText($categoryList, 'solutions');

        $faqs = \App\Models\Faq::where('module', 'Solution')
                    ->whereNull('category_id')
                    ->where('status', 'Active')
                    ->orderBy('sorting')
                    ->get();

        return view('website.pages.solutions', compact('categoryList', 'banner', 'faqs'));
    }

    public function handleDynamicSlug($slug): View|RedirectResponse
    {
        try {
            // Priority 1: Check Categories (Main, Sub, Child)
            // Need to check for all modules: Product, Industry, Solution
            $categoryInfo = Category::with(['childs', 'subcategories', 'parent', 'products', 'faqs' => function ($q) {
                $q->where('status', 'Active');
            }])
                ->where('slug', $slug)
                ->where('status', 'Active')
                ->whereNull('deleted_at')
                ->first();

            if ($categoryInfo) {
                // Common data for sidebars/menus
                $mainCategories = $this->categoryRepository->mainCategories($categoryInfo->module);
                $subCategories = $this->categoryRepository->subCategories($categoryInfo->module);
                if ($categoryInfo->module === 'Product') {
                    [$mainCategories, $subCategories] = $this->filterCategoriesWithProducts($mainCategories, $subCategories);
                    [$filterCategories, $filterBrands] = $this->getCatalogSidebarData();
                }
                $latestProducts = $this->productService->latestProduct();

                $module = $categoryInfo->module;
                $level = $categoryInfo->type; // Main, Sub, Child

                if ($level == 'Child') {
                    if ($module == 'Product') {
                        $items = $this->productService->productsByCategory($categoryInfo);
                        foreach ($items as $p) {
                            $p->productImage = $this->productService->getProductImages($p->id);
                        }
                        $subCategory = $categoryInfo->parent;
                        $childCategoryList = $this->categoryRepository->getChildCategoriesByParentId($subCategory->id ?? null);

                        return view('website.pages.category_wise_products', compact('categoryInfo', 'items', 'latestProducts', 'mainCategories', 'subCategories', 'subCategory', 'childCategoryList', 'module', 'filterCategories', 'filterBrands'));
                    }

                } elseif ($level == 'Sub') {
                    // For Industries and Solutions, show items directly under Sub Category
                    if ($module == 'Industry') {
                        $items = \App\Models\Industry::where('sub_category_id', $categoryInfo->id)->where('status', 'Active')->paginate(9);
                        return view('website.pages.industry_wise_items', compact('categoryInfo', 'items', 'module', 'mainCategories', 'subCategories', 'latestProducts'));
                    } elseif ($module == 'Solution') {
                        $items = \App\Models\Solution::where('sub_category_id', $categoryInfo->id)->where('status', 'Active')->paginate(9);
                        return view('website.pages.solution_wise_items', compact('categoryInfo', 'items', 'module', 'mainCategories', 'subCategories', 'latestProducts'));
                    } elseif ($module == 'Resource') {
                        $items = \App\Models\Blog::where('sub_category_id', $categoryInfo->id)->where('status', 'Active')->paginate(9);
                        return view('website.pages.resource_wise_items', compact('categoryInfo', 'items', 'module', 'mainCategories', 'subCategories', 'latestProducts'));
                    } else {
                        // For Products, check if child categories with products exist
                        $categoriesToDisplay = $this->categoryRepository->getChildCategories($categoryInfo->id)
                            ->map(function ($cat) {
                                $cat->products_count = $this->productService->productsByCategory($cat)->count();
                                return $cat;
                            })
                            ->filter(function ($cat) {
                                return $cat->products_count > 0;
                            })
                            ->values();
                        
                        // If no child categories, show products directly
                        if ($categoriesToDisplay->isEmpty()) {
                            $items = $this->productService->productsByCategory($categoryInfo);
                            foreach ($items as $p) {
                                $p->productImage = $this->productService->getProductImages($p->id);
                            }
                            return view('website.pages.category_wise_products', compact('categoryInfo', 'items', 'latestProducts', 'mainCategories', 'subCategories', 'module', 'filterCategories', 'filterBrands'));
                        }
                        
                        // Otherwise show child categories
                        return view('website.pages.sub_category_view', compact('categoryInfo', 'categoriesToDisplay', 'module', 'mainCategories', 'subCategories', 'latestProducts'));
                    }
                } elseif ($level == 'Main') {
                    if ($module == 'Industry') {
                        $categoriesToDisplay = $categoryInfo->subcategories->where('status', 'Active')->sortBy('sorting');
                        if ($categoriesToDisplay->count() > 0) {
                            return view('website.pages.main_category_view', compact('categoryInfo', 'categoriesToDisplay', 'module', 'mainCategories', 'subCategories', 'latestProducts'));
                        }
                        $items = \App\Models\Industry::where('category_id', $categoryInfo->id)->where('status', 'Active')->paginate(9);
                        return view('website.pages.industry_wise_items', compact('categoryInfo', 'items', 'module', 'mainCategories', 'subCategories', 'latestProducts'));
                    } elseif ($module == 'Solution') {
                        $categoriesToDisplay = $categoryInfo->subcategories->where('status', 'Active')->sortBy('sorting');
                        if ($categoriesToDisplay->count() > 0) {
                            return view('website.pages.main_category_view', compact('categoryInfo', 'categoriesToDisplay', 'module', 'mainCategories', 'subCategories', 'latestProducts'));
                        }
                        $items = \App\Models\Solution::where('category_id', $categoryInfo->id)->where('status', 'Active')->paginate(9);
                        return view('website.pages.solution_wise_items', compact('categoryInfo', 'items', 'module', 'mainCategories', 'subCategories', 'latestProducts'));
                    } elseif ($module == 'Resource') {
                        $items = \App\Models\Blog::where('category_id', $categoryInfo->id)->where('type', 'Blog')->where('status', 'Active')->paginate(9);
                        return view('website.pages.resource_wise_items', compact('categoryInfo', 'items', 'module', 'mainCategories', 'subCategories', 'latestProducts'));
                    } else {
                        $categoriesToDisplay = $this->categoryRepository->getChildCategories($categoryInfo->id)
                            ->map(function ($cat) {
                                $cat->products_count = $this->productService->productsByCategory($cat)->count();
                                return $cat;
                            })
                            ->filter(function ($cat) {
                                return $cat->products_count > 0;
                            })
                            ->values();
                        if ($categoriesToDisplay->isEmpty()) {
                            $items = $this->productService->productsByCategory($categoryInfo);
                            foreach ($items as $p) {
                                $p->productImage = $this->productService->getProductImages($p->id);
                            }
                            return view('website.pages.category_wise_products', compact('categoryInfo', 'items', 'latestProducts', 'mainCategories', 'subCategories', 'module', 'filterCategories', 'filterBrands'));
                        }
                        return view('website.pages.main_category_view', compact('categoryInfo', 'categoriesToDisplay', 'module', 'mainCategories', 'subCategories', 'latestProducts'));
                    }
                }
            }

            // Priority 2: Check Items (Products, Industries, Solutions)
            
            // Check Product
            $product = Product::where('slug', $slug)->where('status', 'Active')->first();
            if ($product) {
                 return $this->productDetailsView($product); 
            }

            // Check Industry
            $industry = \App\Models\Industry::where('slug', $slug)->where('status', 'Active')->first();
            if ($industry) {
                $industriesList = \App\Models\Industry::where('status', 'Active')->get();
                return view('website.pages.industry_details', compact('industry', 'industriesList'));
            }

            // Check Solution
            $solution = \App\Models\Solution::where('slug', $slug)->where('status', 'Active')->first();
            if ($solution) {
                 $solutionsList = \App\Models\Solution::where('status', 'Active')->get();
                 return view('website.pages.solution_details', compact('solution', 'solutionsList'));
            }
            
            // Priority 3: Check Blogs/Content (Legacy dynamicUrl logic)
            $blogInfo = Blog::where('slug', $slug)->where('type', 'Content')->first();
            if ($blogInfo) {
                return view('website.pages.content_page', compact('blogInfo'));
            }

            // Possible match for content
            $possibleMatch = Blog::where('slug', 'LIKE', '%' . str_replace('-', ' ', $slug) . '%')
                ->where('type', 'Content')
                ->first();

            if ($possibleMatch) {
                return redirect($possibleMatch->slug);
            }
             
             // Check Activities/Projects (Legacy)
             $blogItem = Blog::where('slug', $slug)->whereIn('type', ['Blog', 'Projects'])->first();
             if ($blogItem) {
                 if ($blogItem->type == 'Projects') return view('website.pages.project_details', ['projectInfo' => $blogItem]);
                 
                 // Check if this blog belongs to a Resource module category
                 $isResource = false;
                 if ($blogItem->category_id) {
                     $blogCategory = Category::find($blogItem->category_id);
                     if ($blogCategory && $blogCategory->module == 'Resource') {
                         $isResource = true;
                     }
                 }
                 if (!$isResource && $blogItem->sub_category_id) {
                     $blogSubCategory = Category::find($blogItem->sub_category_id);
                     if ($blogSubCategory && $blogSubCategory->module == 'Resource') {
                         $isResource = true;
                     }
                 }

                 if ($isResource) {
                     $resourceList = $this->blogRepository->blogList()->where('type', 'Blog');
                     return view('website.pages.resource_details', ['blogInfo' => $blogItem, 'resourceList' => $resourceList]);
                 }

                 $activitesList = Blog::where('status', 'Active')
                     ->where('type', 'Blog')
                     ->where('id', '!=', $blogItem->id)
                     ->latest()
                     ->take(5)
                     ->get();

                 return view('website.pages.blog_details', ['blogInfo' => $blogItem, 'activitesList' => $activitesList]);
             }

             // Start: Services/Focus Area (Legacy)
             $serviceItem = Service::where('slug', $slug)->first();
             if ($serviceItem) {
                 return view('website.pages.our_focus_details', ['focus' => $serviceItem]);
             }


            return redirect()->route('home');

        } catch (\Exception $e) {
            return redirect()->route('home');
        }
    }
    
    private function productDetailsView($productInfo) {
        $productInfo->relatedProducts = $this->productService->relatedProductsByProdyct($productInfo);
        $productInfo->mostVisitedProducts = $this->productService->mostViewProducts();
        $productInfo->productImages = $this->productService->getProductImages($productInfo->id);
            
        return view('website.pages.product_details', compact('productInfo'));
    }

    public function resources(Request $request)
    {
        $banner = $this->bannerRepository->findByTarget('resources');

        $categoryList = Category::where('module', 'Resource')->where('type', 'Main')->where('status', 'Active')->orderBy('sorting')->get();
        $blogs = \App\Models\Blog::where('type', 'Blog')
            ->where('status', 'Active')
            ->with('contents')
            ->orderBy('sorting', 'asc')
            ->latest('id')
            ->paginate(12);
        // Fetch FAQs for Resource Module (Type Only)
        $faqs = \App\Models\Faq::where('module', 'Resource')
                    ->whereNull('category_id') // Ensure it's not linked to a specific category
                    ->where('status', 'Active')
                    ->orderBy('sorting')
                    ->get();

        return view('website.pages.resources', compact('categoryList', 'blogs', 'banner', 'faqs'));
    }

    public function resourceDetails($slug)
    {
        $blogInfo = $this->blogRepository->findBySlug($slug);
        $resourceList = $this->blogRepository->blogList()->where('type', 'Blog');
        return view('website.pages.resource_details', compact('blogInfo', 'resourceList'));
    }

    public function activities(Request $request)
    {
        $banner = $this->bannerRepository->findByTarget('activities');
        $activitesList = $this->blogRepository->blogList()->where('is_activity', 1);
        return view('website.pages.blog', compact('activitesList', 'banner'));
    }


    public function activitesDetails($slug)
    {
        $blogInfo = $this->blogRepository->findBySlug($slug);
        $activitesList = $this->blogRepository->blogList()->where('is_activity', 1);
        return view('website.pages.blog_details', compact('blogInfo', 'activitesList'));
    }


    public function news(Request $request)
    {
        $year = $request->get('created');
        $category = $request->get('field_category_target_id');

        $query = $this->newseventRepository->activeList()
            ->where('type', 'News');

        if ($year) {
            $query = $query->filter(function ($item) use ($year) {
                return Carbon::parse($item->date)->format('Y') == $year;
            });
        }

        if ($category && $category !== 'All') {
            $query = $query->where('category', $category);
        }

        $newsroomItems = $query->sortByDesc('date');

        $allYears = $this->newseventRepository->activeList()
            ->where('type', 'News')
            ->pluck('date')
            ->filter()
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y');
            })
            ->unique()
            ->sortDesc()
            ->values();

        return view('website.pages.news', compact('newsroomItems', 'allYears'));
    }

    public function newsDetails()
    {
        $news = $this->newseventRepository->findBySlug(request()->slug);
        return view('website.pages.news_details', compact('news'));
    }


    public function services(Request $request)
    {
        $banner = $this->bannerRepository->findByTarget('services');
        $servicesList = $this->serviceRepository->activeList();
        return view('website.pages.services', compact('servicesList', 'banner'));
    }

    public function serviceDetails($slug)
    {
        $service = $this->serviceRepository->findBySlug(request()->slug);
        $servicesList = $this->serviceRepository->activeList();
        return view('website.pages.service_details_new', compact('service', 'servicesList'));
    }

    public function projectsDetails($slug)
    {
        $projectInfo = $this->blogRepository->findBySlug($slug);
        $projectsList = $this->blogRepository->blogList()->where('type', 'Projects');
        return view('website.pages.project_details', compact('projectInfo', 'projectsList'));
    }

    public function projects()
    {
        $banner = $this->bannerRepository->findByTarget('projects');
        $projectList = $this->blogRepository->blogList()->where('type', 'Projects');
        return view('website.pages.project', compact('projectList', 'banner'));
    }

    public function events()
    {
        $eventItems = $this->newseventRepository->activeList()
            ->where('type', 'Event')
            ->sortByDesc('date')
            ->take(4);

        return view('website.pages.events', compact('eventItems'));
    }

    public function gallery()
    {
        $banner = $this->bannerRepository->findByTarget('gallery');
        $gallerylist = $this->galleryRepository->activeList();

        return view('website.pages.gallery', compact('gallerylist', 'banner'));
    }

    public function eventsDetails($slug)
    {
        $event = $this->newseventRepository->findBySlug($slug);

        return view('website.pages.events_details', compact('event'));
    }

    public function support()
    {
        $services = $this->serviceRepository->activeList();
        return view('website.pages.support', compact('services'));
    }

    public function supportService($typeSlug)
    {
        $typeMap = [
            'calibration-repair' => 'Calibration & Repair',
            'product-warranty' => 'Product Warranty',
        ];

        $decodedType = $typeMap[$typeSlug] ?? null;

        if (!$decodedType) {
            abort(404);
        }

        $services = Service::where('status', 'Active')
            ->where('type', $decodedType)
            ->orderBy('sorting', 'asc')
            ->get();

        $serviceTypes = Service::where('status', 'Active')
            ->select('type')
            ->distinct()
            ->orderBy('type', 'asc')
            ->get();

        $servicesTypes = $this->serviceRepository->activeList();

        return view('website.pages.support_service', [
            'services' => $services,
            'decodedType' => $decodedType,
            'serviceTypes' => $serviceTypes,
            'servicesTypes' => $servicesTypes,
        ]);
    }

    public function supportServiceDetails($slug)
    {
        $service = $this->serviceRepository->findBySlug($slug);
        $services = $this->serviceRepository->activeList();
        return view('website.pages.service_details', compact('service', 'services'));
    }


    public function faq(Request $request)
    {
        $categories = $this->categoryRepository->categoriesWithFaqs();
        $childCategories = $this->categoryRepository->childCategories();
        $faqList = $this->faqRepository->faqActiveList();

        $categoryId = $request->category ?? null; // main category id
        $subCategoryId = $request->sub ?? null;   // sub category id
        $keyword = $request->fw ?? null;

        // Filter by main or sub category
        if ($categoryId || $subCategoryId) {
            $faqList = $faqList->filter(function ($faq) use ($categoryId, $subCategoryId) {
                if ($subCategoryId) {
                    return $faq->sub_category_id == $subCategoryId;
                } elseif ($categoryId) {
                    return $faq->category_id == $categoryId;
                }
                return true;
            });
        }

        if ($keyword) {
            $faqList = $faqList->filter(function ($faq) use ($keyword) {
                return str_contains(strtolower($faq->question), strtolower($keyword));
            });
        }

        return view('website.pages.faq', compact(
            'faqList',
            'categories',
            'childCategories',
            'categoryId',
            'subCategoryId'
        ));
    }

    // compare product list

    public function comparePage()
    {
        return view('website.pages.compare');
    }

    public function getCompareProducts(Request $request)
    {
        $productIds = array_values(array_filter(array_map('intval', (array) ($request->ids ?? []))));

        if (empty($productIds)) {
            return response()->json(['html' => '<p>No products selected for comparison.</p>']);
        }

        // load product + attributes
        $products = Product::with('productAttributes')
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->whereIn('id', $productIds)
            ->get();

        // attribute map
        $products->map(function ($p) {
            $p->attr_map = $p->productAttributes->mapWithKeys(function ($attr) {
                return [$attr->attribute_name => $attr->attribute_value];
            });
            return $p;
        });

        $html = view('website.layouts.partials.compare-list', compact('products'))->render();

        return response()->json(['html' => $html]);
    }


    public function globalSearch(Request $request)
    {
        $q = trim($request->q);

        if (strlen($q) < 2) {
            return redirect()->back();
        }
        $results = collect();

        // Blogs / Projects / Content
        $blogs = \App\Models\Blog::where('status', 'Active')
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%$q%")
                    ->orWhere('segment', 'like', "%$q%")
                    ->orWhere('meta_title', 'like', "%$q%")
                    ->orWhere('meta_keywords', 'like', "%$q%")
                    ->orWhere('meta_description', 'like', "%$q%");
            })
            ->get()
            ->map(function ($item) {
                return [
                    'type' => $item->type,
                    'title' => $item->title,
                    'url' => route(
                        $item->type == 'Projects' ? 'projects.details' : 'activitesDetails',
                        $item->slug
                    ),
                    'image' => $item->image
                ];
            });

        // Services
        $services = \App\Models\Service::where('status', 'Active')
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%$q%")
                    ->orWhere('tag_line', 'like', "%$q%")
                    ->orWhere('meta_title', 'like', "%$q%")
                    ->orWhere('meta_description', 'like', "%$q%");
            })
            ->get()
            ->map(fn($s) => [
                'type' => 'Service',
                'title' => $s->title,
                'url' => route('ourFocusDetails', $s->slug),
                'image' => $s->image
            ]);

        // Features
        $features = \App\Models\Feature::where('status', 'Active')
            ->where('title', 'like', "%$q%")
            ->orWhere('description', 'like', "%$q%")
            ->get()
            ->map(fn($f) => [
                'type' => 'Feature',
                'title' => $f->title,
                'url' => route('home'),
                'image' => $f->image
            ]);

        // Galleries
        $galleries = \App\Models\Gallery::where('status', 'Active')
            ->where('name', 'like', "%$q%")
            ->get()
            ->map(fn($g) => [
                'type' => 'Gallery',
                'title' => $g->name,
                'url' => route('gallery'),
                'image' => $g->image
            ]);

        // Descriptions (GLOBAL CONTENT MATCH 🔥)
        $descriptions = \App\Models\Description::where('status', 'Active')
            ->where('details_segment', 'like', "%$q%")
            ->limit(10)
            ->get()
            ->map(function ($d) use ($q) {

                $plainText = strip_tags($d->details_segment);

                // Default fallback
                $url = route('home');

                if ($d->reference_table === 'blogs') {
                    $blog = \App\Models\Blog::find($d->data_id);
                    if ($blog) {
                        $url = route(
                            $blog->type === 'Projects' ? 'projects.details' : 'activitesDetails',
                            $blog->slug
                        );
                    }
                }

                if ($d->reference_table === 'services') {
                    $service = \App\Models\Service::find($d->data_id);
                    if ($service) {
                        $url = route('ourFocusDetails', $service->slug);
                    }
                }

                return [
                    'type'  => 'Content',
                    'title' => Str::limit($plainText, 80),
                    'url'   => $url,
                    'image' => null
                ];
            });

        $results = $results
            ->merge($blogs)
            ->merge($services)
            ->merge($features)
            ->merge($galleries)
            ->merge($descriptions);

        return view('website.pages.search', compact('q', 'results'));
    }
}
