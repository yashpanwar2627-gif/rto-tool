<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\State;
use Illuminate\Database\Seeder;

class StatesAndDistrictsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statesWithDistricts = [
            [
                'name' => 'Uttar Pradesh',
                'code' => 'UP',
                'districts' => [
                    'Agra', 'Aligarh', 'Ambedkar Nagar', 'Amethi', 'Amroha', 'Auraiya', 'Ayodhya',
                    'Azamgarh', 'Baghpat', 'Bahraich', 'Ballia', 'Balrampur', 'Banda', 'Barabanki',
                    'Bareilly', 'Basti', 'Bhadohi', 'Bijnor', 'Budaun', 'Bulandshahr', 'Chandauli',
                    'Chitrakoot', 'Deoria', 'Etah', 'Etawah', 'Farrukhabad', 'Fatehpur', 'Firozabad',
                    'Gautam Buddha Nagar', 'Ghaziabad', 'Ghazipur', 'Gonda', 'Gorakhpur', 'Hamirpur',
                    'Hapur', 'Hardoi', 'Hathras', 'Jalaun', 'Jaunpur', 'Jhansi', 'Kannauj',
                    'Kanpur Dehat', 'Kanpur Nagar', 'Kasganj', 'Kaushambi', 'Kushinagar', 'Lakhimpur Kheri',
                    'Lalitpur', 'Lucknow', 'Maharajganj', 'Mahoba', 'Mainpuri', 'Mathura', 'Mau',
                    'Meerut', 'Mirzapur', 'Moradabad', 'Muzaffarnagar', 'Pilibhit', 'Pratapgarh',
                    'Prayagraj', 'Raebareli', 'Rampur', 'Saharanpur', 'Sambhal', 'Sant Kabir Nagar',
                    'Shahjahanpur', 'Shamli', 'Shravasti', 'Siddharthnagar', 'Sitapur', 'Sonbhadra',
                    'Sultanpur', 'Unnao', 'Varanasi',
                ],
            ],
            [
                'name' => 'Uttarakhand',
                'code' => 'UK',
                'districts' => [
                    'Almora', 'Bageshwar', 'Chamoli', 'Champawat', 'Dehradun', 'Haridwar',
                    'Nainital', 'Pauri Garhwal', 'Pithoragarh', 'Rudraprayag', 'Tehri Garhwal',
                    'Udham Singh Nagar', 'Uttarkashi',
                ],
            ],
            [
                'name' => 'Jharkhand',
                'code' => 'JH',
                'districts' => [
                    'Bokaro', 'Chatra', 'Deoghar', 'Dhanbad', 'Dumka', 'East Singhbhum',
                    'Garhwa', 'Giridih', 'Godda', 'Gumla', 'Hazaribagh', 'Jamtara',
                    'Khunti', 'Koderma', 'Latehar', 'Lohardaga', 'Pakur', 'Palamu',
                    'Ramgarh', 'Ranchi', 'Sahebganj', 'Seraikela Kharsawan', 'Simdega',
                    'West Singhbhum',
                ],
            ],
        ];

        foreach ($statesWithDistricts as $stateData) {
            $state = State::updateOrCreate(
                ['code' => $stateData['code']],
                [
                    'name' => $stateData['name'],
                    'is_active' => true,
                ]
            );

            foreach ($stateData['districts'] as $districtName) {
                District::updateOrCreate(
                    [
                        'state_id' => $state->id,
                        'name' => $districtName,
                    ],
                    ['is_active' => true]
                );
            }
        }

        $this->command->info('States and Districts seeded successfully!');
        $this->command->info('- Uttar Pradesh: 75 districts');
        $this->command->info('- Uttarakhand: 13 districts');
        $this->command->info('- Jharkhand: 24 districts');
    }
}
