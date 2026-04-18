<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User (if doesn't exist)
        User::firstOrCreate(
            ['email' => 'admin@voie.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create Test Customer (if doesn't exist)
        User::firstOrCreate(
            ['email' => 'customer@voie.com'],
            [
                'name' => 'Test Customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        // Create Areas (if don't exist)
        $toiletArea = Area::firstOrCreate(
            ['slug' => 'toilet-area'],
            [
                'name' => 'Toilet Area',
                'description' => 'Complete range of toilet fittings and accessories',
                'banner_image' => 'images/toilet_area_banner_1767675402356.png',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $kitchenArea = Area::firstOrCreate(
            ['slug' => 'kitchen-area'],
            [
                'name' => 'Kitchen Area',
                'description' => 'Premium kitchen sinks and faucets',
                'banner_image' => 'images/kitchen_area_banner_1767675417298.png',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        $showerArea = Area::firstOrCreate(
            ['slug' => 'shower-area'],
            [
                'name' => 'Shower Area',
                'description' => 'Modern shower panels and accessories',
                'banner_image' => 'images/shower_area_banner_1767675432916.png',
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        $groomingArea = Area::firstOrCreate(
            ['slug' => 'grooming-area'],
            [
                'name' => 'Grooming Area',
                'description' => 'Wash basins and grooming accessories',
                'banner_image' => 'images/grooming_area_banner_1767675449121.png',
                'is_active' => true,
                'sort_order' => 4,
            ]
        );

        // Create Categories
        $categories = [
            ['name' => 'Western Toilets', 'slug' => 'western-toilets', 'area_id' => $toiletArea->id],
            ['name' => 'Toilet Accessories', 'slug' => 'toilet-accessories', 'area_id' => $toiletArea->id],
            ['name' => 'Health Faucets', 'slug' => 'health-faucets', 'area_id' => $toiletArea->id],
            ['name' => 'Kitchen Sinks', 'slug' => 'kitchen-sinks', 'area_id' => $kitchenArea->id],
            ['name' => 'Kitchen Faucets', 'slug' => 'kitchen-faucets', 'area_id' => $kitchenArea->id],
            ['name' => 'Shower Panels', 'slug' => 'shower-panels', 'area_id' => $showerArea->id],
            ['name' => 'Wash Basins', 'slug' => 'wash-basins', 'area_id' => $groomingArea->id],
            ['name' => 'Bathroom Faucets', 'slug' => 'bathroom-faucets', 'area_id' => $groomingArea->id],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'description' => 'Premium '.strtolower($cat['name']),
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );
        }

        // Sample Products
        $products = [
            [
                'name' => 'Athos One Piece Western Commode',
                'area_id' => $toiletArea->id,
                'category_id' => Category::where('slug', 'western-toilets')->first()->id,
                'price' => 11159.00,
                'compare_at_price' => 17167.00,
                'description' => 'Premium one-piece western commode with built-in jet spray. Features soft-close seat, water-saving flush, and modern design.',
                'short_description' => 'One-piece western commode with built-in jet spray',
                'material' => 'Ceramic',
                'color' => 'White',
                'shape' => 'Round',
                'installation_type' => 'Floor Mount',
                'is_best_seller' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Nano Smart Kitchen Sink',
                'area_id' => $kitchenArea->id,
                'category_id' => Category::where('slug', 'kitchen-sinks')->first()->id,
                'price' => 24845.00,
                'compare_at_price' => 33128.00,
                'description' => 'Smart kitchen sink with advanced features. Dimensions: 30 x 18 x 9 inches. Made from premium stainless steel.',
                'short_description' => 'Smart kitchen sink (30 x 18 x 9 Inches)',
                'material' => '304-Grade Stainless Steel',
                'color' => 'Black, Silver',
                'size' => '30 x 18 x 9 Inches',
                'is_best_seller' => true,
            ],
            [
                'name' => 'Piano Smart Kitchen Sink',
                'area_id' => $kitchenArea->id,
                'category_id' => Category::where('slug', 'kitchen-sinks')->first()->id,
                'price' => 33837.00,
                'compare_at_price' => 45115.00,
                'description' => 'Premium smart kitchen sink with elegant design. Perfect for modern kitchens.',
                'short_description' => 'Smart kitchen sink (30 x 18 x 9 Inches)',
                'material' => '304-Grade Stainless Steel',
                'color' => 'Black, Silver',
                'size' => '30 x 18 x 9 Inches',
                'is_best_seller' => true,
            ],
            [
                'name' => 'Kelvin Chrome Health Faucet',
                'area_id' => $toiletArea->id,
                'category_id' => Category::where('slug', 'health-faucets')->first()->id,
                'price' => 829.00,
                'compare_at_price' => 1275.00,
                'description' => 'Kelvin Chrome Health Faucet with 1 Meter 304-Grade SS Hose & Hook

PRODUCT DESCRIPTION

MATERIAL & FINISH:

* Health Faucet Gun: Made from sturdy ABS material with a 3-layer chrome plating for durability, lightweight use, and a glossy, rust-resistant finish.
* ABS Holder: Built with robust ABS material to provide secure support and reliable use.
* 304-Grade Stainless Steel Hose: A 1-meter hose (Stretchable up to 1.2 meters) made from high-grade stainless steel, offering unmatched strength, flexibility, and ease of use with the hand shower.

RUST & CORROSION-RESISTANT: Crafted to resist corrosion and oxidation, ensuring long-term durability and performance.

ADJUSTABLE FLOW: Smooth trigger allows customizable water flow, stopping instantly when released.

VERSATILE USE: Ideal for toilet hygiene, pet washing, baby baths, car cleaning, and even as a garden hose.

EASY INSTALLATION: Simple setup with all necessary accessories included for a smooth, hassle-free experience.

ANTI-CLOG NOZZLES: Features evenly distributed, clog-resistant holes for a smooth and concentrated water flow.

LEAK AND PRESSURE-RESISTANT: The brass valve in the health faucet gun and EPDM tubing delivers exceptional flexibility and durability, ideal for high-rise buildings and pressure pump systems, with reliable leak resistance.

MAINTENANCE: For optimal performance, avoid harsh chemicals and maintain regularly to prolong rust resistance.

COUNTRY OF ORIGIN: Manufactured, packaged, and marketed by Voie Solutions Pvt. Ltd., this product is proudly made in India.',
                'short_description' => 'Chrome health faucet with flexible hose',
                'material' => 'Brass',
                'color' => 'Silver, Chrome, Gold',
                'features' => '• Rust & Corrosion Resistant
• Adjustable Water Flow
• Versatile Use
• Easy Installation
• Anti-Clog Nozzles
• Leak and Pressure Resistant',
                'specifications' => 'Material: ABS with 3-layer Chrome Plating
Hose: 304-Grade Stainless Steel (1 meter, stretchable to 1.2 meters)
Holder: ABS Material
Valve: Brass
Tubing: EPDM',
                'package_contents' => '• 1 Health Faucet Gun
• 1m 304-Grade Stainless Steel Flexible Hose Pipe
• ABS Holder
• 2 Screws
• 2 PVC Dowels',
                'faqs' => '<div class="mb-6">
                    <h4 class="font-semibold text-gray-900 mb-2">Q. What is a health faucet?</h4>
                    <p class="text-gray-700 mb-4">A. A health faucet is a device used for personal hygiene after using the toilet. It sprays water for a thorough and convenient cleaning experience.</p>
                </div>
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-900 mb-2">Q. Are the health faucet and bidet spray the same?</h4>
                    <p class="text-gray-700 mb-4">A. While their designs and installation may vary slightly, both health faucets and bidet sprays serve the same purpose of enhancing personal hygiene through water-based cleaning.</p>
                </div>
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-900 mb-2">Q. What is the length of the health faucet hose?</h4>
                    <p class="text-gray-700 mb-4">A. This product features a 1-meter hose that can stretch up to 1.2 meters, offering optimal flexibility and convenience.</p>
                </div>
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-900 mb-2">Q. Are Voie health faucets easy to install?</h4>
                    <p class="text-gray-700 mb-4">A. Absolutely. Voie health faucets are designed for quick and hassle-free installation and come with all the necessary accessories for a seamless setup.</p>
                </div>
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-900 mb-2">Q. Are Voie health faucets suitable for high-pressure systems or high-rise buildings?</h4>
                    <p class="text-gray-700 mb-4">A. Yes, Voie health faucets feature reinforced EPDM hoses that can handle high water pressure, making them perfect for high-rise buildings and pressure pump systems.</p>
                </div>
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-900 mb-2">Q. What materials are Voie health faucets made from?</h4>
                    <p class="text-gray-700 mb-4">A. Voie health faucets are crafted from high-quality materials like premium brass and ABS plastic, with hoses made of 304-grade stainless steel and reinforced EPDM, ensuring durability, leak resistance, and long-lasting performance.</p>
                </div>
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-900 mb-2">Q. What are the benefits of using a health faucet?</h4>
                    <p class="text-gray-700 mb-4">A. They ensure better hygiene, reduce toilet paper usage, promote eco-friendliness, and are gentle on sensitive skin, making them suitable for all ages.</p>
                </div>',
                'warranty_info' => 'Warranty:
• Health Faucet Gun: 1 year
• Allied Items: 1 year',
                'warranty_period' => '1 Year',
                'return_policy' => 'Return & Exchange: Up to 30 days',
                'country_of_origin' => 'Made in India',
                'is_new_arrival' => true,
            ],
            [
                'name' => 'Risa Wall Hung Western Commode',
                'area_id' => $toiletArea->id,
                'category_id' => Category::where('slug', 'western-toilets')->first()->id,
                'price' => 8866.00,
                'compare_at_price' => 13638.00,
                'description' => 'Modern wall-hung western commode. Space-saving design with easy cleaning.',
                'short_description' => 'Wall-hung western commode',
                'material' => 'Ceramic',
                'color' => 'White',
                'installation_type' => 'Wall Mount',
            ],
        ];

        foreach ($products as $productData) {
            $slug = Str::slug($productData['name']);
            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'short_description' => $productData['short_description'] ?? null,
                    'area_id' => $productData['area_id'],
                    'category_id' => $productData['category_id'],
                    'price' => $productData['price'],
                    'compare_at_price' => $productData['compare_at_price'] ?? null,
                    'sku' => 'VOIE-'.strtoupper(Str::random(8)),
                    'stock_quantity' => rand(10, 100),
                    'material' => $productData['material'] ?? null,
                    'color' => $productData['color'] ?? null,
                    'shape' => $productData['shape'] ?? null,
                    'size' => $productData['size'] ?? null,
                    'installation_type' => $productData['installation_type'] ?? null,
                    'features' => $productData['features'] ?? null,
                    'specifications' => $productData['specifications'] ?? null,
                    'package_contents' => $productData['package_contents'] ?? null,
                    'faqs' => $productData['faqs'] ?? null,
                    'warranty_info' => $productData['warranty_info'] ?? null,
                    'warranty_period' => $productData['warranty_period'] ?? null,
                    'return_policy' => $productData['return_policy'] ?? null,
                    'country_of_origin' => $productData['country_of_origin'] ?? null,
                    'rating' => round(rand(40, 50) / 10, 1),
                    'review_count' => rand(10, 150),
                    'is_featured' => $productData['is_featured'] ?? false,
                    'is_new_arrival' => $productData['is_new_arrival'] ?? false,
                    'is_best_seller' => $productData['is_best_seller'] ?? false,
                    'is_active' => true,
                ]
            );

            // Update existing products with new fields if they were created before
            if (! $product->wasRecentlyCreated) {
                $updateData = [];
                if (isset($productData['features']) && ! $product->features) {
                    $updateData['features'] = $productData['features'];
                }
                if (isset($productData['specifications']) && ! $product->specifications) {
                    $updateData['specifications'] = $productData['specifications'];
                }
                if (isset($productData['package_contents']) && ! $product->package_contents) {
                    $updateData['package_contents'] = $productData['package_contents'];
                }
                if (isset($productData['faqs']) && ! $product->faqs) {
                    $updateData['faqs'] = $productData['faqs'];
                }
                if (isset($productData['warranty_info']) && ! $product->warranty_info) {
                    $updateData['warranty_info'] = $productData['warranty_info'];
                }
                if (isset($productData['warranty_period']) && ! $product->warranty_period) {
                    $updateData['warranty_period'] = $productData['warranty_period'];
                }
                if (isset($productData['return_policy']) && ! $product->return_policy) {
                    $updateData['return_policy'] = $productData['return_policy'];
                }
                if (isset($productData['country_of_origin']) && ! $product->country_of_origin) {
                    $updateData['country_of_origin'] = $productData['country_of_origin'];
                }
                if (! empty($updateData)) {
                    $product->update($updateData);
                }
            }
        }

        // Create Demo Blog Articles
        $adminUser = User::where('email', 'admin@voie.com')->first();
        if ($adminUser) {
            Blog::firstOrCreate(
                ['slug' => 'ultimate-guide-to-choosing-kitchen-faucets'],
                [
                    'title' => 'Ultimate Guide to Choosing the Perfect Kitchen Faucet',
                    'slug' => 'ultimate-guide-to-choosing-kitchen-faucets',
                    'excerpt' => 'Discover everything you need to know about selecting the ideal kitchen faucet for your home. From style to functionality, we cover all the essential factors.',
                    'content' => '<h2>Introduction</h2><p>Choosing the right kitchen faucet is crucial for both functionality and aesthetics. With so many options available, it can be overwhelming to make the right choice. This comprehensive guide will help you navigate through the various types, features, and considerations.</p><h2>Types of Kitchen Faucets</h2><h3>1. Single-Handle Faucets</h3><p>Single-handle faucets are popular for their ease of use and modern appearance. They control both water temperature and flow with one lever, making them ideal for busy kitchens.</p><h3>2. Double-Handle Faucets</h3><p>Traditional double-handle faucets offer separate controls for hot and cold water. They provide precise temperature control and are perfect for those who prefer a classic look.</p><h3>3. Pull-Down Faucets</h3><p>Pull-down faucets feature a spray head that extends from the spout, making it easy to reach all areas of your sink. They are excellent for large sinks and heavy-duty cleaning tasks.</p><h2>Key Features to Consider</h2><h3>Finish Options</h3><p>Choose from various finishes including chrome, brushed nickel, matte black, and gold. Each finish offers different aesthetic appeal and maintenance requirements.</p><h3>Spray Functions</h3><p>Modern faucets come with multiple spray functions such as stream, spray, and pause. These features enhance functionality and make kitchen tasks more efficient.</p><h2>Maintenance Tips</h2><p>Regular cleaning with mild soap and water will keep your faucet looking new. Avoid harsh chemicals that can damage the finish. For hard water areas, consider a faucet with built-in filtration.</p><h2>Conclusion</h2><p>Selecting the perfect kitchen faucet involves balancing style, functionality, and budget. By considering your specific needs and preferences, you can find a faucet that enhances both the beauty and efficiency of your kitchen.</p>',
                    'author_id' => $adminUser->id,
                    'category' => 'Kitchen Tips',
                    'tags' => ['kitchen', 'faucets', 'home improvement', 'guide'],
                    'published_at' => now(),
                    'is_published' => true,
                    'is_featured' => true,
                    'views' => 0,
                    'meta_title' => 'Ultimate Guide to Choosing Kitchen Faucets | Voie',
                    'meta_description' => 'Complete guide to selecting the perfect kitchen faucet. Learn about types, features, and maintenance tips for your home.',
                ]
            );

            Blog::firstOrCreate(
                ['slug' => 'modern-bathroom-design-trends-2026'],
                [
                    'title' => 'Modern Bathroom Design Trends for 2026',
                    'slug' => 'modern-bathroom-design-trends-2026',
                    'excerpt' => 'Explore the latest bathroom design trends that are shaping modern homes. From minimalist aesthetics to smart technology integration.',
                    'content' => '<h2>Introduction</h2><p>Bathroom design continues to evolve, blending functionality with aesthetic appeal. In 2026, we see exciting trends that focus on sustainability, technology, and personal wellness.</p><h2>Top Design Trends</h2><h3>1. Minimalist Aesthetics</h3><p>Clean lines and uncluttered spaces dominate modern bathroom design. Minimalist fixtures and neutral color palettes create a serene environment.</p><h3>2. Smart Technology</h3><p>Smart faucets, LED mirrors, and automated lighting systems are becoming standard in modern bathrooms, offering convenience and energy efficiency.</p><h3>3. Natural Materials</h3><p>Wood, stone, and natural textures bring warmth and organic beauty to bathroom spaces, creating a spa-like atmosphere.</p><h2>Sustainability Focus</h2><p>Eco-friendly fixtures and water-saving technologies are increasingly important. Low-flow faucets and showerheads help reduce water consumption without compromising performance.</p><h2>Conclusion</h2><p>Modern bathroom design in 2026 emphasizes comfort, efficiency, and personal style. Whether you prefer minimalist elegance or bold statements, there are trends to suit every taste.</p>',
                    'author_id' => $adminUser->id,
                    'category' => 'Bathroom Ideas',
                    'tags' => ['bathroom', 'design', 'trends', '2026'],
                    'published_at' => now()->subDays(5),
                    'is_published' => true,
                    'is_featured' => false,
                    'views' => 0,
                    'meta_title' => 'Modern Bathroom Design Trends 2026 | Voie',
                    'meta_description' => 'Discover the latest bathroom design trends for 2026. From minimalist aesthetics to smart technology integration.',
                ]
            );

            Blog::firstOrCreate(
                ['slug' => 'how-to-maintain-your-bathroom-fittings'],
                [
                    'title' => 'How to Maintain Your Bathroom Fittings for Longevity',
                    'slug' => 'how-to-maintain-your-bathroom-fittings',
                    'excerpt' => 'Learn essential maintenance tips to keep your bathroom fittings looking new and functioning perfectly for years to come.',
                    'content' => '<h2>Introduction</h2><p>Proper maintenance is key to extending the life of your bathroom fittings. With the right care, your fixtures can look and function like new for many years.</p><h2>Daily Maintenance</h2><h3>Regular Cleaning</h3><p>Wipe down faucets and fixtures daily with a soft cloth to prevent water spots and mineral buildup. Use mild soap and warm water for best results.</p><h3>Prevent Hard Water Stains</h3><p>In areas with hard water, regular cleaning is essential. Consider using a squeegee after each use to prevent water spots from forming.</p><h2>Weekly Deep Cleaning</h2><p>Once a week, give your bathroom fittings a thorough cleaning. Use appropriate cleaners for your fixture finish - chrome, brushed nickel, or matte black each require different care.</p><h2>Monthly Maintenance</h2><h3>Check for Leaks</h3><p>Inspect all connections and joints for any signs of leaks. Early detection can prevent costly water damage.</p><h3>Clean Aerators</h3><p>Remove and clean faucet aerators monthly to ensure optimal water flow and prevent clogs.</p><h2>Conclusion</h2><p>With regular maintenance, your bathroom fittings will maintain their beauty and functionality for years. A little care goes a long way in preserving your investment.</p>',
                    'author_id' => $adminUser->id,
                    'category' => 'Maintenance',
                    'tags' => ['bathroom', 'maintenance', 'care', 'tips'],
                    'published_at' => now()->subDays(10),
                    'is_published' => true,
                    'is_featured' => false,
                    'views' => 0,
                    'meta_title' => 'Bathroom Fittings Maintenance Guide | Voie',
                    'meta_description' => 'Essential tips for maintaining your bathroom fittings. Learn how to keep your fixtures looking new and functioning perfectly.',
                ]
            );
        }
    }
}
