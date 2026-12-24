<?php

namespace Database\Seeders;

use App\Models\University;
use Illuminate\Database\Seeder;

class UniversitySeeder extends Seeder
{
    public function run(): void
    {
        // Format: [acronym, name, cluster, location, website_url]
        $universities = [
            ['UM', 'Universiti Malaya', 'Research', 'Kuala Lumpur', 'https://www.um.edu.my'],
            ['UKM', 'Universiti Kebangsaan Malaysia', 'Research', 'Bangi, Selangor', 'https://www.ukm.my'],
            ['USM', 'Universiti Sains Malaysia', 'Research', 'Gelugor, Pulau Pinang', 'https://www.usm.my'],
            ['UPM', 'Universiti Putra Malaysia', 'Research', 'Serdang, Selangor', 'https://www.upm.edu.my'],
            ['UTM', 'Universiti Teknologi Malaysia', 'Research', 'Skudai, Johor', 'https://www.utm.my'],

            ['UiTM', 'Universiti Teknologi MARA', 'Comprehensive', 'Shah Alam, Selangor', 'https://www.uitm.edu.my'],
            ['UIAM', 'Universiti Islam Antarabangsa Malaysia', 'Comprehensive', 'Gombak, Selangor', 'https://www.iium.edu.my'],
            ['UMS', 'Universiti Malaysia Sabah', 'Comprehensive', 'Kota Kinabalu, Sabah', 'https://www.ums.edu.my'],
            ['UNIMAS', 'Universiti Malaysia Sarawak', 'Comprehensive', 'Kota Samarahan, Sarawak', 'https://www.unimas.my'],

            ['UUM', 'Universiti Utara Malaysia', 'Focused', 'Sintok, Kedah', 'https://www.uum.edu.my'],
            ['UPSI', 'Universiti Pendidikan Sultan Idris', 'Focused', 'Tanjong Malim, Perak', 'https://www.upsi.edu.my'],
            ['UTHM', 'Universiti Tun Hussein Onn Malaysia', 'Focused', 'Parit Raja, Johor', 'https://www.uthm.edu.my'],
            ['UTeM', 'Universiti Teknikal Malaysia Melaka', 'Focused', 'Durian Tunggal, Melaka', 'https://www.utem.edu.my'],
            ['UMPSA', 'Universiti Malaysia Pahang Al-Sultan Abdullah', 'Focused', 'Pekan, Pahang', 'https://www.umpsa.edu.my'],
            ['UniMAP', 'Universiti Malaysia Perlis', 'Focused', 'Arau, Perlis', 'https://www.unimap.edu.my'],
            ['UMT', 'Universiti Malaysia Terengganu', 'Focused', 'Kuala Nerus, Terengganu', 'https://www.umt.edu.my'],
            ['UniSZA', 'Universiti Sultan Zainal Abidin', 'Focused', 'Kuala Nerus, Terengganu', 'https://www.unisza.edu.my'],
            ['UMK', 'Universiti Malaysia Kelantan', 'Focused', 'Kota Bharu, Kelantan', 'https://www.umk.edu.my'],
            ['USIM', 'Universiti Sains Islam Malaysia', 'Focused', 'Nilai, Negeri Sembilan', 'https://www.usim.edu.my'],
            ['UPNM', 'Universiti Pertahanan Nasional Malaysia', 'Focused', 'Kuala Lumpur', 'https://www.upnm.edu.my'],
        ];

        foreach ($universities as [$acronym, $name, $cluster, $location, $url]) {
            University::updateOrCreate(
                ['acronym' => $acronym],
                [
                    'name' => $name,
                    'cluster' => $cluster,
                    'location' => $location,
                    'website_url' => $url,
                ]
            );
        }
    }
}