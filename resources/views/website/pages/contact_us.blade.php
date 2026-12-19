@extends('website.layouts.master')
@section('title', 'Contact Us | ' . ($siteInfo->name ?? 'Electrolink Bangladesh'))
@section('description', 'Get in touch with ' . ($siteInfo->name ?? 'Electrolink Bangladesh') . ' for electrical testing, calibration services, products, and technical support.')
@section('keyword', 'Contact Electrolink Bangladesh, testing services inquiry, calibration support, engineering consulting Bangladesh')
@section('url', url()->current())
@section('canonical', url()->current())
@section('content')

    <main>
        <!--====== Start Page Banner / Breadcrumb ======-->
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

        <!--====== Start Contact Section ======-->
        <section class="ct-main-sec">
            <div class="container">
                <div class="row g-4 align-items-stretch">
                    <!-- Left Column: Contact Information -->
                    <div class="col-lg-5">
                        <div class="ct-info-card">
                            <div class="ct-info-head">
                                <span class="ct-eyebrow">Contact Information</span>
                                <h1 class="ct-info-title">Let's Connect With Our Team</h1>
                                <p class="ct-info-desc">Reach out to us for product inquiries, technical assistance, or customized engineering solutions.</p>
                            </div>

                            @if($siteInfo && ($siteInfo->phone || $siteInfo->phone_optional || $siteInfo->email || $siteInfo->email_optional || $siteInfo->address || $siteInfo->whatsapp_number))
                            <div class="ct-info-list">
                                @if(!empty($siteInfo->phone) || !empty($siteInfo->phone_optional))
                                <div class="ct-info-item">
                                    <div class="ct-info-icon">
                                        <i class="far fa-phone-alt"></i>
                                    </div>
                                    <div class="ct-info-body">
                                        <span class="ct-info-label">Phone Number</span>
                                        @if(!empty($siteInfo->phone))
                                            <a href="tel:{{ $siteInfo->phone }}" class="ct-info-value">{{ $siteInfo->phone }}</a>
                                        @endif
                                        @if(!empty($siteInfo->phone_optional))
                                            <a href="tel:{{ $siteInfo->phone_optional }}" class="ct-info-value">{{ $siteInfo->phone_optional }}</a>
                                        @endif
                                    </div>
                                </div>
                                @endif

                                @if(!empty($siteInfo->email) || !empty($siteInfo->email_optional))
                                <div class="ct-info-item">
                                    <div class="ct-info-icon">
                                        <i class="far fa-envelope"></i>
                                    </div>
                                    <div class="ct-info-body">
                                        <span class="ct-info-label">Email Address</span>
                                        @if(!empty($siteInfo->email))
                                            <a href="mailto:{{ $siteInfo->email }}" class="ct-info-value">{{ $siteInfo->email }}</a>
                                        @endif
                                        @if(!empty($siteInfo->email_optional))
                                            <a href="mailto:{{ $siteInfo->email_optional }}" class="ct-info-value">{{ $siteInfo->email_optional }}</a>
                                        @endif
                                    </div>
                                </div>
                                @endif

                                @if(!empty($siteInfo->address))
                                <div class="ct-info-item">
                                    <div class="ct-info-icon">
                                        <i class="far fa-map-marker-alt"></i>
                                    </div>
                                    <div class="ct-info-body">
                                        <span class="ct-info-label">Office Address</span>
                                        <p class="ct-info-value mb-0">{{ $siteInfo->address }}</p>
                                    </div>
                                </div>
                                @endif

                                @if(!empty($siteInfo->whatsapp_number))
                                @php
                                    $waNumber = preg_replace('/\D+/', '', $siteInfo->whatsapp_number);
                                @endphp
                                <div class="ct-info-item">
                                    <div class="ct-info-icon ct-info-icon-wa">
                                        <i class="fab fa-whatsapp"></i>
                                    </div>
                                    <div class="ct-info-body">
                                        <span class="ct-info-label">WhatsApp</span>
                                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="ct-info-value">{{ $siteInfo->whatsapp_number }}</a>
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endif

                            @if($siteInfo && ($siteInfo->facebook_url || $siteInfo->twitter_url || $siteInfo->linkedin_url || $siteInfo->instagram_url || $siteInfo->youtube_url))
                            <div class="ct-social-wrap">
                                <span class="ct-social-label">Follow Us</span>
                                <div class="ct-social-links">
                                    @if(!empty($siteInfo->facebook_url))
                                        <a href="{{ $siteInfo->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    @endif
                                    @if(!empty($siteInfo->twitter_url))
                                        <a href="{{ $siteInfo->twitter_url }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                                    @endif
                                    @if(!empty($siteInfo->linkedin_url))
                                        <a href="{{ $siteInfo->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                    @endif
                                    @if(!empty($siteInfo->instagram_url))
                                        <a href="{{ $siteInfo->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                    @endif
                                    @if(!empty($siteInfo->youtube_url))
                                        <a href="{{ $siteInfo->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Right Column: Contact Form -->
                    <div class="col-lg-7">
                        <div class="ct-form-card">
                            <div class="ct-form-head">
                                <span class="ct-eyebrow">Send Inquiry</span>
                                <h2 class="ct-form-title">Get in Touch</h2>
                                <p class="ct-form-desc">Fill out the form below and our team will get back to you promptly.</p>
                            </div>

                            <form autocapitalize="off" action="{{ route('contactUs.store') }}" id="ajax_form" method="POST" class="ct-form">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="ct-field">
                                            <label for="contact_name">Your Name <span class="text-danger">*</span></label>
                                            <input type="text" id="contact_name" class="ct-input" placeholder="Enter your full name" name="contact_name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="ct-field">
                                            <label for="contact_email">Your Email <span class="text-danger">*</span></label>
                                            <input type="email" id="contact_email" class="ct-input" placeholder="Enter your email address" name="contact_email" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="ct-field">
                                            <label for="contact_telephone">Your Phone <span class="text-danger">*</span></label>
                                            <input type="text" id="contact_telephone" class="ct-input" placeholder="Enter phone number" name="contact_telephone" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="ct-field">
                                            <label for="contact_subject">Subject <span class="text-danger">*</span></label>
                                            <input type="text" id="contact_subject" class="ct-input" placeholder="Enter subject" name="contact_subject" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="ct-field">
                                            <label for="inquiry_message">Your Message</label>
                                            <textarea id="inquiry_message" name="inquiry_message" class="ct-textarea" placeholder="Write your message or inquiry details..." rows="5"></textarea>
                                        </div>
                                    </div>

                                    @if(config('services.recaptcha.site_key'))
                                    <div class="col-12">
                                        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                                        @if ($errors->has('captcha'))
                                            <span class="text-danger d-block mt-1">{{ $errors->first('captcha') }}</span>
                                        @endif
                                        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                                    </div>
                                    @endif

                                    <div class="col-12 pt-1">
                                        <button type="submit" class="ct-submit-btn" id="submit-btn">
                                            <span>Send Message</span>
                                            <i class="far fa-paper-plane"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Contact Section ======-->

        <!--====== Start Map Section ======-->
        <section class="ct-map-sec">
            <div class="container">
                <div class="ct-map-card">
                    @php
                        $mapSrc = !empty($siteInfo->address)
                            ? 'https://maps.google.com/maps?q=' . urlencode($siteInfo->address) . '&t=&z=15&ie=UTF8&iwloc=&output=embed'
                            : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5000!2d87.70365756587404!3d23.489444177112155!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4bc5d7a41cf40c19%3A0x41709185527ebd00!2sUnique%20Prime%20Engineering%20Solutions!5e0!3m2!1sen!2sbd!4v1791176602563!5m2!1sen!2sbd';
                    @endphp
                    <iframe src="{{ $mapSrc }}" width="100%" height="380" style="border:0; display:block;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" title="Office Location Map"></iframe>
                </div>
            </div>
        </section>
        <!--====== End Map Section ======-->
    </main>

@endsection

@push('js')
@endpush
