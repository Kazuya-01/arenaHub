<?php

namespace Database\Seeders;

use App\Models\Field;
use App\Models\SportType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin ArenaHub',
            'email' => 'admin@arenahub.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        User::create([
            'name' => 'User Demo',
            'email' => 'user@arenahub.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '081234567891',
        ]);

        $futsal = SportType::create(['name' => 'Futsal', 'slug' => 'futsal', 'icon' => '⚽', 'description' => 'Olahraga futsal, cocok untuk 5 vs 5']);
        $badminton = SportType::create(['name' => 'Badminton', 'slug' => 'badminton', 'icon' => '🏸', 'description' => 'Olahraga badminton, cocok untuk ganda atau tunggal']);
        $miniSoccer = SportType::create(['name' => 'Mini Soccer', 'slug' => 'mini-soccer', 'icon' => '⚽', 'description' => 'Sepak bola mini dengan lapangan lebih kecil']);
        $basket = SportType::create(['name' => 'Basket', 'slug' => 'basket', 'icon' => '🏀', 'description' => 'Olahraga basket, cocok untuk 5 vs 5']);

        Field::create([
            'sport_type_id' => $futsal->id,
            'name' => 'Lapangan Futsal A',
            'description' => 'Lapangan futsal standar dengan rumput sintetis kualitas terbaik. Dilengkapi lampu penerangan untuk malam hari.',
            'location' => 'Jl. Raya Cidahu No. 10, Kec. Cidahu, Kab. Sukabumi',
            'price_per_hour' => 150000,
            'facilities' => ['Rumput Sintetis', 'Lampu Penerangan', 'Ruang Ganti', 'Parkir Luas', 'Kantin'],
            'opening_time' => '08:00',
            'closing_time' => '22:00',
            'is_active' => true,
        ]);

        Field::create([
            'sport_type_id' => $futsal->id,
            'name' => 'Lapangan Futsal B',
            'description' => 'Lapangan futsal indoor dengan AC. Nyaman digunakan siang atau malam.',
            'location' => 'Jl. Cidahu – Kab. Sukabumi No. 22, Kec. Cidahu, Kab. Sukabumi',
            'price_per_hour' => 180000,
            'facilities' => ['Indoor', 'AC', 'Ruang Ganti', 'Parkir', 'Kantin', 'WiFi'],
            'opening_time' => '07:00',
            'closing_time' => '23:00',
            'is_active' => true,
        ]);

        Field::create([
            'sport_type_id' => $badminton->id,
            'name' => 'Lapangan Badminton 1',
            'description' => 'Lapangan badminton standar internasional. Lantai kayu berkualitas tinggi.',
            'location' => 'Kompleks Olahraga Cidahu, Blok A No. 1, Kab. Sukabumi',
            'price_per_hour' => 80000,
            'facilities' => ['Lantai Kayu', 'Lampu Standar', 'Net Profesional', 'Parkir', 'Kantin'],
            'opening_time' => '08:00',
            'closing_time' => '22:00',
            'is_active' => true,
        ]);

        Field::create([
            'sport_type_id' => $badminton->id,
            'name' => 'Lapangan Badminton 2',
            'description' => 'Lapangan badminton dengan karpet profesional. Cocok untuk latihan dan pertandingan.',
            'location' => 'Jl. Cidahu – Kab. Sukabumi No. 45, Kec. Cidahu, Kab. Sukabumi',
            'price_per_hour' => 100000,
            'facilities' => ['Karpet Profesional', 'AC', 'Ruang Ganti', 'Parkir', 'WiFi'],
            'opening_time' => '06:00',
            'closing_time' => '22:00',
            'is_active' => true,
        ]);

        Field::create([
            'sport_type_id' => $miniSoccer->id,
            'name' => 'Mini Soccer Field',
            'description' => 'Lapangan mini soccer dengan rumput hijau alami. Kapasitas 7 vs 7.',
            'location' => 'Lapangan Cidahu, Jl. Raya Cidahu Km. 5, Kab. Sukabumi',
            'price_per_hour' => 250000,
            'facilities' => ['Rumput Alami', 'Lampu Penerangan', 'Ruang Ganti', 'Parkir Luas', 'Kantin', 'Tribun Penonton'],
            'opening_time' => '07:00',
            'closing_time' => '21:00',
            'is_active' => true,
        ]);

        Field::create([
            'sport_type_id' => $basket->id,
            'name' => 'Lapangan Basket Indoor',
            'description' => 'Lapangan basket indoor standar NBA. Lantai kayu parkir dan ring standar.',
            'location' => 'GOR Cidahu, Jl. Raya Cidahu No. 88, Kab. Sukabumi',
            'price_per_hour' => 200000,
            'facilities' => ['Indoor', 'AC', 'Lantai Kayu', 'Ring Standar', 'Ruang Ganti', 'Parkir', 'Kantin'],
            'opening_time' => '08:00',
            'closing_time' => '22:00',
            'is_active' => true,
        ]);

        Field::create([
            'sport_type_id' => $basket->id,
            'name' => 'Lapangan Basket Outdoor',
            'description' => 'Lapangan basket outdoor dengan lantai semen berkualitas. Cocok untuk latihan santai.',
            'location' => 'Lapangan Outdoor Cidahu, Jl. Cidahu – Kab. Sukabumi Km. 3, Kab. Sukabumi',
            'price_per_hour' => 100000,
            'facilities' => ['Outdoor', 'Lampu Penerangan', 'Ring Standar', 'Parkir'],
            'opening_time' => '06:00',
            'closing_time' => '20:00',
            'is_active' => true,
        ]);
    }
}
