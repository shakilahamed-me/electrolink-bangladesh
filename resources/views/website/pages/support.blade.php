@extends('website.layouts.master')
@section('title', 'Support | ' . (!empty($siteInfo?->name) ? $siteInfo->name : 'Electrolink Bangladesh'))
@section('description', 'Get answers to your questions and support information on our Support page.')
@section('keyword', 'support, help, FAQ, customer support, contact')
@section('image', asset('frontend/images/page_header/ph_support_bg.png'))
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')
    <div class="pageHeader">
        <div class="pageHeader_bg">
            <img src="{{asset('frontend/images/page_header/ph_support_bg.png')}}" alt="page-header" loading="lazy">
        </div>
        <div class="pageHeader_inner">
            <h1 class="pageHeader_title" style="color: #ffffff;">SUPPORT</h1>
        </div>
    </div>

    <nav class="pankuzu">
        <div class="pankuzu_inner">
            <ul class="pankuzu_list">
                <li class="pankuzu_item"><a href="{{route('home')}}">HOME</a></li>
                <li class="pankuzu_item">SUPPORT</li>
            </ul>
        </div>
    </nav>
    <div class="contents contents-noSide">
        <article class="contents_main">
            <section class="section">
                <div class="section_inner">
                    <p></p>
                    <div class="support">
                        <div class="support_inner">
                            <ul class="support_list">
                                <li class="support_item"><a href="{{route('support.faq')}}">
                                        <div class="support_icon"><img src="{{asset('frontend/images/support/support_icon01.png')}}"
                                                alt="FAQ" loading="lazy" width="41" height="60" /></div>

                                        <h2 class="support_name"><span
                                                style="font-size: 26px;"><strong><br />FAQ</strong></span></h2>
                                    </a></li>
                                <li class="support_item"><a href="{{route('blogs')}}">
                                        <div class="support_icon"><img src="{{asset('frontend/images/support/support_icon02.png')}}"
                                                alt="Blogs" loading="lazy" width="43" height="51" /></div>

                                        <h2 class="support_name"><span
                                                style="font-size: 26px;"><strong><br />Blogs</strong></span></h2>

                                        <p class="support_text"></p>
                                    </a></li>
                                <li class="support_item"><a href="#"
                                        target="_blank" rel="noopener noreferrer">
                                        <div class="support_icon"><img src="{{asset('frontend/images/support/support_icon03.png')}}"
                                                alt="Video" loading="lazy" width="62" height="37" /></div>

                                        <h2 class="support_name"><strong><span
                                                    style="font-size: 26px;"><br />Video</span></strong></h2>

                                        <p class="support_text"></p>
                                    </a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="section section-wide fadeInUp mt100-pc mt50-sp w100p-sp">
                        <div class="bottomContact wa-sp">
                            <div class="bottomContact_bg"><img src="{{asset('frontend/images/global/bottomContact_bg.png')}}"
                                    alt="CONTACT" loading="lazy" /></div>

                            <div class="bottomContact_inner">
                                <div class="bottomContact_container">
                                    <h2 class="bottomContact_title bottomContact_title-jp">CONTACT</h2>

                                    <p class="bottomContact_text">Please feel free to contact us if you have any questions
                                        or concerns.</p>
                                </div>

                                <div class="bottomContact_linkArea">
                                    <div class="bottomContact_linkText"><svg viewbox="0 0 100 100">
                                            <path d="M 0,50 a 50,50 0 1,1 0,1 z" id="circle"></path> <text>
                                                <textpath xlink:href="#circle"> Contact Us Contact Us Contact Us Contact Us
                                                    Contact Us </textpath>
                                            </text>
                                        </svg></div>

                                    <div class="bottomContact_link"><a href="{{route('contactUs')}}"><span>CONTACT</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </article>
    </div>
@endsection


@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Support",
  "url": "{{ url()->current() }}",
  "description": "Get answers to your questions and support information on our Support page.",
  "inLanguage": "{{ app()->getLocale() }}",
  "breadcrumb": {
    "@type": "BreadcrumbList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "{{ url('/') }}"
      },
      {
        "@type": "ListItem",
        "position": 2,
        "name": "Support",
        "item": "{{ url()->current() }}"
      }
    ]
  },
  "publisher": {
    "@type": "Organization",
    "name": "Unique Prime Engineering Solutions",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset($siteInfo->logo ?? 'frontend/images/logo.png') }}"
    }
  },
  "mainEntity": [
    {
      "@type": "FAQPage",
      "name": "Frequently Asked Questions",
      "url": "{{ route('support.faq') }}"
    },
    {
      "@type": "Blog",
      "name": "Blogs",
      "url": "{{ route('blogs') }}"
    }
  ]
}
</script>
@endpush
