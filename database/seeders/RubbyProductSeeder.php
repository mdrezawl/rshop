<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductFile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RubbyProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure Categories Exist
        $softcopyCat = Category::firstOrCreate(['name' => 'Softcopy (PDF)'], ['slug' => 'softcopy-pdf']);
        $hardcopyCat = Category::firstOrCreate(['name' => 'Hardcopy'], ['slug' => 'hardcopy']);
        $ebookCat = Category::firstOrCreate(['name' => 'E-Book'], ['slug' => 'e-book']);
        $audioCat = Category::firstOrCreate(['name' => 'Audio Version'], ['slug' => 'audio-version']);

        // 2. Create Softcopy Product (Digital)
        Product::where('slug', 'the-psychology-of-money-pdf')->delete();
        $softcopy = Product::create([
            'name' => 'The Psychology of Money – PDF (Softcopy)',
            'slug' => 'the-psychology-of-money-pdf',
            'short_description' => 'Timeless lessons on wealth, greed, and happiness.',
            'description' => 'Doing well with money isn’t necessarily about what you know. It’s about how you behave. And behavior is hard to teach, even to really smart people.',
            'price' => 15.00,
            'image' => 'https://m.media-amazon.com/images/I/71TR7C7f5UL._AC_UF1000,1000_QL80_.jpg',
            'product_type' => 'book',
            'is_digital' => true,
            'is_admin_product' => true,
            'stock' => 999,
            'category' => 'Softcopy (PDF)',
            'author' => 'Morgan Housel',
            'publisher' => 'Harriman House',
            'publication_date' => '2020-09-08',
            'language' => 'English',
            
            'preview_pdf' => 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
            'preview_audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
        ]);
        $softcopy->categories()->sync([$softcopyCat->id]);

        // Add sample file
        ProductFile::where('product_id', $softcopy->id)->delete();
        ProductFile::create([
            'product_id' => $softcopy->id,
            'file_path' => 'https://res.cloudinary.com/example/image/upload/sample.pdf',
            'file_name' => 'The_Psychology_of_Money.pdf',
            'file_type' => 'download',
        ]);

        // 3. Create Hardcopy Product (Internal)
        Product::where('slug', 'the-psychology-of-money-hardcover')->delete();
        $hardcopy = Product::create([
            'name' => 'The Psychology of Money – Hardcover',
            'slug' => 'the-psychology-of-money-hardcover',
            'short_description' => 'Premium physical edition delivered to your doorstep.',
            'description' => 'The physical hardcover edition of Morgan Housel\'s masterpiece. High-quality print with durable binding.',
            'price' => 29.99,
            'image' => 'https://m.media-amazon.com/images/I/71TR7C7f5UL._AC_UF1000,1000_QL80_.jpg',
            'product_type' => 'book',
            'is_external' => false,
            'is_admin_product' => true,
            'stock' => 100,
            'category' => 'Hardcopy',
            'author' => 'Morgan Housel',
            'publisher' => 'Harriman House',
            'publication_date' => '2020-09-08',
            'language' => 'English',
            
        ]);
        $hardcopy->categories()->sync([$hardcopyCat->id]);

        // 4. Create E-Book Product (Internal)
        Product::where('slug', 'the-psychology-of-money-kindle')->delete();
        $kindle = Product::create([
            'name' => 'The Psychology of Money – E-Book Edition',
            'slug' => 'the-psychology-of-money-kindle',
            'short_description' => 'Digital edition for your phone, tablet, or e-reader.',
            'description' => 'Compatible with all devices. Enjoy the best reading experience anywhere.',
            'price' => 9.99,
            'image' => 'https://m.media-amazon.com/images/I/71TR7C7f5UL._AC_UF1000,1000_QL80_.jpg',
            'product_type' => 'book',
            'is_digital' => true,
            'is_admin_product' => true,
            'stock' => 999,
            'category' => 'E-Book',
            'author' => 'Morgan Housel',
            'publisher' => 'Harriman House',
            'publication_date' => '2020-09-08',
            'language' => 'English',
            
        ]);
        $kindle->categories()->sync([$ebookCat->id]);

        // 5. Create Audio Version (Internal)
        Product::where('slug', 'the-psychology-of-money-audible')->delete();
        $audible = Product::create([
            'name' => 'The Psychology of Money – Audio Version',
            'slug' => 'the-psychology-of-money-audible',
            'short_description' => 'Listen anytime, anywhere. Instant access.',
            'description' => 'Narrated by Chris Hill. Experience the story through sound. Instant download after purchase.',
            'price' => 19.95,
            'image' => 'https://m.media-amazon.com/images/I/71TR7C7f5UL._AC_UF1000,1000_QL80_.jpg',
            'product_type' => 'book',
            'is_digital' => true,
            'is_admin_product' => true,
            'stock' => 999,
            'category' => 'Audio Version',
            'author' => 'Morgan Housel',
            'narrator' => 'Chris Hill',
            'listening_length' => '5h 48m',
            'publication_date' => '2020-09-08',
            'language' => 'English',
            'book_format' => 'Unabridged',
            
            'preview_audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
        ]);
        $audible->categories()->sync([$audioCat->id]);

        // Sync all book attributes for specifications tab
        foreach (Product::where('product_type', 'book')->get() as $p) {
            $bookAttrs = [
                'Author' => $p->author,
                'Narrator' => $p->narrator,
                'Publisher' => $p->publisher,
                'Publication Date' => $p->publication_date ? \Carbon\Carbon::parse($p->publication_date)->format('M d, Y') : null,
                'Language' => $p->language,
                'Listening Length' => $p->listening_length,
                'Format' => $p->book_format,
            ];

            foreach ($bookAttrs as $name => $value) {
                if (!empty($value)) {
                    \App\Models\ProductAttribute::updateOrCreate(
                        ['product_id' => $p->id, 'attr_name' => $name],
                        ['attr_value' => $value]
                    );
                }
            }
        }
    }
}
