<?php $__env->startSection('title', 'Dashboard'); ?>

<?php
    $totalProducts   = \App\Models\Product::whereNull('deleted_at')->count();
    $totalCategories = \App\Models\Category::whereNull('deleted_at')->count();
    $totalBrands     = \App\Models\Brand::count();
    $totalBlogs      = \App\Models\Blog::whereNull('deleted_at')->count();
    $totalFaqs       = \App\Models\Faq::count();
    $totalSliders    = \App\Models\Slider::whereNull('deleted_at')->count();
    $totalContacts   = \App\Models\ContactUs::count();
    $totalPartners   = \App\Models\Partner::count();

    $productCats  = \App\Models\Category::where('module','Product')->where('type','Main')->whereNull('deleted_at')->where('status','Active')->count();
    $industryCats = \App\Models\Category::where('module','Industry')->where('type','Main')->whereNull('deleted_at')->where('status','Active')->count();
    $solutionCats = \App\Models\Category::where('module','Solution')->where('type','Main')->whereNull('deleted_at')->where('status','Active')->count();
    $resourceCats = \App\Models\Category::where('module','Resource')->where('type','Main')->whereNull('deleted_at')->where('status','Active')->count();
    $subCats      = \App\Models\Category::where('type','Sub')->whereNull('deleted_at')->where('status','Active')->count();
    $childCats    = \App\Models\Category::where('type','Child')->whereNull('deleted_at')->where('status','Active')->count();

    $recentProducts = \App\Models\Product::whereNull('deleted_at')->latest()->take(6)->get();
    $recentBlogs    = \App\Models\Blog::whereNull('deleted_at')->latest()->take(5)->get();
    $recentContacts = \App\Models\ContactUs::latest()->take(5)->get();
?>

