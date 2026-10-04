<?php

namespace Database\Factories;

use App\Models\SiteInfo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SiteInfo>
 */
class SiteInfoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = SiteInfo::class;

    public function definition()
    {
        return [
            'name' => 'uniqueprime.com.bd',
            'address' => 'Islam plaza (6th Floor), Plot-7, Main Road-3, Section-7, Pallabi, Mirpur',
            'phone' => '+8801965656380',
            'email' => 'sales@uniqueprime.com.bd',
            'logo' => 'frontend/images/logo-1.png',
            'facebook_url' => 'https://www.facebook.com',
            'twitter_url' => 'https://twitter.com',
            'linkedin_url' => 'https://bd.linkedin.com',
            'instagram_url' => 'https://www.instagram.com',
            'favicon' => 'frontend/images/logo-1.png',

        ];
    }
}
