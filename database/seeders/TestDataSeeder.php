<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Industry;
use App\Models\Solution;
use App\Models\Faq;
use App\Models\Category;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        Product::truncate();
        Industry::truncate();
        Solution::truncate();
        Faq::where('module', '!=', 'Home')->delete();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        echo "Existing data cleared.\n";

        // Get categories for each module
        $productMainCategories = Category::where('module', 'Product')
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->get();

        $industryMainCategories = Category::where('module', 'Industry')
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->get();

        $solutionMainCategories = Category::where('module', 'Solution')
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->get();

        // Seed Products
        foreach ($productMainCategories as $mainCat) {
            $subCategories = Category::where('parent_id', $mainCat->id)
                ->where('type', 'Sub')
                ->where('status', 'Active')
                ->get();

            foreach ($subCategories as $subCat) {
                for ($i = 1; $i <= 5; $i++) {
                    Product::create([
                        'name' => $mainCat->name . ' - ' . $subCat->name . ' Product ' . $i,
                        'slug' => \Illuminate\Support\Str::slug($mainCat->name . ' ' . $subCat->name . ' product ' . $i) . '-' . uniqid(),
                        'category_id' => $mainCat->id,
                        'sub_category_id' => $subCat->id,
                        'normal_category_id' => null,
                        'thumbnail' => 'uploads/product/default.svg',
                        'short_description' => 'This is a test product for ' . $subCat->name,
                        'meta_title' => $mainCat->name . ' - ' . $subCat->name . ' Product ' . $i,
                        'meta_description' => 'Test product description for ' . $subCat->name,
                        'meta_key' => 'test, product, ' . strtolower($subCat->name),
                        'tagline' => 'Quality Product',
                        'status' => 'Active',
                        'sorting' => $i,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
        echo "Products seeded: " . Product::count() . "\n";

        // Seed Industries
        foreach ($industryMainCategories as $mainCat) {
            $subCategories = Category::where('parent_id', $mainCat->id)
                ->where('type', 'Sub')
                ->where('status', 'Active')
                ->get();

            foreach ($subCategories as $subCat) {
                for ($i = 1; $i <= 5; $i++) {
                    Industry::create([
                        'title' => $mainCat->name . ' - ' . $subCat->name . ' Industry ' . $i,
                        'slug' => \Illuminate\Support\Str::slug($mainCat->name . ' ' . $subCat->name . ' industry ' . $i) . '-' . uniqid(),
                        'category_id' => $mainCat->id,
                        'sub_category_id' => $subCat->id,
                        'child_category_id' => null,
                        'image' => 'uploads/industry/default.svg',
                        'description' => '<p>This is a test industry item for ' . $subCat->name . '</p>',
                        'status' => 'Active',
                        'sorting' => $i,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
        echo "Industries seeded: " . Industry::count() . "\n";

        // Seed Solutions
        foreach ($solutionMainCategories as $mainCat) {
            $subCategories = Category::where('parent_id', $mainCat->id)
                ->where('type', 'Sub')
                ->where('status', 'Active')
                ->get();

            foreach ($subCategories as $subCat) {
                for ($i = 1; $i <= 5; $i++) {
                    Solution::create([
                        'title' => $mainCat->name . ' - ' . $subCat->name . ' Solution ' . $i,
                        'slug' => \Illuminate\Support\Str::slug($mainCat->name . ' ' . $subCat->name . ' solution ' . $i) . '-' . uniqid(),
                        'category_id' => $mainCat->id,
                        'sub_category_id' => $subCat->id,
                        'child_category_id' => null,
                        'image' => 'uploads/solution/default.svg',
                        'description' => '<p>This is a test solution item for ' . $subCat->name . '</p>',
                        'status' => 'Active',
                        'sorting' => $i,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
        echo "Solutions seeded: " . Solution::count() . "\n";

        // Seed FAQs for Products
        foreach ($productMainCategories as $mainCat) {
            $subCategories = Category::where('parent_id', $mainCat->id)
                ->where('type', 'Sub')
                ->where('status', 'Active')
                ->get();

            foreach ($subCategories as $subCat) {
                for ($i = 1; $i <= 5; $i++) {
                    Faq::create([
                        'module' => 'Product',
                        'category_id' => $mainCat->id,
                        'sub_category_id' => $subCat->id,
                        'question' => 'What is ' . $subCat->name . ' Product FAQ ' . $i . '?',
                        'answer' => '<p>This is the answer for ' . $subCat->name . ' product FAQ ' . $i . '. It provides detailed information about the product.</p>',
                        'slug' => \Illuminate\Support\Str::slug('what is ' . $subCat->name . ' product faq ' . $i) . '-' . uniqid(),
                        'meta_title' => $subCat->name . ' Product FAQ ' . $i,
                        'meta_keywords' => 'faq, product, ' . strtolower($subCat->name),
                        'meta_description' => 'FAQ about ' . $subCat->name . ' products',
                        'status' => 'Active',
                        'sorting' => $i,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Seed FAQs for Industries
        foreach ($industryMainCategories as $mainCat) {
            $subCategories = Category::where('parent_id', $mainCat->id)
                ->where('type', 'Sub')
                ->where('status', 'Active')
                ->get();

            foreach ($subCategories as $subCat) {
                for ($i = 1; $i <= 5; $i++) {
                    Faq::create([
                        'module' => 'Industry',
                        'category_id' => $mainCat->id,
                        'sub_category_id' => $subCat->id,
                        'question' => 'What is ' . $subCat->name . ' Industry FAQ ' . $i . '?',
                        'answer' => '<p>This is the answer for ' . $subCat->name . ' industry FAQ ' . $i . '. It provides detailed information about the industry.</p>',
                        'slug' => \Illuminate\Support\Str::slug('what is ' . $subCat->name . ' industry faq ' . $i) . '-' . uniqid(),
                        'meta_title' => $subCat->name . ' Industry FAQ ' . $i,
                        'meta_keywords' => 'faq, industry, ' . strtolower($subCat->name),
                        'meta_description' => 'FAQ about ' . $subCat->name . ' industries',
                        'status' => 'Active',
                        'sorting' => $i,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Seed FAQs for Solutions
        foreach ($solutionMainCategories as $mainCat) {
            $subCategories = Category::where('parent_id', $mainCat->id)
                ->where('type', 'Sub')
                ->where('status', 'Active')
                ->get();

            foreach ($subCategories as $subCat) {
                for ($i = 1; $i <= 5; $i++) {
                    Faq::create([
                        'module' => 'Solution',
                        'category_id' => $mainCat->id,
                        'sub_category_id' => $subCat->id,
                        'question' => 'What is ' . $subCat->name . ' Solution FAQ ' . $i . '?',
                        'answer' => '<p>This is the answer for ' . $subCat->name . ' solution FAQ ' . $i . '. It provides detailed information about the solution.</p>',
                        'slug' => \Illuminate\Support\Str::slug('what is ' . $subCat->name . ' solution faq ' . $i) . '-' . uniqid(),
                        'meta_title' => $subCat->name . ' Solution FAQ ' . $i,
                        'meta_keywords' => 'faq, solution, ' . strtolower($subCat->name),
                        'meta_description' => 'FAQ about ' . $subCat->name . ' solutions',
                        'status' => 'Active',
                        'sorting' => $i,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        echo "FAQs seeded: " . Faq::where('module', '!=', 'Home')->count() . "\n";
        echo "\nTest data seeding completed successfully!\n";
    }
}
