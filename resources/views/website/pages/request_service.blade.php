@extends('website.layouts.master')
@section('title', 'Request For Services | ' . (!empty($siteInfo?->name) ? $siteInfo->name : 'Electrolink Bangladesh'))
@section('description', 'Request a quote for our advanced electrical testing, calibration, and engineering services at Unique Prime Engineering Solutions.')
@section('keyword', 'request service, engineering quote, electrical testing, calibration services')
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    <style>
        .wrapper {
            background-color: #EAEAEA !important;
        }

        .quote-form {
            /* background: #ffffff; */
            max-width: 550px;
            margin: 0 auto;
            padding: 30px;
            /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
        }

        .quote-form h2 {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: center;
        }

        .quote-form p {
            font-size: 14px;
            color: #333;
            margin-bottom: 20px;
        }

        .quote-form input[type="text"],
        .quote-form input[type="email"],
        .quote-form select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 12px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 0;
        }

        .quote-form textarea,
        .quote-form input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 12px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 0;
            font-family: var(--site-font);
        }

        .quote-form input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 12px;
            font-size: 14px;
            font-family: var(--site-font);
            border: 1px solid #ccc;
            border-radius: 0;
            background-color: #ffffff;
            /* Force white background */
            color: #333;
        }

        .quote-form button {
            width: 100%;
            padding: 12px;
            background-color: #f9be00;
            border: none;
            font-size: 16px;
            font-weight: bold;
            color: #333;
            cursor: pointer;
        }

        .quote-form button:hover {
            background-color: #e0aa00;
        }
    </style>
    <div class="bread-crumb text-center">
        <div class="container">
            <div class="text">
                {{-- <h1 style="color:#ffffff;">Request For Services</h1> --}}
            </div>
        </div>
    </div>

    <!-- about us part start -->
    <div class="wrapper">
        <form class="quote-form" method="POST" action="{{route('requestForServices.store')}}" enctype="multipart/form-data">
            @csrf

            <h2>Request a Services</h2>
            <p>We’re here to help you find the right service to install, troubleshoot, or maintain your critical network cabling infrastructure — exactly the way you need it.</p>

            <input type="text" name="full_name" placeholder="Full name*" required>
            <input type="text" name="phone" placeholder="Business Phone*" required>
            <input type="email" name="email" placeholder="Business Email*" required>
            <input type="text" name="company" placeholder="Company Name*" required>
            <input type="text" name="address" placeholder="Address*" required>
            <textarea name="problem_details" placeholder="Describe your problem*" rows="4" required></textarea>
            <input type="file" name="problem_image" accept="image/*">

            <button type="submit">Get Started</button>
        </form>
    </div>

    <!-- about us part end -->
@endsection
