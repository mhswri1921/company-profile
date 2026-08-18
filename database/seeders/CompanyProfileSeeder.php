<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::create([
            'company_name' => 'PT Solusi Koneksi Anda',
            'about' => 'Perusahaan yang bergerak di bidang layanan jaringan dan teknologi informasi.',
            'history' => 'Didirikan untuk menyediakan solusi konektivitas terbaik bagi masyarakat dan perusahaan.',
            'vision' => 'Menjadi perusahaan penyedia solusi konektivitas terpercaya di Indonesia.',
            'mission' => 'Memberikan layanan jaringan yang cepat, aman, dan berkualitas.',
            'address' => 'Jl. Raya Pajajaran No. 88 F Kota Bogor 16153',
            'phone' => '0251-123456',
            'email' => 'info@solusikoneksi.com',
            'logo' => null,
        ]);
    }
}