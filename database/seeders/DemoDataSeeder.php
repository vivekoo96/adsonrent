<?php

namespace Database\Seeders;

use App\Models\BusinessProfile;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Listing;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating demo users...');
        $users = $this->createUsers();

        $this->command->info('Creating business profiles...');
        $businesses = $this->createBusinesses($users);

        $this->command->info('Creating listings...');
        $this->createListings($businesses);

        $this->command->info('Creating reviews...');
        $this->createReviews($users, $businesses);

        $this->command->info('Creating inquiries...');
        $this->createInquiries($users, $businesses);

        $this->command->info('Demo data seeded successfully!');
    }

    private function createUsers(): array
    {
        $users = [];

        $userData = [
            [
                'name'            => 'Sarah Johnson',
                'email'           => 'sarah@adsonrent.com',
                'phone'           => '+1-555-0101',
                'membership_type' => 'pro',
                'account_status'  => 'active',
            ],
            [
                'name'            => 'Marcus Chen',
                'email'           => 'marcus@adsonrent.com',
                'phone'           => '+1-555-0102',
                'membership_type' => 'elite',
                'account_status'  => 'active',
            ],
            [
                'name'            => 'Priya Patel',
                'email'           => 'priya@adsonrent.com',
                'phone'           => '+91-98765-43210',
                'membership_type' => 'pro',
                'account_status'  => 'active',
            ],
            [
                'name'            => 'James O\'Brien',
                'email'           => 'james@adsonrent.com',
                'phone'           => '+44-7700-900123',
                'membership_type' => 'free',
                'account_status'  => 'active',
            ],
            [
                'name'            => 'Fatima Al-Hassan',
                'email'           => 'fatima@adsonrent.com',
                'phone'           => '+971-50-123-4567',
                'membership_type' => 'elite',
                'account_status'  => 'active',
            ],
            [
                'name'            => 'David Kim',
                'email'           => 'david@adsonrent.com',
                'phone'           => '+82-10-1234-5678',
                'membership_type' => 'pro',
                'account_status'  => 'active',
            ],
            [
                'name'            => 'Emma Rodriguez',
                'email'           => 'emma@adsonrent.com',
                'phone'           => '+34-612-345-678',
                'membership_type' => 'free',
                'account_status'  => 'active',
            ],
            [
                'name'            => 'Test Buyer',
                'email'           => 'buyer@adsonrent.com',
                'phone'           => '+1-555-9999',
                'membership_type' => 'free',
                'account_status'  => 'active',
            ],
        ];

        foreach ($userData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password'           => Hash::make('Password123!'),
                    'email_verified_at'  => now(),
                    'completeness_score' => rand(65, 100),
                ])
            );
            $users[] = $user;
        }

        return $users;
    }

    private function createBusinesses(array $users): array
    {
        $adminUser = User::where('is_admin', true)->first() ?? $users[0];

        $businesses = [
            // --- Technology & IT ---
            [
                'user'          => $users[0], // Sarah
                'business_name' => 'NexaTech Solutions',
                'slug'          => 'nexatech-solutions',
                'description'   => 'NexaTech Solutions is a full-service IT company specializing in cloud infrastructure, cybersecurity, and custom software development. We help businesses of all sizes modernize their technology stack and achieve digital transformation. With over 10 years of experience serving clients across North America and Europe, our certified engineers deliver scalable, secure, and cost-effective solutions. From initial consultation to ongoing support, we are your trusted technology partner.',
                'city'          => 'San Francisco',
                'state'         => 'California',
                'country'       => 'United States',
                'phone'         => '+1-415-555-0101',
                'email'         => 'info@nexatech.demo',
                'website'       => 'https://nexatech.demo',
                'business_type' => 'service_provider',
                'years_in_business' => 10,
                'status'        => 'active',
                'is_verified'   => true,
                'categories'    => ['Technology & IT'],
                'services'      => ['Cloud Infrastructure', 'Cybersecurity', 'Custom Software', 'IT Consulting', 'DevOps'],
            ],
            // --- Professional Services ---
            [
                'user'          => $users[1], // Marcus
                'business_name' => 'Chen & Associates Legal',
                'slug'          => 'chen-associates-legal',
                'description'   => 'Chen & Associates Legal is a boutique law firm specializing in corporate law, intellectual property, and international business transactions. Our team of experienced attorneys provides strategic legal counsel to startups, SMEs, and multinational corporations. We pride ourselves on delivering practical, business-oriented legal solutions that protect your interests and drive growth. Licensed to practice in California, New York, and internationally through our network of partner firms.',
                'city'          => 'New York',
                'state'         => 'New York',
                'country'       => 'United States',
                'phone'         => '+1-212-555-0202',
                'email'         => 'contact@chenassociates.demo',
                'website'       => 'https://chenassociates.demo',
                'business_type' => 'service_provider',
                'years_in_business' => 15,
                'status'        => 'active',
                'is_verified'   => true,
                'categories'    => ['Professional Services'],
                'services'      => ['Corporate Law', 'IP Protection', 'Contract Review', 'International Trade', 'Compliance'],
            ],
            // --- Manufacturing ---
            [
                'user'          => $users[2], // Priya
                'business_name' => 'Patel Textile Exports',
                'slug'          => 'patel-textile-exports',
                'description'   => 'Patel Textile Exports is one of India\'s leading fabric manufacturers and exporters with three decades of excellence. We produce premium cotton, silk, and blended fabrics for fashion brands worldwide. Our state-of-the-art manufacturing facility in Surat employs over 500 skilled artisans and uses eco-friendly dyeing processes certified by GOTS and OEKO-TEX. Minimum order quantities start at 500 meters with competitive wholesale pricing.',
                'city'          => 'Surat',
                'state'         => 'Gujarat',
                'country'       => 'India',
                'phone'         => '+91-261-555-0303',
                'email'         => 'export@pateltextile.demo',
                'website'       => 'https://pateltextile.demo',
                'business_type' => 'manufacturer',
                'years_in_business' => 30,
                'status'        => 'active',
                'is_verified'   => true,
                'categories'    => ['Manufacturing', 'Wholesale & Distribution'],
                'services'      => ['Cotton Fabric', 'Silk Weaving', 'Custom Printing', 'Bulk Export', 'OEM Production'],
            ],
            // --- Construction & Real Estate ---
            [
                'user'          => $users[3], // James
                'business_name' => 'O\'Brien Construction Group',
                'slug'          => 'obrien-construction-group',
                'description'   => 'O\'Brien Construction Group is a trusted construction and project management firm based in London. We deliver commercial fit-outs, residential developments, and industrial construction projects across the UK. Our experienced project managers ensure every job is completed on time, within budget, and to the highest British Standards. We hold CHAS accreditation, carry full public liability insurance, and operate an ISO 9001 certified quality management system.',
                'city'          => 'London',
                'state'         => 'England',
                'country'       => 'United Kingdom',
                'phone'         => '+44-20-7946-0808',
                'email'         => 'projects@obriengroup.demo',
                'website'       => 'https://obriengroup.demo',
                'business_type' => 'service_provider',
                'years_in_business' => 20,
                'status'        => 'active',
                'is_verified'   => false,
                'categories'    => ['Construction & Real Estate'],
                'services'      => ['Commercial Fit-out', 'Residential Build', 'Project Management', 'Renovation', 'Interior Design'],
            ],
            // --- Health & Wellness ---
            [
                'user'          => $users[4], // Fatima
                'business_name' => 'Al-Hassan Wellness Centre',
                'slug'          => 'alhassan-wellness-centre',
                'description'   => 'Al-Hassan Wellness Centre is a premium health and wellness destination in Dubai offering holistic treatments, nutrition counselling, and corporate wellness programs. Our team of certified nutritionists, physiotherapists, and wellness coaches create personalized programs that address physical, mental, and emotional wellbeing. Serving the Gulf region with English and Arabic services, we cater to individuals, families, and corporate clients seeking a healthier lifestyle.',
                'city'          => 'Dubai',
                'state'         => 'Dubai',
                'country'       => 'United Arab Emirates',
                'phone'         => '+971-4-555-0404',
                'email'         => 'hello@alhassanwellness.demo',
                'website'       => 'https://alhassanwellness.demo',
                'business_type' => 'service_provider',
                'years_in_business' => 8,
                'status'        => 'active',
                'is_verified'   => true,
                'categories'    => ['Health & Wellness'],
                'services'      => ['Nutrition Coaching', 'Physiotherapy', 'Corporate Wellness', 'Yoga Classes', 'Mental Health'],
            ],
            // --- Technology & IT (second) ---
            [
                'user'          => $users[5], // David
                'business_name' => 'KimSoft Digital Agency',
                'slug'          => 'kimsoft-digital-agency',
                'description'   => 'KimSoft Digital Agency is a Seoul-based creative technology studio delivering world-class web design, mobile app development, and digital marketing solutions. We combine cutting-edge Korean design aesthetics with international web standards to create stunning digital experiences. Our portfolio includes e-commerce platforms, corporate websites, and mobile apps for clients in Asia, Europe, and North America. We work in Korean, English, and Japanese.',
                'city'          => 'Seoul',
                'state'         => 'Seoul',
                'country'       => 'South Korea',
                'phone'         => '+82-2-555-0505',
                'email'         => 'hello@kimsoft.demo',
                'website'       => 'https://kimsoft.demo',
                'business_type' => 'service_provider',
                'years_in_business' => 7,
                'status'        => 'active',
                'is_verified'   => true,
                'categories'    => ['Technology & IT'],
                'services'      => ['Web Design', 'Mobile App Dev', 'UI/UX Design', 'Digital Marketing', 'E-commerce'],
            ],
            // --- Food & Beverage ---
            [
                'user'          => $users[6], // Emma
                'business_name' => 'Rodriguez Organic Foods',
                'slug'          => 'rodriguez-organic-foods',
                'description'   => 'Rodriguez Organic Foods is a family-owned organic food importer and distributor based in Barcelona. We source premium organic produce, olive oils, wines, and specialty foods directly from certified Spanish and Mediterranean farms. Our B2B distribution network serves supermarkets, restaurants, and specialty food stores across Western Europe. All our products carry EU Organic certification and meet the strictest food safety standards.',
                'city'          => 'Barcelona',
                'state'         => 'Catalonia',
                'country'       => 'Spain',
                'phone'         => '+34-93-555-0606',
                'email'         => 'ventas@rodriguezorganic.demo',
                'website'       => 'https://rodriguezorganic.demo',
                'business_type' => 'wholesaler',
                'years_in_business' => 12,
                'status'        => 'pending',
                'is_verified'   => false,
                'categories'    => ['Food & Beverage', 'Wholesale & Distribution'],
                'services'      => ['Organic Olive Oil', 'Specialty Wines', 'Organic Produce', 'Wholesale Distribution', 'Private Label'],
            ],
        ];

        $created = [];

        foreach ($businesses as $data) {
            $categoryNames = $data['categories'];
            $services      = $data['services'];

            unset($data['categories'], $data['services']);

            $userId = $data['user']->id;
            unset($data['user']);

            $approved_at  = $data['status'] === 'active' ? now()->subDays(rand(30, 180)) : null;
            $approved_by  = $data['status'] === 'active' ? $adminUser->id : null;

            $business = BusinessProfile::firstOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, [
                    'user_id'           => $userId,
                    'approved_at'       => $approved_at,
                    'approved_by'       => $approved_by,
                    'services'          => json_encode($services),
                    'completeness_score' => rand(70, 98),
                    'ai_visibility_score' => rand(60, 95),
                    'views_count'       => rand(100, 5000),
                    'whatsapp_link'     => $data['phone'],
                    'instagram_link'    => 'https://instagram.com/demo',
                    'linkedin_link'     => 'https://linkedin.com/company/demo',
                ])
            );

            // Attach categories
            $catModels = Category::whereIn('name', $categoryNames)->get();
            if ($catModels->isNotEmpty()) {
                $business->categories()->syncWithoutDetaching($catModels->pluck('id')->toArray());
            }

            $created[] = $business;
        }

        return $created;
    }

    private function createListings(array $businesses): void
    {
        $adminUser = User::where('is_admin', true)->first();

        $listingsData = [
            // NexaTech Solutions listings
            [
                'business_index' => 0,
                'type'       => 'service',
                'title'      => 'Cloud Infrastructure Setup & Migration',
                'description' => 'Complete AWS / Azure / GCP cloud infrastructure design, deployment, and migration service for businesses moving from on-premise to cloud. Includes architecture review, cost optimization, security hardening, and 30-day post-migration support. Our certified cloud architects have successfully migrated over 200 businesses, reducing infrastructure costs by an average of 35%. Service covers VPC configuration, load balancing, auto-scaling groups, managed databases, CDN setup, and CI/CD pipeline integration. Detailed migration plan, progress tracking, and rollback procedures included.',
                'price'      => 4500.00,
                'price_type' => 'fixed',
                'tags'       => ['cloud', 'AWS', 'Azure', 'migration', 'infrastructure'],
                'is_featured' => true,
                'views_count' => 1240,
            ],
            [
                'business_index' => 0,
                'type'       => 'service',
                'title'      => 'Cybersecurity Audit & Penetration Testing',
                'description' => 'Comprehensive cybersecurity assessment including network vulnerability scanning, web application penetration testing, social engineering simulation, and detailed remediation report. Our CISSP-certified security team follows OWASP and PTES methodology to identify vulnerabilities before attackers do. Service includes executive summary report, technical findings with CVSS scoring, step-by-step remediation guidance, and a 60-day retest to verify fixes. Suitable for compliance requirements including PCI-DSS, HIPAA, ISO 27001, and SOC 2.',
                'price'      => 2800.00,
                'price_type' => 'fixed',
                'tags'       => ['cybersecurity', 'pentest', 'audit', 'compliance', 'OWASP'],
                'is_featured' => false,
                'views_count' => 876,
            ],
            [
                'business_index' => 0,
                'type'       => 'service',
                'title'      => 'Custom Enterprise Software Development',
                'description' => 'End-to-end custom software development for enterprises needing bespoke ERP, CRM, or workflow automation solutions. We use agile methodology with two-week sprints, providing daily progress updates and staging environment access throughout development. Our full-stack team covers React/Vue.js frontends, Laravel/Node.js backends, and PostgreSQL/MongoDB databases. All code is delivered with full documentation, unit tests exceeding 80% coverage, and source code ownership. Post-launch support packages available.',
                'price'      => null,
                'price_type' => 'contact',
                'tags'       => ['software', 'ERP', 'CRM', 'custom development', 'enterprise'],
                'is_featured' => true,
                'views_count' => 2100,
            ],

            // Chen & Associates listings
            [
                'business_index' => 1,
                'type'       => 'service',
                'title'      => 'Corporate Contract Review & Drafting',
                'description' => 'Professional review and drafting of commercial contracts including partnership agreements, service level agreements, vendor contracts, NDAs, and employment contracts. Each contract is reviewed by a senior attorney with industry-specific expertise. We identify unfavorable terms, hidden liabilities, and negotiation opportunities, then provide a redlined document with explanatory notes. Turnaround time is 3–5 business days for standard contracts. Urgent 24-hour review available at premium rate. Flat-fee pricing with no surprise hourly charges.',
                'price'      => 450.00,
                'price_type' => 'fixed',
                'tags'       => ['legal', 'contract', 'corporate', 'NDA', 'review'],
                'is_featured' => true,
                'views_count' => 654,
            ],
            [
                'business_index' => 1,
                'type'       => 'service',
                'title'      => 'Trademark & Patent Registration',
                'description' => 'Complete intellectual property protection services covering trademark registration, patent filing, and copyright registration in the United States and internationally via PCT and Madrid Protocol. We conduct comprehensive prior art and trademark clearance searches before filing to maximize approval chances. Service includes preparing and filing all USPTO/WIPO applications, responding to office actions, and monitoring for infringement. We have a 94% approval rate on trademark applications and offer money-back guarantee if rejected due to our error.',
                'price'      => 1200.00,
                'price_type' => 'fixed',
                'tags'       => ['trademark', 'patent', 'IP', 'copyright', 'USPTO'],
                'is_featured' => false,
                'views_count' => 432,
            ],

            // Patel Textile listings
            [
                'business_index' => 2,
                'type'       => 'product',
                'title'      => 'Premium Egyptian Cotton Fabric - Wholesale',
                'description' => 'High-quality 100% Egyptian cotton fabric available in 200TC, 400TC, and 600TC thread counts. Available in 280cm width for bedding and 150cm width for apparel. We offer over 300 solid colors plus custom dyeing for orders above 2000 meters. All fabric is pre-shrunk, GOTS certified organic, and OEKO-TEX Standard 100 tested for harmful substances. Competitive wholesale pricing with tiered discounts: 5% off for 500m+, 10% off for 2000m+, 15% off for 5000m+. Samples available on request.',
                'price'      => 8.50,
                'price_type' => 'negotiable',
                'tags'       => ['cotton', 'fabric', 'wholesale', 'Egyptian cotton', 'textile'],
                'is_featured' => true,
                'views_count' => 3400,
            ],
            [
                'business_index' => 2,
                'type'       => 'product',
                'title'      => 'Handwoven Banarasi Silk Sarees - Export Quality',
                'description' => 'Traditional Banarasi silk sarees woven by master weavers in Varanasi and Surat. Each saree features authentic zari (gold/silver thread) brocade work using traditional pit loom techniques. Available in pure silk, silk-cotton blend, and georgette variants. We export to the United Kingdom, United States, UAE, Australia, and Southeast Asia. Bulk orders (50+ pieces) receive custom packaging with your brand label. Each saree comes with GI certification of authenticity. Lead time: 3–4 weeks for standard, 6–8 weeks for custom orders.',
                'price'      => 95.00,
                'price_type' => 'negotiable',
                'tags'       => ['silk', 'saree', 'handwoven', 'Banarasi', 'Indian textile'],
                'is_featured' => false,
                'views_count' => 1890,
            ],

            // O'Brien Construction
            [
                'business_index' => 3,
                'type'       => 'service',
                'title'      => 'Commercial Office Fit-Out London',
                'description' => 'Complete commercial office fit-out service in London and the South East, covering design, build, and project management. We handle everything from initial space planning and interior design concept through to furniture installation and final handover. Our in-house team of architects, electricians, plumbers, and decorators means no subcontractor delays. We hold CHAS accreditation, carry £5M public liability insurance, and all electrical work is NICEIC certified. Typical office fit-outs complete in 4–8 weeks. Free initial consultation and detailed quotation.',
                'price'      => null,
                'price_type' => 'contact',
                'tags'       => ['construction', 'fit-out', 'office', 'London', 'interior'],
                'is_featured' => false,
                'views_count' => 720,
            ],

            // Al-Hassan Wellness
            [
                'business_index' => 4,
                'type'       => 'service',
                'title'      => 'Corporate Wellness Program Dubai',
                'description' => 'Comprehensive corporate wellness programs designed to improve employee health, reduce sick days, and boost productivity. Our certified wellness coaches deliver on-site or virtual programs covering stress management workshops, nutrition seminars, ergonomics training, and mindfulness sessions. Programs are fully customizable from 1-day workshops to 12-month ongoing engagements. We have delivered programs for over 50 companies in the UAE including Fortune 500 regional offices. Includes pre/post health assessment reports and ROI tracking dashboard for HR teams.',
                'price'      => 3500.00,
                'price_type' => 'negotiable',
                'tags'       => ['wellness', 'corporate', 'Dubai', 'health', 'employee'],
                'is_featured' => true,
                'views_count' => 980,
            ],
            [
                'business_index' => 4,
                'type'       => 'service',
                'title'      => 'Personal Nutrition Coaching & Meal Planning',
                'description' => 'One-on-one nutrition coaching with certified dietitians providing personalized meal plans, supplement guidance, and ongoing accountability. Our program begins with a comprehensive health assessment including body composition analysis, blood panel review, dietary history, and goal setting. Weekly one-hour coaching sessions via in-person or video call, plus daily WhatsApp support. We specialize in weight management, sports nutrition, gut health, and managing chronic conditions such as diabetes and hypertension. Programs run in 3-month cycles with measurable milestones.',
                'price'      => 280.00,
                'price_type' => 'fixed',
                'tags'       => ['nutrition', 'diet', 'coaching', 'wellness', 'meal plan'],
                'is_featured' => false,
                'views_count' => 1560,
            ],

            // KimSoft Digital Agency
            [
                'business_index' => 5,
                'type'       => 'service',
                'title'      => 'E-commerce Website Design & Development',
                'description' => 'Full-service e-commerce website design and development using Shopify, WooCommerce, or custom-built platforms. We create conversion-optimized storefronts with intuitive UX, mobile-first design, fast load times, and seamless payment gateway integration. Each project includes custom theme design, product catalog setup, inventory management integration, shipping provider APIs, and SEO foundation. Our e-commerce sites average a 3.2% conversion rate, 40% above the industry average. 12-month support included. Portfolio available on request.',
                'price'      => 3200.00,
                'price_type' => 'negotiable',
                'tags'       => ['e-commerce', 'Shopify', 'web design', 'online store', 'WooCommerce'],
                'is_featured' => true,
                'views_count' => 2340,
            ],
            [
                'business_index' => 5,
                'type'       => 'service',
                'title'      => 'Mobile App Development iOS & Android',
                'description' => 'Native and cross-platform mobile app development for iOS and Android using Swift, Kotlin, and React Native. We deliver full-cycle mobile development from wireframing and UX design through development, testing, App Store / Google Play submission, and post-launch maintenance. Our apps consistently achieve 4.5+ star ratings. We specialize in fintech apps, marketplace apps, health & wellness apps, and enterprise mobility solutions. All apps include push notifications, analytics integration, crash reporting, and a 6-month bug-fix warranty.',
                'price'      => 8500.00,
                'price_type' => 'negotiable',
                'tags'       => ['mobile app', 'iOS', 'Android', 'React Native', 'development'],
                'is_featured' => false,
                'views_count' => 1780,
            ],

            // Rodriguez Organic Foods (pending)
            [
                'business_index' => 6,
                'type'       => 'product',
                'title'      => 'Extra Virgin Olive Oil - Bulk Wholesale EU',
                'description' => 'Premium cold-pressed extra virgin olive oil sourced from century-old olive groves in Catalonia, Andalusia, and Crete. Acidity level below 0.3%, certified organic by EU Regulation EC 834/2007, and awarded DOP (Protected Designation of Origin) status. Available in bulk quantities from 200L to 20,000L in stainless steel tankers or IBC containers, and in private-label bottling from 250ml to 5L. We supply supermarket chains, restaurant groups, specialty food importers, and health food distributors across Europe and North America.',
                'price'      => 3.20,
                'price_type' => 'negotiable',
                'tags'       => ['olive oil', 'organic', 'wholesale', 'Spain', 'food'],
                'is_featured' => false,
                'views_count' => 890,
                'status'     => 'pending',
            ],
        ];

        $cities = [
            ['city' => 'San Francisco', 'state' => 'California',   'country' => 'United States'],
            ['city' => 'New York',      'state' => 'New York',      'country' => 'United States'],
            ['city' => 'Mumbai',        'state' => 'Maharashtra',   'country' => 'India'],
            ['city' => 'London',        'state' => 'England',       'country' => 'United Kingdom'],
            ['city' => 'Dubai',         'state' => 'Dubai',         'country' => 'United Arab Emirates'],
            ['city' => 'Seoul',         'state' => 'Seoul',         'country' => 'South Korea'],
            ['city' => 'Barcelona',     'state' => 'Catalonia',     'country' => 'Spain'],
        ];

        foreach ($listingsData as $data) {
            $business     = $businesses[$data['business_index']];
            $locationCity = $cities[$data['business_index']];

            $slug = Str::slug($data['title']) . '-' . Str::random(6);

            // Find a matching category
            $category = null;
            if ($data['type'] === 'service') {
                $category = Category::where('name', 'LIKE', '%Service%')->first()
                    ?? Category::first();
            } else {
                $category = Category::where('name', 'LIKE', '%Manufactur%')->first()
                    ?? Category::first();
            }

            $status       = $data['status'] ?? ($business->status === 'active' ? 'active' : 'pending');
            $approved_at  = $status === 'active' ? now()->subDays(rand(10, 120)) : null;
            $approved_by  = $status === 'active' ? ($adminUser->id ?? null) : null;

            Listing::firstOrCreate(
                ['slug' => $slug],
                [
                    'user_id'              => $business->user_id,
                    'business_profile_id'  => $business->id,
                    'type'                 => $data['type'],
                    'title'                => $data['title'],
                    'slug'                 => $slug,
                    'category_id'          => $category?->id,
                    'description'          => $data['description'],
                    'images'               => json_encode([]),
                    'price'                => $data['price'],
                    'price_type'           => $data['price_type'],
                    'location_city'        => $locationCity['city'],
                    'location_state'       => $locationCity['state'],
                    'location_country'     => $locationCity['country'],
                    'tags'                 => json_encode($data['tags']),
                    'contact_methods'      => json_encode(['email', 'call']),
                    'views_count'          => $data['views_count'],
                    'status'               => $status,
                    'is_featured'          => $data['is_featured'],
                    'expires_at'           => now()->addYear(),
                    'approved_at'          => $approved_at,
                    'approved_by'          => $approved_by,
                ]
            );
        }
    }

    private function createReviews(array $users, array $businesses): void
    {
        $buyer = User::where('email', 'buyer@adsonrent.com')->first() ?? $users[7];

        $reviews = [
            ['business_index' => 0, 'rating' => 5, 'title' => 'Outstanding cloud migration!', 'comment' => 'NexaTech migrated our entire infrastructure to AWS in under 3 weeks with zero downtime. Their team was professional, communicative, and the post-migration support was excellent. Highly recommended for any business considering cloud adoption.'],
            ['business_index' => 0, 'rating' => 4, 'title' => 'Great cybersecurity audit', 'comment' => 'Very thorough penetration test. They found several vulnerabilities we had missed internally. The remediation report was clear and actionable. Would have given 5 stars but the turnaround was slightly longer than quoted.'],
            ['business_index' => 1, 'rating' => 5, 'title' => 'Saved us from a bad contract', 'comment' => 'Marcus\'s team reviewed a vendor contract that looked fine on the surface but had three clauses that could have cost us significantly. Their detailed redline saved our business. Worth every penny.'],
            ['business_index' => 2, 'rating' => 5, 'title' => 'Premium quality, reliable supplier', 'comment' => 'We have been ordering Egyptian cotton from Patel Textile for 2 years. Consistently high quality, accurate thread counts, fast shipping, and responsive customer service. Our customers love the fabric.'],
            ['business_index' => 2, 'rating' => 4, 'title' => 'Beautiful Banarasi silks', 'comment' => 'Ordered 100 sarees for our boutique. The quality and craftsmanship were excellent, very authentic. Slight delay in delivery but they kept us informed throughout. Will order again.'],
            ['business_index' => 4, 'rating' => 5, 'title' => 'Transformed our company culture', 'comment' => 'We ran the corporate wellness program for 6 months across 3 offices. Sick days dropped by 22% and employee satisfaction scores improved dramatically. The team at Al-Hassan Wellness is professional and genuinely passionate.'],
            ['business_index' => 5, 'rating' => 5, 'title' => 'Best e-commerce site we\'ve ever had', 'comment' => 'KimSoft redesigned our online store. Sales increased 45% in the first quarter after launch. The new UX is clean, fast, and our conversion rate nearly doubled. Exceptional work.'],
            ['business_index' => 5, 'rating' => 4, 'title' => 'Solid mobile app delivery', 'comment' => 'They built our iOS/Android app on time and on budget. The code quality is clean and the app scored 4.7 on the App Store. Minor UX adjustments needed post-launch but support was responsive.'],
        ];

        foreach ($reviews as $reviewData) {
            $business = $businesses[$reviewData['business_index']];

            // Only create review for active businesses
            if ($business->status !== 'active') {
                continue;
            }

            Review::firstOrCreate(
                [
                    'user_id'             => $buyer->id,
                    'business_profile_id' => $business->id,
                    'title'               => $reviewData['title'],
                ],
                [
                    'user_id'             => $buyer->id,
                    'business_profile_id' => $business->id,
                    'rating'              => $reviewData['rating'],
                    'title'               => $reviewData['title'],
                    'comment'             => $reviewData['comment'],
                    'is_approved'         => true,
                    'is_verified_purchase' => false,
                    'created_at'          => now()->subDays(rand(5, 90)),
                ]
            );
        }
    }

    private function createInquiries(array $users, array $businesses): void
    {
        $buyer = User::where('email', 'buyer@adsonrent.com')->first() ?? $users[7];

        $inquiries = [
            [
                'business_index' => 0,
                'subject'   => 'Cloud migration for 50-seat company',
                'message'   => 'Hello, we are a 50-person SaaS company currently on a single dedicated server. We are experiencing scaling issues and want to explore migrating to AWS with auto-scaling. Could you provide a preliminary quote and timeline? We have a PostgreSQL database (150GB) and a Node.js application.',
            ],
            [
                'business_index' => 1,
                'subject'   => 'International expansion legal support',
                'message'   => 'We are a US startup planning to expand to the UK and Germany. We need help with entity setup, employment contracts, and data protection compliance (GDPR). Could we schedule an initial consultation to discuss scope and fees?',
            ],
            [
                'business_index' => 2,
                'subject'   => 'Bulk cotton fabric order enquiry',
                'message'   => 'We are a clothing brand based in the UK looking to source premium cotton fabric. We need approximately 3000 meters of 200TC cotton in ivory and navy. Could you send us a sample set and your current wholesale price list?',
            ],
            [
                'business_index' => 4,
                'subject'   => 'Wellness program for 200-employee firm',
                'message'   => 'Our company has 200 employees across two Dubai offices. We are interested in a 6-month corporate wellness program. Could you share your program structure, pricing, and any case studies from similar-sized companies?',
            ],
            [
                'business_index' => 5,
                'subject'   => 'Mobile app development quote',
                'message'   => 'We need a marketplace mobile app for iOS and Android. Key features: user profiles, product listings, in-app messaging, Stripe payments, and push notifications. Our budget is around $15,000. Is this feasible with your team?',
            ],
        ];

        foreach ($inquiries as $inqData) {
            $business = $businesses[$inqData['business_index']];

            Inquiry::firstOrCreate(
                [
                    'user_id'             => $buyer->id,
                    'business_profile_id' => $business->id,
                    'subject'             => $inqData['subject'],
                ],
                [
                    'user_id'             => $buyer->id,
                    'business_profile_id' => $business->id,
                    'name'                => $buyer->name,
                    'email'               => $buyer->email,
                    'phone'               => $buyer->phone,
                    'subject'             => $inqData['subject'],
                    'message'             => $inqData['message'],
                    'status'              => 'new',
                    'created_at'          => now()->subDays(rand(1, 30)),
                ]
            );
        }
    }
}
