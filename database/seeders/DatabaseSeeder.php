<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use App\Models\Testimonial;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Destinations
        $destinations = [
            [
                'name' => 'Venice Grand Canal',
                'city' => 'Venice',
                'country' => 'Italy',
                'price' => 5500000,
                'description' => 'Experience the romantic canals and historic architecture of Venice.',
                'rating' => 5,
                'is_popular' => true,
            ],
            [
                'name' => 'Tokyo Tower',
                'city' => 'Tokyo',
                'country' => 'Japan',
                'price' => 4500000,
                'description' => 'Explore the vibrant city of Tokyo with its modern and traditional attractions.',
                'rating' => 5,
                'is_popular' => true,
            ],
            [
                'name' => 'Seoul City Tour',
                'city' => 'Seoul',
                'country' => 'South Korea',
                'price' => 3500000,
                'description' => 'Discover the beauty of Seoul, from palaces to K-pop culture.',
                'rating' => 4,
                'is_popular' => true,
            ],
            [
                'name' => 'Lake Lucerne',
                'city' => 'Lucerne',
                'country' => 'Switzerland',
                'price' => 7500000,
                'description' => 'Enjoy the breathtaking views of the Swiss Alps and crystal-clear lakes.',
                'rating' => 5,
                'is_popular' => true,
            ],
            [
                'name' => 'Bali Paradise',
                'city' => 'Denpasar',
                'country' => 'Indonesia',
                'price' => 2800000,
                'description' => 'Experience the beautiful beaches and rich culture of Bali.',
                'rating' => 5,
                'is_popular' => false,
            ],
            [
                'name' => 'Paris Eiffel',
                'city' => 'Paris',
                'country' => 'France',
                'price' => 6800000,
                'description' => 'The city of love with iconic landmarks and delicious cuisine.',
                'rating' => 5,
                'is_popular' => false,
            ],
            [
                'name' => 'London Eye',
                'city' => 'London',
                'country' => 'United Kingdom',
                'price' => 6200000,
                'description' => 'Explore the historic and modern wonders of London.',
                'rating' => 4,
                'is_popular' => false,
            ],
            [
                'name' => 'New York City',
                'city' => 'New York',
                'country' => 'USA',
                'price' => 8900000,
                'description' => 'The city that never sleeps with endless attractions.',
                'rating' => 5,
                'is_popular' => false,
            ],
        ];

        foreach ($destinations as $dest) {
            Destination::create($dest);
        }

        // Testimonials
        $testimonials = [
            [
                'customer_name' => 'John Doe',
                'message' => 'Amazing experience! The booking process was smooth and the trip was unforgettable.',
                'rating' => 5,
                'is_approved' => true,
            ],
            [
                'customer_name' => 'Sarah Johnson',
                'message' => 'Best travel partner ever! Got the best price guarantee and excellent customer service.',
                'rating' => 5,
                'is_approved' => true,
            ],
            [
                'customer_name' => 'Mike Chen',
                'message' => 'Very professional and helpful. Will definitely book again with Traveloka!',
                'rating' => 4,
                'is_approved' => true,
            ],
        ];

        foreach ($testimonials as $testi) {
            Testimonial::create($testi);
        }
    }
}