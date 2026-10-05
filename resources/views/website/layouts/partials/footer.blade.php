@php
    $resources = App\Models\Blog::where('type', 'Blog')->where('status', 'Active')->latest()->take(3)->get();
@endphp


<footer class="default-footer footer-one bg_cover"
    style="background-image: url({{ asset('frontend/images/home-one/bg/footer-bg.jpg') }});">
    <div class="container">
        <!--=== Footer Newsletter ===-->
        <!-- <div class="footer-newsletter">
            <div class="newsletter-inner-wrap">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="section-title">
                            <h3>Join Our Community for Engineering Updates Newsletter</h3>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="newsletter-form">
                            <form autocomplete="off" id="ajax_form" method="POST" action="{{ route('subscriptions.store') }}">
                                @csrf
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
                            <img src="{{ asset($siteInfo->logo) }}" width="100" height="100" class="mb-25" style="object-fit: contain;" alt="{{ $siteInfo->name ?? 'Unique Prime Engineering Solutions Logo' }}" loading="lazy">
                            <p>{{ $siteInfo->footer_content ?? $siteInfo->name }}</p>
                            <div class="social-box">
                                <a href="{{ $siteInfo->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="{{ $siteInfo->twitter_url }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                                <a href="{{ $siteInfo->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                <a href="{{ $siteInfo->pinterest_url }}" target="_blank" rel="noopener noreferrer" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                                <a href="{{ $siteInfo->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                <a href="{{ $siteInfo->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 order-xl-2 order-3">
                    <div class="row px-xl-5">
                        <div class="col-md-6">
                            <!--=== Footer Widget ===-->
                            <div class="footer-widget footer-nav-widget mb-40">
                                <h3 class="widget-title">Our Link</h3>
                                <div class="widget-content">
                                    <ul class="widget-nav">
                                        <li><a href="{{ route('aboutUs') }}">About</a></li>
                                        <li><a href="{{ route('ourBusiness') }}">Our Business</a></li>
                                        <li><a href="{{ route('products') }}">Products</a></li>
                                        <li><a href="{{ route('solutions') }}">Solutions</a></li>
                                        <li><a href="{{ route('industries') }}">Industries</a></li>
                                        <li><a href="{{ route('contactUs') }}">Contact us</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!--=== Footer Widget ===-->
                            <div class="footer-widget footer-contact-info-widget mb-40">
                                <h3 class="widget-title">Address</h3>
                                <div class="widget-content">
                                    <div class="agricko-info-box mb-25">
                                        <div class="icon">
                                            <i class="far fa-map-marker-alt"></i>
                                        </div>
                                        <div class="content">
                                            <span class="title">Location</span>
                                            <p>{{ $siteInfo->address ?? 'Baishteki, Mirpur 13, Dhaka-1216, Bangladesh' }}</p>
                                        </div>
                                    </div>
                                    <div class="agricko-info-box mb-25">
                                        <div class="icon">
                                            <i class="far fa-envelope"></i>
                                        </div>
                                        <div class="content">
                                            <span class="title">Email</span>
                                            <p><a href="mailto:{{ $siteInfo->email }}">{{ $siteInfo->email }}</a></p>
                                        </div>
                                    </div>
                                    <div class="agricko-info-box mb-25">
                                        <div class="icon">
                                            <i class="far fa-phone-alt"></i>
                                        </div>
                                        <div class="content">
                                            <span class="title">Phone</span>
                                            <p><a href="tel:{{ $siteInfo->phone }}">{{ $siteInfo->phone }}</a></p>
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
                        <h3 class="widget-title">Recent Resources</h3>
                        <div class="widget-content">
                            @foreach ($resources as $res)
                                <div class="recent-post-item">
                                    <div class="thumbnail">
                                        <img src="{{ asset($res->image) }}" alt="{{ $res->title }}">
                                    </div>
                                    <div class="content">
                                        <h4><a
                                                href="{{ url($res->slug) }}">{{ $res->title }}</a>
                                        </h4>
                                    </div>
                                </div>
                            @endforeach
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
                        <p>&copy; 2026 All rights reserved by {{ $siteInfo->name }}.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="copyright-link float-lg-end text-center">
                        <a href="{{ url('privacy-policy') }}">Privacy Policy</a>
                        <a href="{{ url('terms-conditions') }}">Terms & Condition</a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
