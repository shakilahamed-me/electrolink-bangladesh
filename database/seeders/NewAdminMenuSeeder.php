<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class NewAdminMenuSeeder extends Seeder
{
    public function run()
    {
        // Remove unused sidebar modules and redundant "Add ..." child links
        $unusedRoutes = [
            'admin.homeAbout.index',
            'admin.footerMenu.index',
            'admin.feature.index',
            'admin.feedback.index',
            'admin.newsevent.index',
            'admin.industry.category.sub.index',
            'admin.industry.category.child.index',
            'admin.solution.category.sub.index',
            'admin.solution.category.child.index',
            'admin.category.child.index',
            'admin.homeFaq.create',
            'admin.blog.create',
            'admin.service.create',
            'admin.faq.create',
        ];
        Module::whereIn('route', $unusedRoutes)->delete();

        // Remove redundant single-item child wrappers if they exist
        Module::whereIn('route', [
            'admin.homeFaq.index',
            'admin.blog.index',
            'admin.service.index',
            'admin.faq.index',
        ])->whereNotNull('parent_id')->delete();

        // Remove old parent group headers that are now direct 1-click links
        Module::whereNull('parent_id')->whereNull('route')->whereIn('name', [
            'Home Faq',
            'Resources',
            'Service',
            'Faq',
        ])->delete();

        // Home Page Modules
        $homeTop = [
            ['name' => 'Hero Sliders', 'icon' => 'sliders', 'route' => 'admin.slider.index', 'sorting' => 1],
            ['name' => 'Why Choose Us', 'icon' => 'star', 'route' => 'admin.why-it-matter.index', 'sorting' => 2],
            ['name' => 'Partners', 'icon' => 'users', 'route' => 'admin.partner.index', 'sorting' => 3],
            ['name' => 'Home FAQs', 'icon' => 'help-circle', 'route' => 'admin.homeFaq.index', 'sorting' => 4],
        ];
        foreach ($homeTop as $item) {
            Module::updateOrCreate(['route' => $item['route']], array_merge($item, ['parent_id' => null, 'status' => 'Active']));
        }

        // About & Business Pages
        Module::updateOrCreate(['route' => 'admin.aboutUs.index'], ['name' => 'About Us Page', 'icon' => 'info', 'parent_id' => null, 'sorting' => 5, 'status' => 'Active']);
        Module::updateOrCreate(['route' => 'admin.ourBusiness.index'], ['name' => 'Our Business Page', 'icon' => 'briefcase', 'parent_id' => null, 'sorting' => 6, 'status' => 'Active']);

        // Products Page
        $productParent = Module::updateOrCreate(
            ['name' => 'Products', 'parent_id' => null],
            ['route' => null, 'status' => 'Active', 'icon' => 'box', 'sorting' => 7]
        );
        Module::updateOrCreate(['route' => 'admin.product.index'], ['name' => 'Product List', 'status' => 'Active', 'parent_id' => $productParent->id, 'icon' => 'circle', 'sorting' => 1]);
        Module::updateOrCreate(['route' => 'admin.category.main.index'], ['name' => 'Main Category', 'status' => 'Active', 'parent_id' => $productParent->id, 'icon' => 'circle', 'sorting' => 2]);
        Module::updateOrCreate(['route' => 'admin.category.sub.index'], ['name' => 'Sub Category', 'status' => 'Active', 'parent_id' => $productParent->id, 'icon' => 'circle', 'sorting' => 3]);

        Module::updateOrCreate(['route' => 'admin.brand.index'], ['name' => 'Brands', 'icon' => 'award', 'parent_id' => null, 'sorting' => 8, 'status' => 'Active']);

        // Industries & Solutions Pages
        $industryParent = Module::updateOrCreate(
            ['name' => 'Industries', 'parent_id' => null],
            ['route' => null, 'status' => 'Active', 'icon' => 'layers', 'sorting' => 9]
        );
        Module::updateOrCreate(['route' => 'admin.industries.index'], ['name' => 'Industry List', 'status' => 'Active', 'parent_id' => $industryParent->id, 'icon' => 'circle', 'sorting' => 1]);
        Module::updateOrCreate(['route' => 'admin.industry.category.main.index'], ['name' => 'Main Category', 'status' => 'Active', 'parent_id' => $industryParent->id, 'icon' => 'circle', 'sorting' => 2]);

        $solutionParent = Module::updateOrCreate(
            ['name' => 'Solutions', 'parent_id' => null],
            ['route' => null, 'status' => 'Active', 'icon' => 'check-square', 'sorting' => 10]
        );
        Module::updateOrCreate(['route' => 'admin.solutions.index'], ['name' => 'Solution List', 'status' => 'Active', 'parent_id' => $solutionParent->id, 'icon' => 'circle', 'sorting' => 1]);
        Module::updateOrCreate(['route' => 'admin.solution.category.main.index'], ['name' => 'Main Category', 'status' => 'Active', 'parent_id' => $solutionParent->id, 'icon' => 'circle', 'sorting' => 2]);

        // Resources & Services Pages (direct 1-click links)
        Module::updateOrCreate(['route' => 'admin.blog.index'], ['name' => 'Resources / Activities', 'icon' => 'book-open', 'parent_id' => null, 'sorting' => 11, 'status' => 'Active']);
        Module::updateOrCreate(['route' => 'admin.service.index'], ['name' => 'Services', 'icon' => 'server', 'parent_id' => null, 'sorting' => 12, 'status' => 'Active']);
        Module::updateOrCreate(['route' => 'admin.faq.index'], ['name' => 'Page FAQs', 'icon' => 'help-circle', 'parent_id' => null, 'sorting' => 13, 'status' => 'Active']);

        // Other Pages & Settings
        $bottomLevel = [
            ['name' => 'Page Banners', 'icon' => 'image', 'route' => 'admin.banner.index', 'sorting' => 14],
            ['name' => 'Legal Pages', 'icon' => 'file', 'route' => 'admin.legal_pages.index', 'sorting' => 15],
            ['name' => 'Contact Inquiries', 'icon' => 'mail', 'route' => 'admin.contactUs.index', 'sorting' => 16],
            ['name' => 'Site Info', 'icon' => 'settings', 'route' => 'admin.siteInfo.index', 'sorting' => 17],
            ['name' => 'Admins', 'icon' => 'user-check', 'route' => 'admin.admin.index', 'sorting' => 18],
            ['name' => 'Roles', 'icon' => 'shield', 'route' => 'admin.role.index', 'sorting' => 19],
        ];
        foreach ($bottomLevel as $item) {
            Module::updateOrCreate(['route' => $item['route']], array_merge($item, ['parent_id' => null, 'status' => 'Active']));
        }
    }
}