<?php $__env->startSection('content'); ?>
<div class="db-wrap">

    
    <div class="db-banner">
        <div class="db-banner-left">
            <h5 class="db-banner-title">Welcome back, <?php echo e(auth('admin')->user()->name ?? 'Admin'); ?> 👋</h5>
            <p class="db-banner-sub">Here's your platform overview for today.</p>
        </div>
        <div class="db-banner-date">
            <i class="far fa-calendar-alt"></i> <?php echo e(now()->format('D, d M Y')); ?>

        </div>
    </div>

    
    <div class="row" style="margin: 0 -8px 24px;">
        <?php
        $cards = [
            ['label'=>'Products',   'val'=>$totalProducts,   'icon'=>'fa-box-open',        'clr'=>'#72a536','lite'=>'#eef5e6','url'=>route('admin.product.index')],
            ['label'=>'Categories', 'val'=>$totalCategories, 'icon'=>'fa-tags',            'clr'=>'#3b82f6','lite'=>'#eff6ff','url'=>route('admin.category.main.index')],
            ['label'=>'Brands',     'val'=>$totalBrands,     'icon'=>'fa-certificate',     'clr'=>'#f59e0b','lite'=>'#fffbeb','url'=>route('admin.brand.index')],
            ['label'=>'Blogs',      'val'=>$totalBlogs,      'icon'=>'fa-newspaper',       'clr'=>'#8b5cf6','lite'=>'#f5f3ff','url'=>route('admin.blog.index')],
            ['label'=>'FAQs',       'val'=>$totalFaqs,       'icon'=>'fa-question-circle', 'clr'=>'#ef4444','lite'=>'#fef2f2','url'=>route('admin.faq.index')],
            ['label'=>'Sliders',    'val'=>$totalSliders,    'icon'=>'fa-images',          'clr'=>'#06b6d4','lite'=>'#ecfeff','url'=>route('admin.slider.index')],
            ['label'=>'Contacts',   'val'=>$totalContacts,   'icon'=>'fa-envelope',        'clr'=>'#f97316','lite'=>'#fff7ed','url'=>'#'],
            ['label'=>'Partners',   'val'=>$totalPartners,   'icon'=>'fa-handshake',       'clr'=>'#10b981','lite'=>'#ecfdf5','url'=>route('admin.partner.index')],
        ];
        ?>

        <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-sm-6 col-md-3" style="padding: 0 8px; margin-bottom: 16px;">
            <a href="<?php echo e($c['url']); ?>" class="db-stat-card">
                <div class="db-stat-icon" style="background:<?php echo e($c['lite']); ?>; color:<?php echo e($c['clr']); ?>;">
                    <i class="fas <?php echo e($c['icon']); ?>"></i>
                </div>
                <div class="db-stat-body">
                    <div class="db-stat-num" style="color:<?php echo e($c['clr']); ?>;"><?php echo e(number_format($c['val'])); ?></div>
                    <div class="db-stat-lbl"><?php echo e($c['label']); ?></div>
                </div>
                <div class="db-stat-arr" style="color:<?php echo e($c['clr']); ?>;">
                    <i class="fas fa-arrow-right"></i>
                </div>
            </a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="row" style="margin: 0 -8px 24px;">
        <div class="col-md-7" style="padding: 0 8px; margin-bottom: 16px;">
            <div class="db-card">
                <div class="db-card-hd">
                    <span><i class="fas fa-chart-bar" style="color:#72a536;"></i> Category Breakdown</span>
                </div>
                <div class="db-card-bd">
                    <canvas id="catBarChart" style="max-height:230px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-5" style="padding: 0 8px; margin-bottom: 16px;">
            <div class="db-card">
                <div class="db-card-hd">
                    <span><i class="fas fa-chart-pie" style="color:#72a536;"></i> Content Mix</span>
                </div>
                <div class="db-card-bd" style="display:flex; align-items:center; justify-content:center;">
                    <canvas id="contentDonut" style="max-height:230px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row" style="margin: 0 -8px 24px;">
        <div class="col-md-7" style="padding: 0 8px; margin-bottom: 16px;">
            <div class="db-card">
                <div class="db-card-hd">
                    <span><i class="fas fa-box-open" style="color:#72a536;"></i> Recent Products</span>
                    <a href="<?php echo e(route('admin.product.index')); ?>" class="db-link-all">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="db-card-bd" style="padding:0;">
                    <table class="db-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $recentProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <img src="<?php echo e(asset($product->thumbnail)); ?>" alt="" class="db-thumb">
                                        <span><?php echo e(Str::limit($product->name, 35)); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="db-badge" style="<?php echo e($product->status == 'Active' ? 'background:#eef5e6;color:#72a536;' : 'background:#f5f5f5;color:#999;'); ?>">
                                        <?php echo e($product->status); ?>

                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="2" style="text-align:center;color:#aaa;padding:24px;">No products yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-5" style="padding: 0 8px; margin-bottom: 16px;">
            <div class="db-card">
                <div class="db-card-hd">
                    <span><i class="fas fa-envelope" style="color:#72a536;"></i> Recent Contacts</span>
                </div>
                <div class="db-card-bd" style="padding:0;">
                    <?php $__empty_1 = true; $__currentLoopData = $recentContacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="db-contact-row">
                        <div class="db-contact-av"><?php echo e(strtoupper(substr($contact->contact_name ?? 'U', 0, 1))); ?></div>
                        <div style="flex:1; min-width:0;">
                            <div class="db-contact-name"><?php echo e(Str::limit($contact->contact_name ?? '-', 18)); ?></div>
                            <div class="db-contact-email"><?php echo e(Str::limit($contact->contact_email ?? '-', 25)); ?></div>
                        </div>
                        <div class="db-contact-dt"><?php echo e($contact->created_at?->format('d M')); ?></div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div style="text-align:center;color:#aaa;padding:24px;">No messages yet</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row" style="margin: 0 -8px;">
        <div class="col-12" style="padding: 0 8px;">
            <div class="db-card">
                <div class="db-card-hd">
                    <span><i class="fas fa-newspaper" style="color:#72a536;"></i> Recent Blogs</span>
                    <a href="<?php echo e(route('admin.blog.index')); ?>" class="db-link-all">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="db-card-bd" style="padding:0;">
                    <table class="db-table">
                        <thead>
                            <tr>
                                <th>Blog</th>
                                <th style="white-space:nowrap;">Published</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $recentBlogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <img src="<?php echo e(asset($blog->image)); ?>" alt="" class="db-thumb">
                                        <span><?php echo e(Str::limit($blog->title, 60)); ?></span>
                                    </div>
                                </td>
                                <td style="color:#999; font-size:12px; white-space:nowrap;"><?php echo e($blog->created_at?->format('d M Y')); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="2" style="text-align:center;color:#aaa;padding:24px;">No blogs yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('css'); ?>
<!-- Chart.js loaded in head to ensure availability -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<style>
/* === Core Layout === */
.db-wrap {
    padding: 20px 24px;
    min-height: 100vh;
    background: #f4f5f7;
}

/* === Welcome Banner === */
.db-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    background: linear-gradient(135deg, #1e3a1e 0%, #2d6b1b 55%, #72a536 100%);
    border-radius: 12px;
    padding: 22px 26px;
    margin-bottom: 24px;
}
.db-banner-title {
    font-size: 18px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 4px;
}
.db-banner-sub {
    font-size: 13px;
    color: rgba(255,255,255,0.7);
    margin: 0;
}
.db-banner-date {
    font-size: 13px;
    color: rgba(255,255,255,0.85);
    background: rgba(255,255,255,0.15);
    padding: 7px 16px;
    border-radius: 20px;
    white-space: nowrap;
}

