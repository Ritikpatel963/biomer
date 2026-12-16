<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class FakeReviewSeeder extends Seeder
{
    /**
     * Fake Indian agri-persona customers.
     * Uses firstOrCreate — safe to re-run.
     */
    private array $fakeCustomers = [
        ['name' => 'Ramesh Patel',       'email' => 'ramesh.patel.agri@example.com',    'phone' => '9876501001', 'city' => 'Surat',       'state' => 'Gujarat'],
        ['name' => 'Suresh Kumar',       'email' => 'suresh.kumar.farm@example.com',    'phone' => '9876501002', 'city' => 'Patna',       'state' => 'Bihar'],
        ['name' => 'Priya Sharma',       'email' => 'priya.sharma.kisan@example.com',   'phone' => '9876501003', 'city' => 'Jaipur',      'state' => 'Rajasthan'],
        ['name' => 'Anil Verma',         'email' => 'anil.verma.farmer@example.com',    'phone' => '9876501004', 'city' => 'Lucknow',     'state' => 'Uttar Pradesh'],
        ['name' => 'Gita Reddy',         'email' => 'gita.reddy.agri@example.com',      'phone' => '9876501005', 'city' => 'Hyderabad',   'state' => 'Telangana'],
        ['name' => 'Vijay Singh',        'email' => 'vijay.singh.crops@example.com',    'phone' => '9876501006', 'city' => 'Amritsar',    'state' => 'Punjab'],
        ['name' => 'Meena Nair',         'email' => 'meena.nair.kisan@example.com',     'phone' => '9876501007', 'city' => 'Thrissur',    'state' => 'Kerala'],
        ['name' => 'Dinesh Yadav',       'email' => 'dinesh.yadav.field@example.com',   'phone' => '9876501008', 'city' => 'Nashik',      'state' => 'Maharashtra'],
        ['name' => 'Kavita Joshi',       'email' => 'kavita.joshi.farm@example.com',    'phone' => '9876501009', 'city' => 'Pune',        'state' => 'Maharashtra'],
        ['name' => 'Mohan Lal',          'email' => 'mohan.lal.agri@example.com',       'phone' => '9876501010', 'city' => 'Indore',      'state' => 'Madhya Pradesh'],
        ['name' => 'Santosh Patil',      'email' => 'santosh.patil.soil@example.com',   'phone' => '9876501011', 'city' => 'Kolhapur',    'state' => 'Maharashtra'],
        ['name' => 'Rekha Devi',         'email' => 'rekha.devi.harvest@example.com',   'phone' => '9876501012', 'city' => 'Varanasi',    'state' => 'Uttar Pradesh'],
        ['name' => 'Harish Gupta',       'email' => 'harish.gupta.agro@example.com',    'phone' => '9876501013', 'city' => 'Bhopal',      'state' => 'Madhya Pradesh'],
        ['name' => 'Sunita Kumari',      'email' => 'sunita.kumari.kisan@example.com',  'phone' => '9876501014', 'city' => 'Muzaffarpur', 'state' => 'Bihar'],
        ['name' => 'Bhupesh Chaudhary', 'email' => 'bhupesh.chaudhary.crop@example.com','phone' => '9876501015', 'city' => 'Raipur',      'state' => 'Chhattisgarh'],
    ];

    /**
     * Curated realistic review bank (agri/bio-product context).
     * Keyed by star rating for natural distribution.
     */
    private array $reviewBank = [
        5 => [
            "Excellent product! Used it on my wheat crop and saw a visible difference within 3 weeks. The roots were much stronger than before.",
            "Outstanding results on my tomato farm in Nashik. Yield increased by nearly 30% this season. Highly recommend to every farmer.",
            "Best biofertilizer I've ever used. My soil health has improved dramatically. Will definitely order again for the next season.",
            "Saw visible results in just 2 weeks on my paddy field. The plants look healthier and the soil feels alive again. Top quality product.",
            "Excellent product for organic farming. No side effects, purely natural. My neighbors also asked me about it after seeing my crop.",
            "The microbial count in my soil has improved significantly as per the soil test I got done after using this product. Absolutely worth the price.",
            "Been using this for 2 seasons now on my sugarcane fields. The difference is remarkable. The stalks are thicker and the yield is up.",
            "First time trying a bioproduct and I'm completely blown away. The instructions were clear and results came faster than expected.",
            "Five stars without hesitation. Works exactly as described. My vegetables in the kitchen garden are thriving like never before.",
            "Delivery was quick and the product was packed well. Most importantly, it worked brilliantly on my mustard crop. Highly satisfied.",
            "I was skeptical at first but after 4 weeks of use on my groundnut crop, the results speak for themselves. Absolutely amazing.",
            "The technical support team helped me understand the dosage. Applied it correctly and the results were fantastic on my cotton field.",
        ],
        4 => [
            "Good product overall. My paddy crop showed improvement. Would have given 5 stars if the packaging was a bit more sturdy for transport.",
            "Works well for my vegetable garden. The greens look more vibrant and healthy after a month of regular use. Good value for money.",
            "Nice biofertilizer. Results take a few weeks to appear but once they do, the difference is clear. Patient farmers will love this.",
            "Applied on my rice fields and saw a moderate improvement in plant health. Delivery could have been faster, but the product is solid.",
            "Decent product that delivers on its promises. The soil texture improved noticeably. I'll try the full-season approach next time.",
            "Good for organic farming. My onion crop responded well. A little pricey but the quality justifies it. Will buy again.",
            "Effective on my brinjal crop. The plants are greener and the fruiting has improved. A reliable product from a trustworthy brand.",
            "Solid performance on wheat. The tillering was better than last year's crop where I used a different brand. Happy with the results.",
            "Used it on my mango orchard. New shoots are more vigorous. Still observing long-term results but early signs are very promising.",
            "Good bioproduct. Easy to mix and apply. My pepper crop showed improved growth. Only wish the quantity was a bit more for the price.",
        ],
        3 => [
            "Average results on my field so far. Maybe I applied it at the wrong time. Will try again next season with corrected timing.",
            "Product is okay. Did not see dramatic results but the soil does feel slightly better. Might need more time to show full effect.",
            "Decent but expected faster results. Will give it another full season before making a final judgment. The brand seems reliable.",
        ],
    ];

    public function run(): void
    {
        $this->command->info('🌱 Creating fake customer accounts...');

        // 1. Create fake customers
        $customers = [];
        foreach ($this->fakeCustomers as $data) {
            $customer = Customer::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['name'],
                    'phone'    => $data['phone'],
                    'city'     => $data['city'],
                    'state'    => $data['state'],
                    'country'  => 'India',
                    'password' => Hash::make('FakeUser@2024!'),
                ]
            );
            $customers[] = $customer;
        }

        $this->command->info('✅ ' . count($customers) . ' fake customers ready.');

        // 2. Fetch all products
        $products = Product::all();

        if ($products->isEmpty()) {
            $this->command->warn('⚠️  No products found. Please seed products first.');
            return;
        }

        $this->command->info("📦 Seeding reviews for {$products->count()} products...");

        $totalSeeded = 0;

        foreach ($products as $product) {
            // Determine how many reviews this product gets (8–12)
            $reviewCount = rand(8, 12);

            // Build rating pool: biased toward 4–5 stars
            // e.g. 5 reviews of 5★, 4 reviews of 4★, 1–2 reviews of 3★
            $ratingPool = array_merge(
                array_fill(0, 5, 5),
                array_fill(0, 4, 4),
                array_fill(0, 2, 3)
            );
            shuffle($ratingPool);
            $ratings = array_slice($ratingPool, 0, $reviewCount);

            // Shuffle customers for variety
            $shuffled = collect($customers)->shuffle()->values();

            foreach ($ratings as $index => $rating) {
                $customer = $shuffled[$index % count($customers)];

                // Skip if this customer already reviewed this product
                $exists = ProductReview::where('product_id', $product->id)
                    ->where('customer_id', $customer->id)
                    ->exists();
                if ($exists) {
                    continue;
                }

                // Pick a random review text for this star rating
                $texts    = $this->reviewBank[$rating];
                $text     = $texts[array_rand($texts)];

                // Random date in past 18 months
                $daysAgo  = rand(1, 540);
                $date     = Carbon::now()->subDays($daysAgo);

                ProductReview::create([
                    'product_id'  => $product->id,
                    'customer_id' => $customer->id,
                    'rating'      => $rating,
                    'review_text' => $text,
                    'status'      => 'approved',
                    'created_at'  => $date,
                    'updated_at'  => $date,
                ]);

                $totalSeeded++;
            }
        }

        $this->command->info("🎉 Done! Seeded {$totalSeeded} fake approved reviews across {$products->count()} products.");
    }
}
