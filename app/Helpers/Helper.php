<?php
function addDays($numOfDays)
{
    return date('Y-m-d', strtotime(date('Y-m-d') . ' + ' . $numOfDays . ' days'));
}
function subDays($numOfDays)
{
    return date('Y-m-d', strtotime(date('Y-m-d') . ' - ' . $numOfDays . ' days'));
}
function currentDate()
{
    return date('Y-m-d');
}
function currentTimeStamp()
{
    return date('Y-m-d H:i:s');
}
function dateFormat($date)
{
    return date('d F, Y', strtotime($date));
}
function time24HoursFormat($time)
{
    return date('H:i:s', strtotime($time));
}
function time12HoursFormat($time)
{
    return date('h:i:s A', strtotime($time));
}
function dateTime($date)
{
    return date('d F,Y h:i A', strtotime($date));
}

function getActiveMenuClass($routeName)
{
    if (empty($routeName)) {
        return '';
    }

    $currentRoute = \Illuminate\Support\Facades\Route::currentRouteName();
    
    // Direct match
    if ($currentRoute === $routeName) {
        return 'active';
    }

    try {
        if (\Illuminate\Support\Facades\Route::is($routeName) || \Illuminate\Support\Facades\Route::is($routeName . '.*') || url()->current() == route($routeName)) {
            return 'active';
        }
    } catch (\Exception $e) {
        if (\Illuminate\Support\Facades\Route::is($routeName) || \Illuminate\Support\Facades\Route::is($routeName . '.*')) {
            return 'active';
        }
    }

    // Handle standard resource / CRUD route variations like .index, .create, .edit
    if (str_ends_with($routeName, '.index')) {
        $prefix = substr($routeName, 0, -6);
        if ($currentRoute && ($currentRoute === $prefix . '.create' || $currentRoute === $prefix . '.edit')) {
            return 'active';
        }
        if (\Illuminate\Support\Facades\Route::is($prefix . '.*')) {
            return 'active';
        }
    }

    // Special handling for Category module routes (admin.industry.category.main.index etc.)
    // If current route is category edit / create that shares view or controller
    $requestModule = request()->get('module');
    if ($currentRoute) {
        // Match industry category routes
        if (str_contains($routeName, 'industry.category') && str_contains($currentRoute, 'industry.category')) {
            if (str_contains($routeName, '.main.') && str_contains($currentRoute, '.main.')) return 'active';
            if (str_contains($routeName, '.sub.') && str_contains($currentRoute, '.sub.')) return 'active';
            if (str_contains($routeName, '.child.') && str_contains($currentRoute, '.child.')) return 'active';
        }
        // Match solution category routes
        if (str_contains($routeName, 'solution.category') && str_contains($currentRoute, 'solution.category')) {
            if (str_contains($routeName, '.main.') && str_contains($currentRoute, '.main.')) return 'active';
            if (str_contains($routeName, '.sub.') && str_contains($currentRoute, '.sub.')) return 'active';
            if (str_contains($routeName, '.child.') && str_contains($currentRoute, '.child.')) return 'active';
        }
        // Match resource category routes
        if (str_contains($routeName, 'resource.category') && str_contains($currentRoute, 'resource.category')) {
            if (str_contains($routeName, '.main.') && str_contains($currentRoute, '.main.')) return 'active';
            if (str_contains($routeName, '.sub.') && str_contains($currentRoute, '.sub.')) return 'active';
            if (str_contains($routeName, '.child.') && str_contains($currentRoute, '.child.')) return 'active';
        }
    }

    return '';
}

function isChildMenuActive($childrens)
{
    if (empty($childrens)) {
        return false;
    }
    foreach ($childrens as $child) {
        if (!empty($child->route) && getActiveMenuClass($child->route) === 'active') {
            return true;
        }
    }
    return false;
}

function getYesNoBadge($status)
{
    return ($status == 'Active') ? 'badge-success text-dark' : 'badge-danger text-dark';
}
function getYesNoColor($status)
{
    return ($status == 'Active') ? 'text-success' : 'text-danger';
}

function getStatusBadge($status)
{
    if ($status == 'Active')
        return 'badge-success ';
    if ($status == 'Inactive')
        return 'badge-warning';
    if ($status == 'Deleted')
        return 'badge-danger ';
}
function getStatusChangeBtn($status)
{
    if ($status == 'Active')
        return 'btn-secondary ';
    if ($status == 'Inactive')
        return 'btn-success';
}
function getStatusChangeIcon($status)
{
    return ($status == 'Active') ? "x" : "check";
}

