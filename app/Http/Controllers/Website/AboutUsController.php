<?php

namespace App\Http\Controllers\Website;

use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\JsonResponse;
use App\Repositories\BannerRepository;
use App\Repositories\AboutUsRepository;
use Illuminate\Routing\Controller as BaseController;

class AboutUsController extends BaseController
{
    use SystemTrait;
   protected    $repository;
   protected    $bannerRepository;
    public function __construct(AboutUsRepository $repository, BannerRepository $bannerRepository)
    {
        $this->repository = $repository;
        $this->bannerRepository = $bannerRepository;
    }

    public function aboutUs():View
    {
        $banner = $this->bannerRepository->findByTarget('about-us');
        
        $whoWeAre = $this->repository->findByType('Who We Are');
        $mission = $this->repository->findByType('Mission');
        $vision = $this->repository->findByType('Vision');
        $values = $this->repository->findByType('Values');
        
        return view('website.pages.about_us', compact('whoWeAre', 'mission', 'vision', 'values', 'banner'));
    }
}
