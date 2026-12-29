<?php

namespace Database\Seeders;

use App\Enums\BillingCycle;
use App\Enums\InquiryStatus;
use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Enums\SubscriptionStatus;
use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\AgencyMember;
use App\Models\City;
use App\Models\Conversation;
use App\Models\Inquiry;
use App\Models\Message;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Property;
use App\Models\PropertyView;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * @var array<int, string>
     */
    private array $apartmentImages = [
        'prop-apartment-living.jpg',
        'prop-apartment-kitchen.jpg',
        'prop-bedroom.jpg',
        'prop-bathroom.jpg',
        'prop-apartment-terrace.jpg',
    ];

    public function run(): void
    {
        $this->seedPlans();
        $cities = $this->seedCities();
        $people = $this->seedUsersAndAgencies($cities);

        User::query()->whereNull('email_verified_at')->update(['email_verified_at' => now()]);

        $properties = $this->seedProperties($cities, $people);
        $this->seedPropertyViews($properties);
        $this->seedEngagement($people, $properties);
        $this->seedSubscriptions($people);
    }

    private function seedPlans(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Start advertising your property at no cost.',
                'price_monthly' => 0,
                'price_yearly' => 0,
                'max_properties' => 3,
                'features' => [
                    '3 active listings',
                    'Inquiry inbox',
                    'Standard marketplace visibility',
                    'Basic listing statistics',
                ],
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Professional',
                'slug' => 'professional',
                'description' => 'For active owners and growing agencies.',
                'price_monthly' => 299,
                'price_yearly' => 2990,
                'max_properties' => 15,
                'features' => [
                    '15 active listings',
                    'Featured badge on 3 listings',
                    'Advanced listing statistics',
                    'Internal messaging with buyers',
                    'Priority placement in search',
                ],
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'For established agencies managing a large portfolio.',
                'price_monthly' => 799,
                'price_yearly' => 7990,
                'max_properties' => null,
                'features' => [
                    'Unlimited listings',
                    'Agency profile and team accounts',
                    'Homepage top placement',
                    'Verified agency badge',
                    'Dedicated account manager',
                ],
                'is_featured' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }

    /**
     * @return array<string, City>
     */
    private function seedCities(): array
    {
        $data = [
            'casablanca' => [
                'name' => 'Casablanca',
                'region' => 'Casablanca-Settat',
                'image' => 'images/properties/prop-apartment-terrace.jpg',
                'latitude' => 33.5731,
                'longitude' => -7.5898,
                'neighborhoods' => ['Gauthier', 'Maârif', 'Anfa', 'Sidi Maârouf', 'Bourgogne'],
            ],
            'rabat' => [
                'name' => 'Rabat',
                'region' => 'Rabat-Salé-Kénitra',
                'image' => 'images/properties/prop-house-exterior.jpg',
                'latitude' => 34.0209,
                'longitude' => -6.8416,
                'neighborhoods' => ['Agdal', 'Hay Riad', 'Souissi', 'Hassan'],
            ],
            'marrakech' => [
                'name' => 'Marrakech',
                'region' => 'Marrakech-Safi',
                'image' => 'images/properties/prop-riad-courtyard.jpg',
                'latitude' => 31.6295,
                'longitude' => -7.9811,
                'neighborhoods' => ['Guéliz', 'Hivernage', 'Palmeraie', 'Médina'],
            ],
            'tanger' => [
                'name' => 'Tanger',
                'region' => 'Tanger-Tétouan-Al Hoceïma',
                'image' => 'images/properties/prop-villa-pool.jpg',
                'latitude' => 35.7595,
                'longitude' => -5.834,
                'neighborhoods' => ['Malabata', 'Iberia', 'California'],
            ],
            'fes' => [
                'name' => 'Fès',
                'region' => 'Fès-Meknès',
                'image' => 'images/properties/prop-apartment-living.jpg',
                'latitude' => 34.0331,
                'longitude' => -5.0003,
                'neighborhoods' => ['Ville Nouvelle', 'Atlas', 'Route d\'Immouzer'],
            ],
            'agadir' => [
                'name' => 'Agadir',
                'region' => 'Souss-Massa',
                'image' => 'images/properties/hero-villa.jpg',
                'latitude' => 30.4278,
                'longitude' => -9.5981,
                'neighborhoods' => ['Founty', 'Talborjt', 'Sonaba'],
            ],
        ];

        $cities = [];

        foreach ($data as $slug => $attributes) {
            $city = City::create([
                'name' => $attributes['name'],
                'slug' => $slug,
                'region' => $attributes['region'],
                'image' => $attributes['image'],
                'latitude' => $attributes['latitude'],
                'longitude' => $attributes['longitude'],
            ]);

            foreach ($attributes['neighborhoods'] as $name) {
                $city->neighborhoods()->create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                ]);
            }

            $cities[$slug] = $city;
        }

        return $cities;
    }

    /**
     * @param  array<string, City>  $cities
     * @return array<string, mixed>
     */
    private function seedUsersAndAgencies(array $cities): array
    {
        $admin = User::create([
            'name' => 'Yassine El Amrani',
            'email' => 'admin@aqarflow.ma',
            'password' => 'password',
            'role' => UserRole::Admin,
            'phone' => '+212 661 22 33 44',
            'bio' => 'Aqarflow platform administrator.',
        ]);

        $agencySeeds = [
            [
                'owner' => ['Nadia Benali', 'agence@aqarflow.ma', '+212 522 45 67 89'],
                'agency' => [
                    'name' => 'Atlas Immo',
                    'city' => 'casablanca',
                    'description' => 'Atlas Immo is a Casablanca-based agency specialised in premium apartments and villas across Anfa, Gauthier and Maârif. Our team accompanies buyers and tenants from the first visit to the signature.',
                    'website' => 'https://atlasimmo.ma',
                    'address' => '12 Boulevard Anfa, Casablanca',
                    'verified' => true,
                ],
            ],
            [
                'owner' => ['Karim Tazi', 'karim@darmaghrib.ma', '+212 524 33 22 11'],
                'agency' => [
                    'name' => 'Dar Al Maghrib',
                    'city' => 'marrakech',
                    'description' => 'From riads in the Medina to villas in the Palmeraie, Dar Al Maghrib curates exceptional properties in Marrakech for residents and investors.',
                    'website' => 'https://darmaghrib.ma',
                    'address' => '45 Avenue Mohammed VI, Marrakech',
                    'verified' => true,
                ],
            ],
            [
                'owner' => ['Salma El Idrissi', 'salma@rabatprestige.ma', '+212 537 76 54 32'],
                'agency' => [
                    'name' => 'Rabat Prestige',
                    'city' => 'rabat',
                    'description' => 'Rabat Prestige advises families and institutions on residential and commercial real estate in Hay Riad, Agdal and Souissi.',
                    'website' => 'https://rabatprestige.ma',
                    'address' => '3 Avenue Annakhil, Hay Riad, Rabat',
                    'verified' => true,
                ],
            ],
            [
                'owner' => ['Omar Chraibi', 'omar@nordhabitat.ma', '+212 539 94 12 34'],
                'agency' => [
                    'name' => 'Nord Habitat',
                    'city' => 'tanger',
                    'description' => 'Nord Habitat operates across Tanger and the northern coast, with a focus on sea-view apartments and family villas.',
                    'website' => null,
                    'address' => '8 Rue de la Liberté, Tanger',
                    'verified' => false,
                ],
            ],
        ];

        $agencies = [];
        $agencyOwners = [];

        foreach ($agencySeeds as $index => $seed) {
            $owner = User::create([
                'name' => $seed['owner'][0],
                'email' => $seed['owner'][1],
                'password' => 'password',
                'role' => UserRole::Agency,
                'phone' => $seed['owner'][2],
                'bio' => 'Real estate professional at '.$seed['agency']['name'].'.',
            ]);

            $agency = Agency::create([
                'user_id' => $owner->id,
                'city_id' => $cities[$seed['agency']['city']]->id,
                'name' => $seed['agency']['name'],
                'description' => $seed['agency']['description'],
                'phone' => $seed['owner'][2],
                'email' => $seed['owner'][1],
                'website' => $seed['agency']['website'],
                'address' => $seed['agency']['address'],
                'is_verified' => $seed['agency']['verified'],
            ]);

            $agent = User::create([
                'name' => fake()->name(),
                'email' => 'agent'.$index.'@aqarflow.ma',
                'password' => 'password',
                'role' => UserRole::Agency,
                'phone' => '+212 6'.fake()->numerify('########'),
            ]);

            AgencyMember::create([
                'agency_id' => $agency->id,
                'user_id' => $agent->id,
                'position' => 'Senior agent',
            ]);

            $agencies[] = $agency;
            $agencyOwners[] = $owner;
        }

        $owners = [
            User::create([
                'name' => 'Youssef Bennani',
                'email' => 'owner@aqarflow.ma',
                'password' => 'password',
                'role' => UserRole::Owner,
                'phone' => '+212 662 11 55 77',
                'bio' => 'Property owner in Casablanca and Rabat.',
            ]),
            User::create([
                'name' => 'Fatima Zahra Alaoui',
                'email' => 'fatima@aqarflow.ma',
                'password' => 'password',
                'role' => UserRole::Owner,
                'phone' => '+212 663 98 76 54',
            ]),
            User::create([
                'name' => 'Mehdi Berrada',
                'email' => 'mehdi@aqarflow.ma',
                'password' => 'password',
                'role' => UserRole::Owner,
                'phone' => '+212 664 45 67 89',
            ]),
        ];

        $buyers = [
            User::create([
                'name' => 'Sara Amrani',
                'email' => 'user@aqarflow.ma',
                'password' => 'password',
                'role' => UserRole::User,
                'phone' => '+212 665 33 22 11',
            ]),
            User::create([
                'name' => 'Ilyas Mansouri',
                'email' => 'ilyas@aqarflow.ma',
                'password' => 'password',
                'role' => UserRole::User,
            ]),
            User::create([
                'name' => 'Hajar Ouazzani',
                'email' => 'hajar@aqarflow.ma',
                'password' => 'password',
                'role' => UserRole::User,
            ]),
        ];

        return compact('admin', 'agencies', 'agencyOwners', 'owners', 'buyers');
    }

    /**
     * @param  array<string, City>  $cities
     * @param  array<string, mixed>  $people
     * @return array<int, Property>
     */
    private function seedProperties(array $cities, array $people): array
    {
        $list = [
            [
                'title' => 'Sunlit 3-bedroom apartment in Gauthier',
                'city' => 'casablanca', 'neighborhood' => 'Gauthier',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Sale,
                'price' => 1_850_000, 'surface' => 128, 'rooms' => 4, 'bedrooms' => 3, 'bathrooms' => 2,
                'address' => 'Rue Jean Jaurès, Gauthier', 'featured' => true, 'by' => 'agency', 'agency' => 0,
                'description' => 'A bright and fully renovated apartment in the heart of Gauthier, steps from cafés, schools and the tramway. The living room opens onto a large balcony, and the master suite includes a private bathroom.',
                'amenities' => ['Elevator', 'Balcony', 'Parking', 'Security', 'Air conditioning'],
            ],
            [
                'title' => 'Family villa with pool in Californie',
                'city' => 'casablanca', 'neighborhood' => 'Anfa',
                'type' => PropertyType::Villa, 'listing' => ListingType::Sale,
                'price' => 6_400_000, 'surface' => 380, 'rooms' => 8, 'bedrooms' => 5, 'bathrooms' => 4,
                'address' => 'Boulevard de la Corniche, Anfa', 'featured' => true, 'by' => 'agency', 'agency' => 0,
                'description' => 'Exceptional villa in a quiet residential street of Anfa, featuring a private pool, landscaped garden and a double living room bathed in light. A rare opportunity close to the Corniche.',
                'amenities' => ['Swimming pool', 'Garden', 'Parking', 'Security', 'Terrace'],
            ],
            [
                'title' => 'Modern 2-bedroom rental in Maârif',
                'city' => 'casablanca', 'neighborhood' => 'Maârif',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Rent,
                'price' => 9_500, 'surface' => 92, 'rooms' => 3, 'bedrooms' => 2, 'bathrooms' => 1,
                'address' => 'Rue Ibnou Mounir, Maârif', 'by' => 'owner',
                'description' => 'Well-maintained apartment in Maârif with a functional layout, a sunny living room and a fully equipped kitchen. Ideal for a family or young professionals working downtown.',
                'amenities' => ['Elevator', 'Parking', 'Balcony', 'Furnished'],
            ],
            [
                'title' => 'Penthouse with panoramic views in Sidi Maârouf',
                'city' => 'casablanca', 'neighborhood' => 'Sidi Maârouf',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Sale,
                'price' => 2_350_000, 'surface' => 165, 'rooms' => 5, 'bedrooms' => 3, 'bathrooms' => 3,
                'address' => 'Green City, Sidi Maârouf', 'by' => 'agency', 'agency' => 0,
                'description' => 'Top-floor penthouse in a secure residence with a 40 m² terrace overlooking the city. High-end finishes, integrated wardrobes and two parking spots included.',
                'amenities' => ['Terrace', 'Elevator', 'Parking', 'Security', 'Air conditioning'],
            ],
            [
                'title' => 'Chic apartment near Bourgogne',
                'city' => 'casablanca', 'neighborhood' => 'Bourgogne',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Rent,
                'price' => 14_000, 'surface' => 110, 'rooms' => 4, 'bedrooms' => 2, 'bathrooms' => 2,
                'address' => 'Rue des Hauts Plateaux, Bourgogne', 'by' => 'owner',
                'description' => 'Elegant apartment in one of Casablanca’s most pleasant districts, a short walk from the marina and the business centre. Fully furnished with designer pieces.',
                'amenities' => ['Furnished', 'Elevator', 'Security', 'Air conditioning'],
            ],
            [
                'title' => 'Ground-floor garden apartment in Agdal',
                'city' => 'rabat', 'neighborhood' => 'Agdal',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Sale,
                'price' => 1_450_000, 'surface' => 105, 'rooms' => 4, 'bedrooms' => 2, 'bathrooms' => 2,
                'address' => 'Avenue Fal Ould Oumeir, Agdal', 'by' => 'agency', 'agency' => 2,
                'description' => 'A pleasant ground-floor apartment with a private garden in the lively Agdal district. Ideal for families looking for outdoor space close to schools and universities.',
                'amenities' => ['Garden', 'Parking', 'Security', 'Terrace'],
            ],
            [
                'title' => 'Sea-view duplex in Hay Riad',
                'city' => 'rabat', 'neighborhood' => 'Hay Riad',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Sale,
                'price' => 3_200_000, 'surface' => 180, 'rooms' => 5, 'bedrooms' => 3, 'bathrooms' => 3,
                'address' => 'Avenue Annakhil, Hay Riad', 'featured' => true, 'by' => 'agency', 'agency' => 2,
                'description' => 'Duplex apartment in a recent residence in Hay Riad with generous volumes and a terrace facing west. Premium building services and secured underground parking.',
                'amenities' => ['Terrace', 'Elevator', 'Parking', 'Security', 'Air conditioning'],
            ],
            [
                'title' => 'Villa in Souissi with mature garden',
                'city' => 'rabat', 'neighborhood' => 'Souissi',
                'type' => PropertyType::Villa, 'listing' => ListingType::Sale,
                'price' => 5_900_000, 'surface' => 420, 'rooms' => 9, 'bedrooms' => 5, 'bathrooms' => 4,
                'address' => 'Route de Souissi, Rabat', 'by' => 'owner',
                'description' => 'A classic Souissi villa set in a mature garden with fruit trees. Reception rooms, fireplace, staff quarters and a garage for two cars.',
                'amenities' => ['Garden', 'Parking', 'Security', 'Terrace', 'Fireplace'],
            ],
            [
                'title' => 'Furnished studio in Hassan',
                'city' => 'rabat', 'neighborhood' => 'Hassan',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Rent,
                'price' => 5_200, 'surface' => 48, 'rooms' => 1, 'bedrooms' => 1, 'bathrooms' => 1,
                'address' => 'Rue Oued Fès, Hassan', 'by' => 'owner',
                'description' => 'Practical furnished studio near the medina of Rabat and the tramway. Perfect for a student or a professional relocating to the capital.',
                'amenities' => ['Furnished', 'Elevator', 'Security'],
            ],
            [
                'title' => 'Riad with patio in the Marrakech Medina',
                'city' => 'marrakech', 'neighborhood' => 'Médina',
                'type' => PropertyType::House, 'listing' => ListingType::Sale,
                'price' => 3_600_000, 'surface' => 240, 'rooms' => 7, 'bedrooms' => 4, 'bathrooms' => 3,
                'address' => 'Derb Jdid, Medina', 'featured' => true, 'by' => 'agency', 'agency' => 1,
                'description' => 'Authentic riad restored with traditional zellige and carved cedar doors, organised around a peaceful patio with an orange tree. Rooftop with a view over the Atlas on clear days.',
                'amenities' => ['Patio', 'Terrace', 'Furnished', 'Fireplace'],
            ],
            [
                'title' => 'Villa in the Palmeraie with private pool',
                'city' => 'marrakech', 'neighborhood' => 'Palmeraie',
                'type' => PropertyType::Villa, 'listing' => ListingType::Sale,
                'price' => 7_900_000, 'surface' => 500, 'rooms' => 10, 'bedrooms' => 6, 'bathrooms' => 6,
                'address' => 'Route de Fès, Palmeraie', 'featured' => true, 'by' => 'agency', 'agency' => 1,
                'description' => 'Contemporary villa in the Palmeraie with six suites, a large heated pool and a pool house. The garden is planted with olive and palm trees, with unobstructed views of the Atlas.',
                'amenities' => ['Swimming pool', 'Garden', 'Parking', 'Security', 'Terrace', 'Air conditioning'],
            ],
            [
                'title' => 'Apartment with terrace in Guéliz',
                'city' => 'marrakech', 'neighborhood' => 'Guéliz',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Rent,
                'price' => 8_500, 'surface' => 95, 'rooms' => 3, 'bedrooms' => 2, 'bathrooms' => 2,
                'address' => 'Avenue Mohammed V, Guéliz', 'by' => 'agency', 'agency' => 1,
                'description' => 'A modern apartment in the centre of Guéliz, walking distance from restaurants, galleries and shops. The terrace is perfect for breakfasts in the sun.',
                'amenities' => ['Terrace', 'Elevator', 'Parking', 'Furnished', 'Air conditioning'],
            ],
            [
                'title' => 'Top-floor apartment in Hivernage',
                'city' => 'marrakech', 'neighborhood' => 'Hivernage',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Sale,
                'price' => 2_100_000, 'surface' => 120, 'rooms' => 4, 'bedrooms' => 2, 'bathrooms' => 2,
                'address' => 'Avenue Echouhada, Hivernage', 'by' => 'owner',
                'description' => 'Quiet top-floor apartment in Hivernage with a large living room and a balcony overlooking the gardens. The residence has a pool and 24/7 security.',
                'amenities' => ['Swimming pool', 'Balcony', 'Elevator', 'Security', 'Parking'],
            ],
            [
                'title' => 'Sea-view apartment in Malabata',
                'city' => 'tanger', 'neighborhood' => 'Malabata',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Sale,
                'price' => 1_650_000, 'surface' => 115, 'rooms' => 4, 'bedrooms' => 3, 'bathrooms' => 2,
                'address' => 'Avenue Mohammed VI, Malabata', 'by' => 'agency', 'agency' => 3,
                'description' => 'Bright apartment facing the Strait of Gibraltar, with a wide terrace and sea views from the living room and master bedroom. A short drive to the beach and the marina.',
                'amenities' => ['Terrace', 'Elevator', 'Parking', 'Air conditioning'],
            ],
            [
                'title' => 'Charming house in Iberia',
                'city' => 'tanger', 'neighborhood' => 'Iberia',
                'type' => PropertyType::House, 'listing' => ListingType::Sale,
                'price' => 2_450_000, 'surface' => 210, 'rooms' => 6, 'bedrooms' => 4, 'bathrooms' => 3,
                'address' => 'Rue de Fès, Iberia', 'by' => 'agency', 'agency' => 3,
                'description' => 'A characterful house in the residential Iberia neighbourhood, with a walled garden, a garage and generous reception rooms. Ideal for a family or a guesthouse project.',
                'amenities' => ['Garden', 'Parking', 'Fireplace', 'Terrace'],
            ],
            [
                'title' => 'Modern office space in California',
                'city' => 'tanger', 'neighborhood' => 'California',
                'type' => PropertyType::Office, 'listing' => ListingType::Rent,
                'price' => 18_000, 'surface' => 160, 'rooms' => 5, 'bedrooms' => 0, 'bathrooms' => 2,
                'address' => 'Boulevard Al Massira, California', 'by' => 'owner',
                'description' => 'Open-plan office floor in a business building in California, ready to be fitted out. Fibre internet, lift and two reserved parking spaces included.',
                'amenities' => ['Elevator', 'Parking', 'Security', 'Air conditioning'],
            ],
            [
                'title' => 'Renovated apartment in Ville Nouvelle',
                'city' => 'fes', 'neighborhood' => 'Ville Nouvelle',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Sale,
                'price' => 980_000, 'surface' => 100, 'rooms' => 4, 'bedrooms' => 3, 'bathrooms' => 2,
                'address' => 'Avenue Hassan II, Ville Nouvelle', 'by' => 'owner',
                'description' => 'A well-priced renovated apartment in central Fès, close to administrations, banks and the train station. Move-in ready with new kitchen and bathrooms.',
                'amenities' => ['Elevator', 'Balcony', 'Security'],
            ],
            [
                'title' => 'Family apartment near Atlas',
                'city' => 'fes', 'neighborhood' => 'Atlas',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Rent,
                'price' => 4_800, 'surface' => 85, 'rooms' => 3, 'bedrooms' => 2, 'bathrooms' => 1,
                'address' => 'Rue Atlas, Fès', 'by' => 'owner',
                'description' => 'Comfortable apartment in the Atlas district with two bedrooms and a living room opening onto a small balcony. Schools and shops nearby.',
                'amenities' => ['Balcony', 'Parking'],
            ],
            [
                'title' => 'Villa on the road to Immouzer',
                'city' => 'fes', 'neighborhood' => 'Route d\'Immouzer',
                'type' => PropertyType::Villa, 'listing' => ListingType::Sale,
                'price' => 4_200_000, 'surface' => 320, 'rooms' => 8, 'bedrooms' => 5, 'bathrooms' => 4,
                'address' => 'Route d\'Immouzer, Fès', 'by' => 'owner',
                'description' => 'Spacious villa on a landscaped plot on the road to Immouzer. Large reception room with fireplace, guest suite on the ground floor and a covered terrace.',
                'amenities' => ['Garden', 'Parking', 'Fireplace', 'Terrace', 'Security'],
            ],
            [
                'title' => 'Beach apartment in Founty',
                'city' => 'agadir', 'neighborhood' => 'Founty',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Sale,
                'price' => 1_250_000, 'surface' => 90, 'rooms' => 3, 'bedrooms' => 2, 'bathrooms' => 2,
                'address' => 'Secteur touristique, Founty', 'featured' => true, 'by' => 'owner',
                'description' => 'Apartment in a beachfront residence in Founty, with a pools and direct access to the promenade. Excellent rental potential in high season.',
                'amenities' => ['Swimming pool', 'Terrace', 'Elevator', 'Parking', 'Security'],
            ],
            [
                'title' => 'Villa with garden in Sonaba',
                'city' => 'agadir', 'neighborhood' => 'Sonaba',
                'type' => PropertyType::Villa, 'listing' => ListingType::Sale,
                'price' => 3_850_000, 'surface' => 300, 'rooms' => 7, 'bedrooms' => 4, 'bathrooms' => 3,
                'address' => 'Quartier Sonaba, Agadir', 'by' => 'owner',
                'description' => 'A family villa with a large garden and a covered terrace, ten minutes from the beach and the city centre. Peaceful surroundings and easy access to the highway.',
                'amenities' => ['Garden', 'Parking', 'Terrace', 'Security'],
            ],
            [
                'title' => 'Commercial space on Talborjt avenue',
                'city' => 'agadir', 'neighborhood' => 'Talborjt',
                'type' => PropertyType::Commercial, 'listing' => ListingType::Rent,
                'price' => 22_000, 'surface' => 200, 'rooms' => 3, 'bedrooms' => 0, 'bathrooms' => 2,
                'address' => 'Avenue du Prince Moulay Abdellah, Talborjt', 'by' => 'owner',
                'description' => 'Corner commercial space with two large shop windows on a busy avenue in Talborjt. Suitable for retail, a café or a showroom.',
                'amenities' => ['Security', 'Parking'],
            ],
            [
                'title' => 'Land plot in the Palmeraie',
                'city' => 'marrakech', 'neighborhood' => 'Palmeraie',
                'type' => PropertyType::Land, 'listing' => ListingType::Sale,
                'price' => 2_800_000, 'surface' => 1_200, 'rooms' => 0, 'bedrooms' => 0, 'bathrooms' => 0,
                'address' => 'Route de Fès, Palmeraie', 'by' => 'owner',
                'description' => 'Constructible plot of 1,200 m² in a secured domain in the Palmeraie, with approved plans for a villa. Utilities available at the boundary.',
                'amenities' => ['Gated domain', 'Utilities'],
            ],
            [
                'title' => 'Studio investment near Casa Port',
                'city' => 'casablanca', 'neighborhood' => 'Bourgogne',
                'type' => PropertyType::Apartment, 'listing' => ListingType::Rent,
                'price' => 6_000, 'surface' => 42, 'rooms' => 1, 'bedrooms' => 1, 'bathrooms' => 1,
                'address' => 'Boulevard des Almohades, Bourgogne', 'by' => 'owner', 'status' => PropertyStatus::Rented,
                'description' => 'Compact, well-kept studio a few minutes from Casa Port station, currently rented. A straightforward rental investment in the city centre.',
                'amenities' => ['Elevator', 'Security'],
            ],
        ];

        $properties = [];

        foreach ($list as $index => $data) {
            $city = $cities[$data['city']];
            $neighborhood = $city->neighborhoods->firstWhere('name', $data['neighborhood']);

            $publisher = $data['by'] === 'agency'
                ? $people['agencyOwners'][$data['agency']]
                : $people['owners'][$index % count($people['owners'])];

            $agency = $data['by'] === 'agency' ? $people['agencies'][$data['agency']] : null;

            $property = Property::create([
                'user_id' => $publisher->id,
                'agency_id' => $agency?->id,
                'city_id' => $city->id,
                'neighborhood_id' => $neighborhood?->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'listing_type' => $data['listing'],
                'property_type' => $data['type'],
                'status' => $data['status'] ?? PropertyStatus::Available,
                'price' => $data['price'],
                'surface_area' => $data['surface'],
                'rooms' => $data['rooms'],
                'bedrooms' => $data['bedrooms'],
                'bathrooms' => $data['bathrooms'],
                'floor' => $data['type'] === PropertyType::Apartment ? random_int(0, 7) : null,
                'year_built' => random_int(2005, 2025),
                'address' => $data['address'],
                'latitude' => $city->latitude + (random_int(-400, 400) / 10000),
                'longitude' => $city->longitude + (random_int(-400, 400) / 10000),
                'amenities' => $data['amenities'],
                'is_featured' => $data['featured'] ?? false,
                'views_count' => 0,
            ]);

            $paths = $this->imagePathsFor($data['type']);

            foreach ($paths as $position => $path) {
                $property->images()->create([
                    'path' => 'images/properties/'.$path,
                    'is_primary' => $position === 0,
                    'sort_order' => $position,
                ]);
            }

            $properties[] = $property;
        }

        return $properties;
    }

    /**
     * @return array<int, string>
     */
    private function imagePathsFor(PropertyType $type): array
    {
        return match ($type) {
            PropertyType::Apartment => $this->apartmentImages,
            PropertyType::Villa => ['prop-villa-pool.jpg', 'hero-villa.jpg', 'prop-bedroom.jpg', 'prop-bathroom.jpg', 'prop-apartment-living.jpg', 'prop-riad-courtyard.jpg'],
            PropertyType::House => ['prop-house-exterior.jpg', 'prop-apartment-living.jpg', 'prop-bedroom.jpg', 'prop-riad-courtyard.jpg', 'prop-bathroom.jpg'],
            PropertyType::Land => ['prop-land.jpg'],
            PropertyType::Commercial => ['prop-commercial.jpg'],
            PropertyType::Office => ['prop-office.jpg', 'prop-commercial.jpg'],
            default => ['hero-villa.jpg'],
        };
    }

    /**
     * @param  array<int, Property>  $properties
     */
    private function seedPropertyViews(array $properties): void
    {
        foreach ($properties as $property) {
            $count = random_int(12, 40);
            $viewedAt = now()->subMonths(6);

            for ($i = 0; $i < $count; $i++) {
                PropertyView::create([
                    'property_id' => $property->id,
                    'user_id' => null,
                    'ip' => fake()->ipv4(),
                    'viewed_at' => $viewedAt->copy()->addMinutes(random_int(0, 260000)),
                ]);
            }

            $property->update(['views_count' => $count]);
        }
    }

    /**
     * @param  array<string, mixed>  $people
     * @param  array<int, Property>  $properties
     */
    private function seedEngagement(array $people, array $properties): void
    {
        $messages = [
            'Hello, is this property still available for a visit this week?',
            'Good morning, I would like more information about the charges and the parking.',
            'Thank you for the details. Could we schedule a visit on Saturday morning?',
            'The apartment looks great. Is the price negotiable?',
        ];

        foreach ([0, 1, 3, 6, 9, 10, 13, 19] as $index) {
            $property = $properties[$index];
            $buyer = $people['buyers'][$index % count($people['buyers'])];

            Inquiry::create([
                'property_id' => $property->id,
                'sender_id' => $buyer->id,
                'name' => $buyer->name,
                'email' => $buyer->email,
                'phone' => $buyer->phone,
                'message' => $messages[$index % count($messages)],
                'status' => InquiryStatus::cases()[$index % count(InquiryStatus::cases())],
            ]);
        }

        foreach ($properties as $index => $property) {
            if ($index % 5 !== 0) {
                continue;
            }

            $buyer = $people['buyers'][$index % count($people['buyers'])];

            $conversation = Conversation::create([
                'property_id' => $property->id,
                'buyer_id' => $buyer->id,
                'owner_id' => $property->user_id,
                'last_message_at' => now()->subHours(2),
            ]);

            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $buyer->id,
                'body' => 'Hello, I am interested in this property. Is it still available?',
                'read_at' => now()->subHours(3),
            ]);

            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $property->user_id,
                'body' => 'Good morning! Yes, it is still available. I can arrange a visit this week if you wish.',
            ]);
        }

        $favorites = [0, 1, 6, 9, 10, 19];

        foreach ($favorites as $position => $index) {
            $buyer = $people['buyers'][$position % count($people['buyers'])];
            $buyer->favorites()->syncWithoutDetaching([$properties[$index]->id]);
        }

        foreach ($people['buyers'] as $position => $buyer) {
            $buyer->savedSearches()->create([
                'name' => $position === 0 ? 'Villas for sale in Marrakech' : 'Apartments for rent in Casablanca',
                'filters' => $position === 0
                    ? ['city' => 'marrakech', 'type' => 'villa', 'listing' => 'sale']
                    : ['city' => 'casablanca', 'type' => 'apartment', 'listing' => 'rent'],
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $people
     */
    private function seedSubscriptions(array $people): void
    {
        $professional = Plan::where('slug', 'professional')->firstOrFail();
        $enterprise = Plan::where('slug', 'enterprise')->firstOrFail();

        $subscribers = [
            [$people['agencyOwners'][0], $professional, BillingCycle::Monthly],
            [$people['agencyOwners'][1], $enterprise, BillingCycle::Yearly],
            [$people['agencyOwners'][2], $professional, BillingCycle::Monthly],
            [$people['owners'][0], $professional, BillingCycle::Monthly],
            [$people['owners'][1], $professional, BillingCycle::Yearly],
        ];

        foreach ($subscribers as [$user, $plan, $cycle]) {
            $startsAt = now()->subDays(random_int(3, 25));
            $endsAt = $cycle === BillingCycle::Yearly ? $startsAt->copy()->addYear() : $startsAt->copy()->addMonth();

            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status' => SubscriptionStatus::Active,
                'billing_cycle' => $cycle,
                'price' => $plan->priceFor($cycle),
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
            ]);

            Payment::create([
                'subscription_id' => $subscription->id,
                'user_id' => $user->id,
                'amount' => $plan->priceFor($cycle),
                'currency' => 'MAD',
                'status' => 'paid',
                'method' => 'card',
                'reference' => 'PAY-'.Str::upper(Str::random(10)),
                'paid_at' => $startsAt,
            ]);
        }

        $expiredUser = $people['owners'][2];
        $expiredStart = now()->subMonths(3);

        $expired = Subscription::create([
            'user_id' => $expiredUser->id,
            'plan_id' => $professional->id,
            'status' => SubscriptionStatus::Expired,
            'billing_cycle' => BillingCycle::Monthly,
            'price' => $professional->price_monthly,
            'starts_at' => $expiredStart,
            'ends_at' => $expiredStart->copy()->addMonth(),
        ]);

        Payment::create([
            'subscription_id' => $expired->id,
            'user_id' => $expiredUser->id,
            'amount' => $professional->price_monthly,
            'currency' => 'MAD',
            'status' => 'paid',
            'method' => 'card',
            'reference' => 'PAY-'.Str::upper(Str::random(10)),
            'paid_at' => $expiredStart,
        ]);
    }
}
