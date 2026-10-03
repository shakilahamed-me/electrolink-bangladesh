<?php $__env->startSection('title', 'Support | Kyoritsu Bangladesh'); ?>
<?php $__env->startSection('description', 'Get answers to your questions and support information on our Support page.'); ?>
<?php $__env->startSection('keyword', 'support, help, FAQ, customer support, contact'); ?>
<?php $__env->startSection('image', asset('frontend/images/page_header/ph_support_bg.png')); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>


<?php $__env->startSection('content'); ?>
    <div class="pageHeader">
        <div class="pageHeader_bg">
            <img src="<?php echo e(asset('frontend/images/page_header/ph_support_bg.png')); ?>" alt="page-header" loading="lazy">
        </div>
        <div class="pageHeader_inner">
            <h1 class="pageHeader_title" style="color: #ffffff;">SUPPORT</h1>
        </div>
    </div>

    <nav class="pankuzu">
        <div class="pankuzu_inner">
            <ul class="pankuzu_list">
                <li class="pankuzu_item"><a href="<?php echo e(route('home')); ?>">HOME</a></li>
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
                                <li class="support_item"><a href="<?php echo e(route('support.faq')); ?>">
                                        <div class="support_icon"><img src="<?php echo e(asset('frontend/images/support/support_icon01.png')); ?>"
                                                alt="FAQ" loading="lazy" width="41" height="60" /></div>

                                        <h2 class="support_name"><span
                                                style="font-size: 26px;"><strong><br />FAQ</strong></span></h2>
                                    </a></li>
                                <li class="support_item"><a href="<?php echo e(route('blogs')); ?>">
                                        <div class="support_icon"><img src="<?php echo e(asset('frontend/images/support/support_icon02.png')); ?>"
                                                alt="Blogs" loading="lazy" width="43" height="51" /></div>

                                        <h2 class="support_name"><span
                                                style="font-size: 26px;"><strong><br />Blogs</strong></span></h2>

                                        <p class="support_text"></p>
                                    </a></li>
                                <li class="support_item"><a href="#"
                                        target="_blank" rel="noopener noreferrer">
                                        <div class="support_icon"><img src="<?php echo e(asset('frontend/images/support/support_icon03.png')); ?>"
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
                            <div class="bottomContact_bg"><img src="<?php echo e(asset('frontend/images/global/bottomContact_bg.png')); ?>"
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

                                    <div class="bottomContact_link"><a href="<?php echo e(route('contactUs')); ?>"><span>CONTACT</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </article>
    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Support",
  "url": "<?php echo e(url()->current()); ?>",
  "description": "Get answers to your questions and support information on our Support page.",
  "inLanguage": "<?php echo e(app()->getLocale()); ?>",
  "breadcrumb": {
    "@type": "BreadcrumbList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "<?php echo e(url('/')); ?>"
      },
      {
        "@type": "ListItem",
        "position": 2,
        "name": "Support",
        "item": "<?php echo e(url()->current()); ?>"
      }
    ]
  },
  "publisher": {
    "@type": "Organization",
    "name": "Kyoritsu Bangladesh",
    "logo": {
      "@type": "ImageObject",
      "url": "<?php echo e(asset('frontend/images/global/en/logo-black.png')); ?>"
    }
  },
  "mainEntity": [
    {
      "@type": "FAQPage",
      "name": "Frequently Asked Questions",
      "url": "<?php echo e(route('support.faq')); ?>"
    },
    {
      "@type": "Blog",
      "name": "Blogs",
      "url": "<?php echo e(route('blogs')); ?>"
    }
  ]
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/support.blade.php ENDPATH**/ ?>