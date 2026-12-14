@php
    $resources = App\Models\Blog::where('type', 'Blog')->where('status', 'Active')->latest()->take(3)->get();
@endphp


<footer class="default-footer footer-one site-footer-clean">
    <div class="container">
        <!--=== Footer Widget area ===-->
        <div class="footer-widget-area pt-60 pb-30">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12 order-1">
                    <!--=== Footer Widget ===-->
                    <div class="footer-widget footer-about-widget mb-40">
                        <div class="widget-content">
                            @if(!empty($siteInfo->logo))
                                <img src="{{ asset($siteInfo->logo) }}" width="100" height="100" class="mb-25" style="object-fit: contain;" alt="{{ $siteInfo->name ?? 'Logo' }}" loading="lazy">
                            @endif
                            @if(!empty($siteInfo->footer_content) || !empty($siteInfo->name))
                                <p>{{ $siteInfo->footer_content ?? $siteInfo->name }}</p>
                            @endif
                            <div class="social-box">
                                @if(!empty($siteInfo->facebook_url))<a href="{{ $siteInfo->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                                @if(!empty($siteInfo->twitter_url))<a href="{{ $siteInfo->twitter_url }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>@endif
                                @if(!empty($siteInfo->linkedin_url))<a href="{{ $siteInfo->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                                @if(!empty($siteInfo->pinterest_url))<a href="{{ $siteInfo->pinterest_url }}" target="_blank" rel="noopener noreferrer" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>@endif
                                @if(!empty($siteInfo->instagram_url))<a href="{{ $siteInfo->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                                @if(!empty($siteInfo->youtube_url))<a href="{{ $siteInfo->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>@endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-md-12 order-xl-2 order-2">
                    <div class="row">
                        <div class="col-md-5">
                            <!--=== Footer Widget ===-->
                            <div class="footer-widget footer-nav-widget mb-40">
                                <h4 class="widget-title">Our Link</h4>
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
                                <h4 class="widget-title">Address</h4>
                                <div class="widget-content">
                                    @if(!empty($siteInfo->address))
                                    <div class="agricko-info-box mb-25">
                                        <div class="icon">
                                            <i class="far fa-map-marker-alt"></i>
                                        </div>
                                        <div class="content">
                                            <span class="title">Location</span>
                                            <p>{{ $siteInfo->address }}</p>
                                        </div>
                                    </div>
                                    @endif
                                    @if(!empty($siteInfo->email))
                                    <div class="agricko-info-box mb-25">
                                        <div class="icon">
                                            <i class="far fa-envelope"></i>
                                        </div>
                                        <div class="content">
                                            <span class="title">Email</span>
                                            <p><a href="mailto:{{ $siteInfo->email }}">{{ $siteInfo->email }}</a></p>
                                        </div>
                                    </div>
                                    @endif
                                    @if(!empty($siteInfo->phone))
                                    <div class="agricko-info-box mb-25">
                                        <div class="icon">
                                            <i class="far fa-phone-alt"></i>
                                        </div>
                                        <div class="content">
                                            <span class="title">Phone</span>
                                            <p><a href="tel:{{ $siteInfo->phone }}">{{ $siteInfo->phone }}</a></p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if($resources->count() > 0)
                <div class="col-xl-3 col-md-6 order-2 order-xl-3">
                    <!--=== Footer Widget ===-->
                    <div class="footer-widget footer-recent-post-widget mb-40">
                        <h4 class="widget-title">Recent Resources</h4>
                        <div class="widget-content">
                            @foreach ($resources as $res)
                                <div class="recent-post-item">
                                    @if($res->image)
                                    <div class="thumbnail">
                                        <img src="{{ asset($res->image) }}" alt="{{ $res->title }}">
                                    </div>
                                    @endif
                                    <div class="content">
                                        <h6><a
                                                href="{{ url($res->slug) }}">{{ $res->title }}</a>
                                        </h6>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    <!--=== Copyright Area ===-->
    <div class="copyright-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="copyright-text text-center text-lg-start">
                        <p>&copy; 2026 {{ $siteInfo->name ?? 'Electrolink Bangladesh' }} | Developed By _ <a href="https://www.saitsols.com/" target="_blank" rel="noopener noreferrer" style="color: var(--brand-primary, #F28E2C);">SA IT Solutions</a></p>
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
