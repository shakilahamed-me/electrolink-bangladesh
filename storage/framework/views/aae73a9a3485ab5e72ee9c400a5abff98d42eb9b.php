<?php
    $resources = App\Models\Blog::where('type', 'Blog')->where('status', 'Active')->latest()->take(3)->get();
?>


<footer class="default-footer footer-one bg_cover"
    style="background-image: url(<?php echo e(asset('frontend/images/home-one/bg/footer-bg.jpg')); ?>);">
    <div class="container">
        <!--=== Footer Newsletter ===-->
        <!-- <div class="footer-newsletter">
            <div class="newsletter-inner-wrap">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="section-title">
                            <h3>Join Our Community for Agricultural Updates Newsletter</h3>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="newsletter-form">
                            <form autocomplete="off" id="ajax_form" method="POST" action="<?php echo e(route('subscriptions.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <div class="form-group">
                                    <input type="email" class="form_control" placeholder="Your email address"
                                        name="email" required>
                                    <button class="submit-btn" id="submit-btn">Subscribe</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!--=== Footer Widget area ===-->
        <div class="footer-widget-area pt-60 pb-30">
            <div class="row">
                <div class="col-xl-3 col-md-6 col-sm-12 order-1">
                    <!--=== Footer Widget ===-->
                    <div class="footer-widget footer-about-widget mb-40">
                        <div class="widget-content">
                            <img src="<?php echo e(asset($siteInfo->logo)); ?>" width="100" class="mb-25" alt="<?php echo e($siteInfo->name); ?>">
                            <p><?php echo e($siteInfo->footer_content ?? $siteInfo->name); ?></p>
                            <div class="social-box">
                                <a href="<?php echo e($siteInfo->facebook_url); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a href="<?php echo e($siteInfo->twitter_url); ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a href="<?php echo e($siteInfo->linkedin_url); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                <a href="<?php echo e($siteInfo->pinterest_url); ?>" target="_blank"><i class="fab fa-pinterest-p"></i></a>
                                <a href="<?php echo e($siteInfo->instagram_url); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 order-xl-2 order-3">
                    <div class="row px-xl-5">
                        <div class="col-md-6">
                            <!--=== Footer Widget ===-->
                            <div class="footer-widget footer-nav-widget mb-40">
                                <h4 class="widget-title">Our Link</h4>
                                <div class="widget-content">
                                    <ul class="widget-nav">
                                        <li><a href="<?php echo e(route('aboutUs')); ?>">About</a></li>
                                        <li><a href="<?php echo e(route('ourBusiness')); ?>">Our Business</a></li>
                                        <li><a href="<?php echo e(route('products')); ?>">Products</a></li>
                                        <li><a href="<?php echo e(route('solutions')); ?>">Solutions</a></li>
                                        <li><a href="<?php echo e(route('industries')); ?>">Industries</a></li>
                                        <li><a href="<?php echo e(route('contactUs')); ?>">Contact us</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!--=== Footer Widget ===-->
                            <div class="footer-widget footer-contact-info-widget mb-40">
                                <h4 class="widget-title">Address</h4>
                                <div class="widget-content">
                                    <div class="agricko-info-box mb-25">
                                        <div class="icon">
                                            <i class="far fa-map-marker-alt"></i>
                                        </div>
                                        <div class="content">
                                            <span class="title">Location</span>
                                            <p>Baishteki, Mipur 13, Dhaka-1216, Bangladesh</p>
                                        </div>
                                    </div>
                                    <div class="agricko-info-box mb-25">
                                        <div class="icon">
                                            <i class="far fa-envelope"></i>
                                        </div>
                                        <div class="content">
                                            <span class="title">Email</span>
                                            <p><a href="mailto:<?php echo e($siteInfo->email); ?>"><?php echo e($siteInfo->email); ?></a></p>
                                        </div>
                                    </div>
                                    <div class="agricko-info-box mb-25">
                                        <div class="icon">
                                            <i class="far fa-phone-alt"></i>
                                        </div>
                                        <div class="content">
                                            <span class="title">Phone</span>
                                            <p><a href="tel:<?php echo e($siteInfo->phone); ?>"><?php echo e($siteInfo->phone); ?></a></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 order-2 order-xl-3">
                    <!--=== Footer Widget ===-->
                    <div class="footer-widget footer-recent-post-widget mb-40">
                        <h4 class="widget-title">Recent Resources</h4>
                        <div class="widget-content">
                            <?php $__currentLoopData = $resources; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="recent-post-item">
                                    <div class="thumbnail">
                                        <img src="<?php echo e(asset($res->image)); ?>" alt="<?php echo e($res->title); ?>">
                                    </div>
                                    <div class="content">
                                        <h6><a
                                                href="<?php echo e(url($res->slug)); ?>"><?php echo e($res->title); ?></a>
                                        </h6>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--=== Copyright Area ===-->
    <div class="copyright-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="copyright-text text-center text-lg-start">
                        <p>&copy; 2026 All rights reserved by <?php echo e($siteInfo->name); ?>.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="copyright-link float-lg-end text-center">
                        <a href="<?php echo e(url('privacy-policy')); ?>">Privacy Policy</a>
                        <a href="<?php echo e(url('terms-conditions')); ?>">Terms & Condition</a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH C:\Users\user\Downloads\app\resources\views/website/layouts/partials/footer.blade.php ENDPATH**/ ?>