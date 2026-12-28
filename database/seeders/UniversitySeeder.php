<?php

namespace Database\Seeders;

use App\Models\University;
use Illuminate\Database\Seeder;

class UniversitySeeder extends Seeder
{
    public function run(): void
    {
        // Format: [acronym, name, location, website_url]
        $universities = [
            ['UM', 'Universiti Malaya', 'Kuala Lumpur', 'https://www.um.edu.my'],
            ['UKM', 'Universiti Kebangsaan Malaysia', 'Bangi, Selangor', 'https://www.ukm.my'],
            ['USM', 'Universiti Sains Malaysia', 'Gelugor, Pulau Pinang', 'https://www.usm.my'],
            ['UPM', 'Universiti Putra Malaysia', 'Serdang, Selangor', 'https://www.upm.edu.my'],
            ['UTM', 'Universiti Teknologi Malaysia', 'Skudai, Johor', 'https://www.utm.my'],

            ['UiTM', 'Universiti Teknologi MARA', 'Shah Alam, Selangor', 'https://www.uitm.edu.my'],
            ['UIAM', 'Universiti Islam Antarabangsa Malaysia', 'Gombak, Selangor', 'https://www.iium.edu.my'],
            ['UMS', 'Universiti Malaysia Sabah', 'Kota Kinabalu, Sabah', 'https://www.ums.edu.my'],
            ['UNIMAS', 'Universiti Malaysia Sarawak', 'Kota Samarahan, Sarawak', 'https://www.unimas.my'],

            ['UUM', 'Universiti Utara Malaysia', 'Sintok, Kedah', 'https://www.uum.edu.my'],
            ['UPSI', 'Universiti Pendidikan Sultan Idris', 'Tanjong Malim, Perak', 'https://www.upsi.edu.my'],
            ['UTHM', 'Universiti Tun Hussein Onn Malaysia', 'Parit Raja, Johor', 'https://www.uthm.edu.my'],
            ['UTeM', 'Universiti Teknikal Malaysia Melaka', 'Durian Tunggal, Melaka', 'https://www.utem.edu.my'],
            ['UMPSA', 'Universiti Malaysia Pahang Al-Sultan Abdullah', 'Pekan, Pahang', 'https://www.umpsa.edu.my'],
            ['UniMAP', 'Universiti Malaysia Perlis', 'Arau, Perlis', 'https://www.unimap.edu.my'],
            ['UMT', 'Universiti Malaysia Terengganu', 'Kuala Nerus, Terengganu', 'https://www.umt.edu.my'],
            ['UniSZA', 'Universiti Sultan Zainal Abidin', 'Kuala Nerus, Terengganu', 'https://www.unisza.edu.my'],
            ['UMK', 'Universiti Malaysia Kelantan', 'Kota Bharu, Kelantan', 'https://www.umk.edu.my'],
            ['USIM', 'Universiti Sains Islam Malaysia', 'Nilai, Negeri Sembilan', 'https://www.usim.edu.my'],
            ['UPNM', 'Universiti Pertahanan Nasional Malaysia', 'Kuala Lumpur', 'https://www.upnm.edu.my'],
        ];

        foreach ($universities as [$acronym, $name, $location, $url]) {
            University::updateOrCreate(
                ['acronym' => $acronym],
                [
                    'name' => $name,
                    'location' => $location,
                    'website_url' => $url,
                ]
            );
        }
    }
}