/* === Stat Card === */
.db-stat-card {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #fff;
    border-radius: 10px;
    padding: 16px 14px;
    text-decoration: none !important;
    border: 1px solid #eee;
    box-shadow: 0 1px 5px rgba(0,0,0,0.06);
    transition: all 0.25s;
    position: relative;
}
.db-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}
.db-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.db-stat-body { flex: 1; min-width: 0; }
.db-stat-num {
    font-size: 22px;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 3px;
}
.db-stat-lbl {
    font-size: 11px;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.db-stat-arr {
    font-size: 11px;
    opacity: 0.5;
    transition: all 0.25s;
}
.db-stat-card:hover .db-stat-arr {
    opacity: 1;
    transform: translateX(3px);
}

/* === Card === */
.db-card {
    background: #fff;
    border-radius: 10px;
    border: 1px solid #eee;
    box-shadow: 0 1px 5px rgba(0,0,0,0.05);
    overflow: hidden;
}
.db-card-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px;
    border-bottom: 1px solid #f3f3f3;
    font-size: 14px;
    font-weight: 600;
    color: #333;
}
.db-card-bd { padding: 16px 18px; }
.db-link-all {
    font-size: 12px;
    font-weight: 600;
    color: #72a536;
    text-decoration: none;
}
.db-link-all:hover { color: #5a8a2a; text-decoration: none; }

/* === Table === */
.db-table {
    width: 100%;
    border-collapse: collapse;
}
.db-table thead th {
    font-size: 11px;
    text-transform: uppercase;
    color: #aaa;
    font-weight: 600;
    padding: 9px 16px;
    background: #fafafa;
    border-bottom: 1px solid #f0f0f0;
    letter-spacing: 0.4px;
}
.db-table tbody td {
    padding: 10px 16px;
    font-size: 13px;
    color: #444;
    border-bottom: 1px solid #f8f8f8;
    vertical-align: middle;
}
.db-table tbody tr:last-child td { border-bottom: none; }
.db-table tbody tr:hover td { background: #f8fff3; }
.db-thumb {
    width: 36px;
    height: 36px;
    border-radius: 7px;
    object-fit: cover;
    border: 1px solid #eee;
    flex-shrink: 0;
}
.db-badge {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 20px;
    white-space: nowrap;
}

/* === Contact Rows === */
.db-contact-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    border-bottom: 1px solid #f8f8f8;
}
.db-contact-row:last-child { border-bottom: none; }
.db-contact-row:hover { background: #f8fff3; }
.db-contact-av {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: linear-gradient(135deg, #72a536, #4e7a25);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    flex-shrink: 0;
}
.db-contact-name { font-size: 13px; font-weight: 600; color: #333; margin-bottom: 1px; }
.db-contact-email { font-size: 11px; color: #aaa; }
.db-contact-dt { font-size: 11px; color: #bbb; white-space: nowrap; margin-left: auto; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('js'); ?>
<script>
window.onload = function() {
    // Bar Chart
    var barCtx = document.getElementById('catBarChart');
    if (barCtx) {
        new Chart(barCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Products', 'Industries', 'Solutions', 'Resources', 'Sub Cats', 'Child Cats'],
                datasets: [{
                    label: 'Count',
                    data: [<?php echo e($productCats); ?>, <?php echo e($industryCats); ?>, <?php echo e($solutionCats); ?>, <?php echo e($resourceCats); ?>, <?php echo e($subCats); ?>, <?php echo e($childCats); ?>],
                    backgroundColor: ['rgba(114,165,54,.75)','rgba(59,130,246,.75)','rgba(245,158,11,.75)','rgba(139,92,246,.75)','rgba(6,182,212,.75)','rgba(239,68,68,.75)'],
                    borderColor:     ['#72a536','#3b82f6','#f59e0b','#8b5cf6','#06b6d4','#ef4444'],
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f5f5f5' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // Donut Chart
    var donutCtx = document.getElementById('contentDonut');
    if (donutCtx) {
        new Chart(donutCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Products', 'Blogs', 'Brands', 'FAQs'],
                datasets: [{
                    data: [<?php echo e($totalProducts); ?>, <?php echo e($totalBlogs); ?>, <?php echo e($totalBrands); ?>, <?php echo e($totalFaqs); ?>],
                    backgroundColor: ['#72a536','#8b5cf6','#f59e0b','#ef4444'],
                    borderColor: '#fff',
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 14, usePointStyle: true, font: { size: 12 } } }
                }
            }
        });
    }
};
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/dashboard/index.blade.php ENDPATH**/ ?>