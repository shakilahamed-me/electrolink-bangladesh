<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Faq;
use Illuminate\Support\Str;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $modules = ['Product', 'Industry', 'Solution'];

        foreach ($modules as $module) {
            $this->command->info("Seeding FAQs for Module: $module");

            // 1. Seed Module Level FAQs (category_id = null)
            $this->createFaqs(3, $module, null);

            // Fetch Main Categories
            $mainCategories = Category::where('module', $module)
                ->where('type', 'Main')
                ->get();

            foreach ($mainCategories as $mainCat) {
                // 2. Seed Main Category FAQs
                $this->createFaqs(3, $module, $mainCat->id, $mainCat->name);

                // Fetch Sub Categories
                $subCategories = Category::where('type', 'Sub')
                    ->where('parent_id', $mainCat->id)
                    ->get();

                foreach ($subCategories as $subCat) {
                    // 3. Seed Sub Category FAQs
                    $this->createFaqs(3, $module, $subCat->id, $subCat->name);

                     // Fetch Child Categories
                    $childCategories = Category::where('type', 'Child')
                        ->where('parent_id', $subCat->id)
                        ->get();

                    foreach ($childCategories as $childCat) {
                         // 4. Seed Child Category FAQs
                         $this->createFaqs(3, $module, $childCat->id, $childCat->name);
                    }
                }
            }
        }
    }

    private function createFaqs($count, $module, $categoryId, $categoryName = null)
    {
        $context = $categoryName ? "Category: $categoryName" : "Module: $module";

        for ($i = 1; $i <= $count; $i++) {
            // Check if FAQ already exists to avoid duplication if run multiple times (optional, but good)
           // simplify: just create
            Faq::create([
                'module' => $module,
                'category_id' => $categoryId,
                'sub_category_id' => null, // We normalized this to null in controller, doing same here
                'question' => "Sample Question $i for $context?",
                'answer' => "<p>This is a sample answer for question $i related to $context. It verifies the FAQ display logic.</p>",
                'slug' => Str::slug("sample-question-$i-for-$context-" . rand(1000, 9999)), // Unique slug
                'status' => 'Active',
                'sorting' => $i
            ]);
        }
    }
}