function getVerifedChangeBtn($is_verified)
{
    if ($is_verified == 'Verified')
        return 'btn-secondary ';
    if ($is_verified == 'Pending')
        return 'btn-success';
}

function getverifiedChangeIcon($is_verified)
{
    return ($is_verified == 'Verified') ? "check" : "check-circle";
}


function priceFormat($amount)
{
    return number_format($amount, 2);
}

function getDaysNumber()
{
    return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31];
}
function getRandomColor()
{
    return '#' . substr(str_shuffle("0123456789ABCDEF"), 0, 6);
}

function regeneratePagination($datas, $total, $perPage, $currentPage)
{
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
        $datas,
        $total,
        $perPage,
        $currentPage,
        ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
    );

    // $from = ($currentPage - 1) * $perPage + 1;
    // $to = min($from + $perPage - 1, $total);

    // $paginator->appends(['from' => $from, 'to' => $to]);

    return $paginator;
}

function getDataFrom($datas)
{
    return ($datas->currentPage() - 1) * $datas->perPage() + 1;
}

function getDataTo($datas)
{
    return min(getDataFrom($datas) + $datas->perPage() - 1, $datas->total());
}

function rowClass($key)
{
    return (($key % 2) ? "even-row" : "odd-row");
}

function isActiveUrl($routeName)
{
    return request()->route()->getName() === $routeName;
}

function imageNotFound()
{
    return asset('/images/no-image.png');
}

/**
 * Resolve a stored public-disk path into an accessible URL for local and subdirectory hosting.
 */
function storageFileUrl(?string $value, ?string $fallback = null): string
{
    if (is_null($value) || $value === '') {
        return '';
    }

    if (filter_var($value, FILTER_VALIDATE_URL)) {
        return $value;
    }

    $host = request() ? request()->getHost() : '';
    if (in_array($host, ['127.0.0.1', 'localhost'], true) || app()->runningInConsole()) {
        if (file_exists(public_path('storage/' . $value))) {
            return asset('storage/' . $value);
        }
        if (file_exists(public_path($value))) {
            return asset($value);
        }
        if ($fallback && file_exists(public_path($fallback))) {
            return asset($fallback);
        }
        return asset('storage/' . $value);
    }

    return rtrim((string) config('app.url'), '/') . '/public/storage/' . ltrim($value, '/');
}

/**
 * Get image with fallback to default if not found
 */
function getImageWithFallback($imagePath, $type = 'product')
{
    if (empty($imagePath)) {
        return getDefaultImage($type);
    }

    // If it's a full URL, try to extract the relative path for file_exists check
    $relativeCapture = $imagePath;
    if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
        $parsedUrl = parse_url($imagePath);
        $path = $parsedUrl['path'] ?? '';
        
        // Remove /public/storage/ or /storage/ from the beginning
        if (strpos($path, '/public/storage/') === 0) {
            $relativeCapture = 'storage/' . substr($path, 16);
        } elseif (strpos($path, '/storage/') === 0) {
            $relativeCapture = 'storage/' . substr($path, 9);
        } else {
            // If it's some other URL, just return it
            return $imagePath;
        }
    }
    
    // Check if file exists in the public directory (where storage/ is a symlink)
    $fullPath = public_path($relativeCapture);
    if (!file_exists($fullPath)) {
        return getDefaultImage($type);
    }
    
    return asset($relativeCapture);
}

/**
 * Get default image based on type
 */
function getDefaultImage($type = 'product')
{
    $defaults = [
        'product' => 'uploads/product/default.svg',
        'industry' => 'uploads/industry/default.svg',
        'solution' => 'uploads/solution/default.svg',
    ];
    
    return asset($defaults[$type] ?? $defaults['product']);
}

/**
 * Get product image with fallback
 */
function productImage($imagePath)
{
    return getImageWithFallback($imagePath, 'product');
}

/**
 * Get industry image with fallback
 */
function industryImage($imagePath)
{
    return getImageWithFallback($imagePath, 'industry');
}

/**
 * Get solution image with fallback
 */
function solutionImage($imagePath)
{
    return getImageWithFallback($imagePath, 'solution');
}