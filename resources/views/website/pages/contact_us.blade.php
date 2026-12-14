@extends('website.layouts.master')
@section('title', 'Contact Us | Unique Prime Engineering Solutions')
@section('description', 'Get in touch with Unique Prime Engineering Solutions for advanced electrical testing, calibration services, and technical support.')
@section('keyword', 'Contact Unique Prime Engineering Solutions, testing services inquiry, calibration support, engineering consulting Bangladesh')
@section('url', url()->current())
@section('canonical', url()->current())
@section('content')

    <main><!--====== Start Page Banner ======-->
        @if($banner && $banner->banner)
        <section class="page-banner bg_cover" style="background-image: url('{{ asset($banner->banner) }}');">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>{{ $banner->title ?? 'Contact Us' }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>{{ $banner->title ?? 'Contact Us' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
        <!--====== End Page Banner ======-->
        @if($siteInfo && ($siteInfo->phone || $siteInfo->email || $siteInfo->address))
        <!--====== Start Contact Info Section ======-->
        <section class="agricko-contact-info-sec pt-130">
            <div class="container">
                <!-- Contact Info Wrapper -->
                <div class="contact-info-wrapper">
                    <div class="row g-lg-0">
                        @if($siteInfo->phone || $siteInfo->phone_optional)
                        <div class="col-lg-4 col-md-6 col-sm-12 column-border">
                            <!-- Agricko Contact Info Box -->
                            <div class="agricko-contact-info-box mb-5 mb-lg-0" data-aos="fade-up" data-aos-duration="1000">
                                <div class="icon">
                                    <i class="far fa-phone-alt"></i>
                                </div>
                                <div class="content">
                                    <h5>Call This Number</h5>
                                    @if($siteInfo->phone)
                                    <p><a href="tel:{{ $siteInfo->phone }}">{{ $siteInfo->phone }}</a></p>
                                    @endif
                                    @if($siteInfo->phone_optional)
                                    <p><a href="tel:{{ $siteInfo->phone_optional }}">{{ $siteInfo->phone_optional }}</a></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($siteInfo->email || $siteInfo->email_optional)
                        <div class="col-lg-4 col-md-6 col-sm-12 column-border">
                            <!-- Agricko Contact Info Box -->
                            <div class="agricko-contact-info-box mb-5 mb-lg-0" data-aos="fade-up" data-aos-duration="1200">
                                <div class="icon">
                                    <i class="far fa-envelope"></i>
                                </div>
                                <div class="content">
                                    <h5>Email Address</h5>
                                    @if($siteInfo->email)
                                    <p><a href="mailto:{{ $siteInfo->email }}">{{ $siteInfo->email }}</a></p>
                                    @endif
                                    @if($siteInfo->email_optional)
                                    <p><a href="mailto:{{ $siteInfo->email_optional }}">{{ $siteInfo->email_optional }}</a></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($siteInfo->address)
                        <div class="col-lg-4 col-md-6 col-sm-12 column-border">
                            <!-- Agricko Contact Info Box -->
                            <div class="agricko-contact-info-box" data-aos="fade-up" data-aos-duration="1400">
                                <div class="icon">
                                    <i class="far fa-map-marker-alt"></i>
                                </div>
                                <div class="content">
                                    <h5>Our Location</h5>
                                    <p>{{ $siteInfo->address }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Contact Info Section ======-->
        @endif
        <!--====== Start Contact Section ======-->
        <section class="agricko-contact-sec pt-90 pb-130">
            <div class="container">
                <!-- Contact Wrapper -->
                <div class="contact-wrapper">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <!-- Section Title -->
                            <div class="section-title text-center mb-60 text-white" data-aos="fade-up"
                                data-aos-duration="1000">
                                <span class="sub-title"><i class="fas fa-envelope"></i>Get in Touch</span>
                                <h2>Get in Touch</h2>
                            </div>
                        </div>
                    </div>
                    <!-- Contact Form -->
                    <form autocapitalize="off" action="{{ route('contactUs.store') }}" id="ajax_form" method="POST"
                        class="contact-form" data-aos="fade-up" data-aos-duration="1200">
                        @csrf
                        <div class="row justify-content-center">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Your Name*</label>
                                    <input type="text" class="form_control" placeholder="Your Name*" name="contact_name"
                                        required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Your email*</label>
                                    <input type="text" class="form_control" placeholder="Your Email*"
                                        name="contact_email" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Your Phone*</label>
                                    <input type="text" class="form_control" placeholder="Enter phone*"
                                        name="contact_telephone" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Subject*</label>
                                    <input type="text" class="form_control" placeholder="Enter subject*"
                                        name="contact_subject" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <label>Your message*</label>
                                <div class="form-group">
                                    <textarea name="inquiry_message" class="form_control" placeholder="Write message" rows="6" cols="5"></textarea>
                                </div>
                            </div>
                            @if(config('services.recaptcha.site_key'))
                            <div class="g-recaptcha mb-3" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                            @if ($errors->has('captcha'))
                                <span class="text-danger">{{ $errors->first('captcha') }}</span>
                            @endif
                            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                            @endif

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <button class="theme-btn style-one" id="submit-btn">Send Message</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
        <!--====== End Contact Section ======-->
        <!--====== Start Map Section ======-->
        <section class="agricko-map-sec">
            <!--=== Map Box ===-->
            <div class="map-box" data-aos="fade-up" data-aos-duration="1300">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5000!2d87.70365756587404!3d23.489444177112155!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4bc5d7a41cf40c19%3A0x41709185527ebd00!2sUnique%20Prime%20Engineering%20Solutions!5e0!3m2!1sen!2sbd!4v1791176602563!5m2!1sen!2sbd" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </section><!--====== End Map Section ======-->
    </main>

@endsection

@push('js')
@endpush
