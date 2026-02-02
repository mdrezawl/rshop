<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class FixProductCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fix-product-categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $products = \App\Models\Product::all();
        $count = 0;
        foreach ($products as $product) {
            // Check if product has a category ID string but no pivot relation
            if ($product->category && $product->categories()->count() == 0) {
                // Try to find category by ID
                $cat = null;
                if (is_numeric($product->category)) {
                    $cat = \App\Models\Category::find($product->category);
                }

                // If not found by ID, try by Name
                if (!$cat) {
                    $cat = \App\Models\Category::where('name', $product->category)->first();
                }

                if ($cat) {
                    $product->categories()->attach($cat->id);
                    $this->info("Fixed product {$product->id}: Attached Category {$cat->name} (ID: {$cat->id})");
                    $count++;
                }
            }
        }
        $this->info("Finished fixing categories. Total fixed: $count");
    }
}
