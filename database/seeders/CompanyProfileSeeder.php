<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::firstOrCreate(['id' => 1], [
            'name' => config('company.name', 'PT Dinamikon Inovasi Teknologi'),
            'tagline' => config('company.tagline'),
            'description' => config('company.description'),
            'vision' => config('company.vision'),
            'mission' => implode("\n", config('company.missions', [])),
            'address' => config('company.address'),
            'phone' => config('company.phone'),
            'email' => config('company.email'),
            'whatsapp' => config('company.whatsapp'),
        ]);
    }
}
