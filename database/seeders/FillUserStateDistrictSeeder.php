<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Seeder;

class FillUserStateDistrictSeeder extends Seeder
{
    /**
     * Fill state_id and district_id for users where they are null.
     */
    public function run(): void
    {
        $states = State::where('is_active', true)->get();
        
        if ($states->isEmpty()) {
            $this->command->error('No active states found. Please run StatesAndDistrictsSeeder first.');
            return;
        }

        // Get users where state_id is null
        $usersWithoutState = User::whereNull('state_id')->get();
        
        foreach ($usersWithoutState as $user) {
            $randomState = $states->random();
            $user->state_id = $randomState->id;
            $user->save();
            
            $this->command->info("Updated user {$user->name} (ID: {$user->id}) with state: {$randomState->name}");
        }

        // Get users where district_id is null
        $usersWithoutDistrict = User::whereNull('district_id')->get();
        
        foreach ($usersWithoutDistrict as $user) {
            // Get districts for user's state, or random state if no state assigned
            $stateId = $user->state_id;
            
            if ($stateId) {
                $districts = District::where('state_id', $stateId)->where('is_active', true)->get();
            } else {
                $districts = District::where('is_active', true)->get();
            }
            
            if ($districts->isNotEmpty()) {
                $randomDistrict = $districts->random();
                $user->district_id = $randomDistrict->id;
                $user->save();
                
                $this->command->info("Updated user {$user->name} (ID: {$user->id}) with district: {$randomDistrict->name}");
            }
        }

        $this->command->info('');
        $this->command->info('State and District assignment completed!');
        $this->command->info("Users updated with state: {$usersWithoutState->count()}");
        $this->command->info("Users updated with district: {$usersWithoutDistrict->count()}");
    }
}
